<?php

namespace Lareon\Modules\Seo\App\Services;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Spatie\SchemaOrg\BreadcrumbList;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\WebPage;

class SchemaGeneratorService
{
    private array $schema;
    private array $meta;
    private array $instance;

    private const SCHEMA_TYPES = [
        'Article' => 'generateArticle',
        'Event' => 'generateEvent',
        'FAQPage' => 'generateFAQ',
        'JobPosition' => 'generateJobPosting',
        'Person' => 'generatePerson',
        'Product' => 'generateProduct',
        'VideoObject' => 'generateVideo',
        'SoftwareApplication' => 'generateSoftwareApplication',
    ];

    public function __construct(public ?Model $model = null, public array $manualData = [])
    {
        if ($this->model) {
            $data = $this->model->getSeo(['schema', 'meta']);
            $this->schema = $data['schema'];
            $this->meta = $data['meta'];
            $this->instance = array_merge(
                $this->model->toArray(),
                [
                    'path' => $this->model?->path() ?? null,
                    'like' => $this->model?->like ?? null,
                    'breadcrumb' => method_exists($this->model, 'breadcrumb') ? $this->model?->breadcrumb() : null,
                ]
            );
        } elseif (count($manualData)) {
            $this->schema = $manualData['schema'] ?? [];
            $this->meta = $manualData['meta'] ?? [];
            $this->instance = array_merge(
                $manualData,
                [
                    'path' => $manualData['path'] ?? null,
                    'like' => $manualData['like'] ?? null,
                    'breadcrumb' => $manualData['breadcrumb'] ?? [],
                ]
            );
        }
    }

    public function generate(bool $forceWebsite = true): array
    {
        $method = isset($this->schema['seo_type']) && self::SCHEMA_TYPES[$this->schema['seo_type']] ? self::SCHEMA_TYPES[$this->schema['seo_type']] : null;
        if (!$method || !method_exists($this, $method)) return [$this->generateWebPage()];
        return $forceWebsite ? [$this->$method(), $this->generateWebPage()] : [$this->$method()];
    }

    private function generateWebPage(): WebPage
    {
        $published_at = $this->instance['published_at'] ?? $this->instance['created_at'] ?? null;
        $updated_at = $this->instance['updated_at'] ?? $this->instance['created_at'];

        $published_at = $published_at ? Carbon::parse($published_at) : null;
        $updated_at = $updated_at ? Carbon::parse($updated_at) : now();

        $description = $this->schema['description']
            ?? $this->meta['description']
            ?? ($this->instance['excerpt'] ?? null)
            ?? null;

        $name = $this->schema['name']
            ?? $this->schema['title']
            ?? $this->meta['title']
            ?? $this->instance['name']
            ?? $this->instance['title']
            ?? null;
        if (method_exists($this->model, 'breadcrumb')) {
            $breadcrumb = $this->createBreadcrumb($this->model->breadcrumb() ?? []);
        }

        $webPage = Schema::webPage()
            ->name($name)
            ->url($this->instance['path'] ?? url()->current())
            ->description($description)
            ->datePublished($published_at)
            ->dateModified($updated_at->greaterThan($published_at ?? $updated_at) ? $updated_at : $published_at)
            ->breadcrumb($breadcrumb);

        if (!empty($this->instance['featured_image'])) {
            $webPage->image($this->instance['featured_image']);
        }

        return $webPage;
    }

    private function generateArticle()
    {
        $type = $this->schema['type'] ?? 'Article';
        $article = Schema::{$this->getArticleType($type)}();

        $published_at = $this->instance['published_at'] ?? $this->instance['created_at'] ?? null;
        $updated_at = $this->instance['updated_at'] ?? $this->instance['created_at'] ?? now();

        return $article
            ->mainEntityOfPage(Schema::webPage()->identifier(url()->current()))
            ->headline($this->getTitle())
            ->description($this->getDescription())
            ->datePublished($this->formatDate($published_at))
            ->dateModified($this->formatDate(max($published_at, $updated_at)))
            ->author($this->createPersonOrOrganization($this->schema['author'] ?? $this->instance['author'] ?? []))
            ->publisher($this->createPersonOrOrganization($this->schema['publisher'] ?? []))
            ->image($this->getImage($this->schema['images'] ?? $this->instance['featured_image'] ?? null));
    }

    private function generateEvent(): \Spatie\SchemaOrg\Event
    {
        $event = Schema::event()
            ->identifier(url()->current() . "#event")
            ->name($this->getTitle())
            ->description($this->getDescription())
            ->image($this->getImage($this->schema['images'] ?? $this->instance['featured_image'] ?? null))
            ->eventStatus($this->schema['eventStatus'] ?? null);
        $this->setEventDates($event);
        $this->setEventAttendance($event);

        return $event->performer($this->createPerformer($this->schema['performer'] ?? []));
    }

    private function generateFAQ(): \Spatie\SchemaOrg\FAQPage
    {
        return Schema::fAQPage()->mainEntity(
            array_map(fn($faq) => Schema::question()
                ->name($faq['question'])
                ->acceptedAnswer(Schema::answer()->text(strip_tags($faq['answer']))),
                $this->schema['faq'] ?? []
            )
        );
    }

    private function generateJobPosting(): \Spatie\SchemaOrg\JobPosting
    {

        $job = Schema::jobPosting()
            ->title($this->getTitle())
            ->description($this->getDescription())
            ->industry($this->schema['industry'] ?? null)
            ->employmentType($this->schema['employmentType'] ?? null)
            ->hiringOrganization($this->createPersonOrOrganization($this->schema['company'] ?? []))
            ->datePosted($this->schema['datePosted'] ?? now())
            ->validThrough($this->schema['validThrough'] ?? now()->addMonth())
            ->baseSalary($this->createBaseSalary($this->schema['baseSalary'] ?? []))
            ->image($this->getImage($this->schema['images'] ?? $this->instance['featured_image'] ?? null))
            ->responsibilities($this->schema['responsibilities'] ?? null)
            ->qualifications($this->schema['skills'] ?? [])
            ->if(isset($this->schema['experienceRequirements']), function ($jb) {
                $jb->experienceRequirements(Schema::occupationalExperienceRequirements()->monthsOfExperience($this->schema['experienceRequirements'] ?? 0));
            });


        $this->setJobLocation($job);

        return $job;
    }


    private function generatePerson(): \Spatie\SchemaOrg\Person
    {
        return Schema::person()
            ->name($this->getTitle())
            ->url($this->schema['url'] ?? null)
            ->email($this->schema['email'] ?? null)
            ->image($this->getImage($this->schema['image'] ?? $this->instance['featured_image'] ?? null))
            ->sameAs($this->schema['sameas'] ?? [])
            ->jobTitle($this->schema['position'] ?? null)
            ->worksFor($this->createPersonOrOrganization($this->schema['company'] ?? []));
    }

    private function generateProduct(): \Spatie\SchemaOrg\Product
    {
        $product = Schema::product()
            ->name($this->getTitle())
            ->image($this->getImage($this->schema['image'] ?? $this->instance['featured_image'] ?? null))
            ->description($this->getDescription())
            ->brand(Schema::brand()->name($this->schema['brand'] ?? null))
            ->sku($this->schema['sku'] ?? null)
            ->gtin8($this->schema['gtin8'] ?? null)
            ->gtin13($this->schema['gtin13'] ?? null)
            ->gtin14($this->schema['gtin14'] ?? null)
            ->mpn($this->schema['mpn'] ?? null);

        if (!empty($this->instance['like'])) {
            $product->aggregateRating($this->createAggregateRating($this->instance['like']));
        }

        return $product;
    }

    private function generateVideo(): \Spatie\SchemaOrg\VideoObject
    {
        $video = Schema::videoObject()
            ->name($this->getTitle())
            ->description($this->getDescription())
            ->thumbnail($this->schema['thumbnailUrls'] ?? $this->instance['featured_image'] ?? [])
            ->uploadDate($this->schema['uploadDate'] ?? null)
            ->contentUrl($this->schema['contentUrl'] ?? null)
            ->embedUrl($this->schema['embedUrl'] ?? null)
            ->author($this->createPersonOrOrganization($this->schema['author'] ?? []))
            ->publisher($this->createPersonOrOrganization($this->schema['publisher'] ?? []))
            ->hasPart($this->createClips($this->schema['clips'] ?? []));

        $this->setVideoDuration($video);

        return $video;
    }

    private function generateSoftwareApplication(): \Spatie\SchemaOrg\SoftwareApplication
    {
        $software = Schema::softwareApplication()
            ->name($this->getTitle())
            ->description($this->getDescription())
            ->image($this->getImage($this->schema['image'] ?? $this->instance['featured_image'] ?? null))
            ->operatingSystem($this->schema['operatingSystem'] ?? null)
            ->applicationCategory($this->schema['applicationCategory'] ?? null)
            ->softwareVersion($this->schema['softwareVersion'] ?? null)
            ->downloadUrl($this->schema['download'] ?? null)
            ->publisher($this->createPersonOrOrganization($this->schema['publisher'] ?? []))
            ->offers($this->createOffer($this->schema['offers'] ?? []));

        $rating = $this->attachAggregateRating($this->schema['aggregateRating'] ?? $this->instance['like'] ?? []);
        if ($rating) {
            $software->aggregateRating($rating);
        }

        return $software;
    }

    // Helper methods remain unchanged
    private function getTitle(): ?string
    {
        return $this->schema['name'] ?? $this->schema['title'] ?? $this->meta['title'] ?? $this->instance['title'] ?? null;
    }

    private function getDescription(): ?string
    {
        return $this->schema['description'] ?? $this->meta['description'] ?? $this->instance['excerpt'] ?? null;
    }

    private function getImage($data): mixed
    {
        return (is_null($data) || (is_array($data) && empty($data))) ? null : $data;
    }

    private function createPersonOrOrganization(array $data): mixed
    {
        if (empty($data) || !isset($data['name'])) {
            return null;
        }

        $type = $data['type'] ?? 'Organization';
        $entity = $type === 'Person' ? Schema::person() : Schema::organization();

        $entity->name($data['name'])->url($data['url'] ?? null);

        if ($type === 'Organization' && isset($data['logo'])) {
            $entity->image(Schema::imageObject()->url($data['logo']));
            $entity->sameAs($data['sameas'] ?? null);
        }

        return $entity;
    }

    private function setEventDates($event): void
    {
        $dateTime = $this->schema['date_time'] ?? [];
        $timeZone = $dateTime['time_zone'] ?? '+03:30';

        if (isset($dateTime['start_date'])) {
            $event->startDate($dateTime['start_date'] . ($dateTime['start_time'] ? 'T' . $dateTime['start_time'] : '') . $timeZone);
        }
        if (isset($dateTime['end_date'])) {
            $event->endDate($dateTime['end_date'] . ($dateTime['end_time'] ? 'T' . $dateTime['end_time'] : '') . $timeZone);
        }
    }

    private function setEventAttendance($event): void
    {
        $locations = $this->schema['location'] ?? [];
        $attendanceMode = $this->schema['attendance_mode'] ?? null;
        if (!$attendanceMode || empty($locations)) {
            return;
        }
        $eventLocations = [];

        if (in_array($attendanceMode, ["https://schema.org/OfflineEventAttendanceMode", "https://schema.org/MixedEventAttendanceMode"])) {
            if (!empty($locations['name'])) {
                $place = Schema::place()
                    ->name($locations['name'])
                    ->address($this->createAddress($locations));
                $eventLocations[] = $place;
            }
        }

        // Online location
        if (in_array($attendanceMode, ["https://schema.org/OnlineEventAttendanceMode", "https://schema.org/MixedEventAttendanceMode"])) {
            if (!empty($locations['url'])) {
                $virtual = Schema::virtualLocation()->url($locations['url']);
                $eventLocations[] = $virtual;
            }
        }
        // Set attendance mode and locations
         $event->eventAttendanceMode($attendanceMode)
             ->location($eventLocations);
//        $eventLocations = [];
//        if ($this->schema['attendance_mode']) {
//            if ($this->schema['attendance_mode'] === "https://schema.org/OnlineEventAttendanceMode" && isset($data['url'])) {
//                $event->eventAttendanceMode("https://schema.org/OnlineEventAttendanceMode")->location([
//                    Schema::virtualLocation()->url($data['url'])]);
//            } elseif ($this->schema['attendance_mode'] === "https://schema.org/OfflineEventAttendanceMode") {
//                $event->eventAttendanceMode("https://schema.org/OfflineEventAttendanceMode")
//                        ->location([Schema::place()->name($data['name'] ?? null)
//                        ->address($this->createAddress($data))
//                    ]);
//            }elseif($this->schema['attendance_mode'] === "https://schema.org/MixedEventAttendanceMode"){
//                $event->eventAttendanceMode("https://schema.org/MixedEventAttendanceMode")
//                    ->location([
//                        Schema::place()->name($data['name'] ?? null)->address($this->createAddress($data)),
//                        Schema::virtualLocation()->url($data['url'])
//                    ]);
//            }
//
//        }

    }

    private function createAddress(array $data): mixed
    {
        return empty($data) ? null : Schema::postalAddress()
            ->addressCountry($data['country'] ?? null)
            ->addressLocality($data['city'] ?? null)
            ->streetAddress($data['street'] ?? null)
            ->postalCode($data['zip_code'] ?? null);
    }

    private function createPerformer(array $data): mixed
    {
        if (empty($data) || !isset($data['type'], $data['name'])) {
            return null;
        }

        $typeMap = [
            'PerformingGroup' => 'performingGroup',
            'MusicGroup' => 'musicGroup',
            'DanceGroup' => 'danceGroup',
            'TheaterGroup' => 'theaterGroup',
            'Person' => 'person'
        ];

        $type = $typeMap[$data['type']] ?? null;
        return $type ? Schema::{$type}()->name($data['name'])->url($data['url'] ?? null) : null;
    }

    private function setJobLocation($job): void
    {
        $location = $this->schema['location'] ?? [];
        if (isset($location['country'])) {
            $method = isset($this->schema['applicantLocationRequirements']) ? 'applicantLocationRequirements' : 'jobLocation';
            $value = $method === 'applicantLocationRequirements'
                ? Schema::country()->name($location['country'])
                : Schema::place()->address($this->createAddress($location));
            $job->$method($value);
        }
    }

    private function createBaseSalary(array $data): mixed
    {
        return empty($data) ? null : Schema::monetaryAmount()
            ->name($data['unitText'] ?? null)
            ->currency($data['unitText'] ?? null)
            ->value(Schema::quantitativeValue()
                ->minValue($data['minValue'] ?? null)
                ->maxValue($data['maxValue'] ?? null)
                ->unitText($data['unit'] ?? null));
    }

    private function createAggregateRating(array $data): \Spatie\SchemaOrg\AggregateRating
    {
        return Schema::aggregateRating()
            ->ratingValue($data['ratingValue'] ?? 0)
            ->ratingCount($data['ratingCount'] ?? 0)
            ->bestRating($data['bestRating'] ?? 5)
            ->worstRating($data['worstRating'] ?? 1);
    }

    private function setVideoDuration($video): void
    {
        $duration = $this->schema['duration'] ?? [];
        if (isset($duration['second']) || isset($duration['minute'])) {
            $second = $duration['second'] ?? 0;
            $time = convertSeconds($second, 'array');
            $video->duration('PT' . ($time['hours'] ?? 0) . 'H' . ($time['minutes'] ?? 0) . 'M' . ($time['seconds'] ?? 0) . 'S');
        }
    }

    private function createClips(array $data): ?array
    {
        if (empty($data)) {
            return null;
        }

        return array_map(fn($clip) => Schema::clip()
            ->name($clip['name'] ?? null)
            ->description($clip['description'] ?? null)
            ->startOffset($clip['startOffset'] ?? null)
            ->endOffset($clip['endOffset'] ?? null),
            $data);
    }

    private function getArticleType(string $type): string
    {
        return match ($type) {
            'BlogPosting' => 'blogPosting',
            'NewsArticle' => 'newsArticle',
            default => 'article'
        };
    }

    private function createBreadcrumb(array $data): ?BreadcrumbList
    {
        if (!count($data)) {
            return null;
        }

        $items = [];
        $items[] = Schema::listItem()
            ->position(1)
            ->name('home')
            ->item(config('app.url'));

        $position = 2;

        foreach ($data as $name => $url) {
            if (empty($name)) {
                continue;
            }


            $listItem = Schema::listItem()
                ->position($position++)
                ->name($name);

            if (!empty($url)) {
                $listItem->item($url);
            }

            $items[] = $listItem;
        }

        return count($items)
            ? Schema::breadcrumbList()->itemListElement($items)
            : null;
    }


    private function createOffer(array $data): ?\Spatie\SchemaOrg\Offer
    {
        if (empty($data)) {
            return null;
        }

        return Schema::offer()
            ->price($data['price'] ?? null)
            ->priceCurrency($data['priceCurrency'] ?? 'IRR')
            ->availability($data['availability'] ?? 'https://schema.org/InStock')
            ->url($data['url'] ?? url()->current());
    }

    private function attachAggregateRating(array $data): ?\Spatie\SchemaOrg\AggregateRating
    {
        if (empty($data)) {
            return null;
        }
        if (($data['ratingCount'] ?? 0) == 0) {
            return null;
        }

        $ratingValue = $data['ratingValue'] ?? null;
        $ratingCount = $data['ratingCount'] ?? null;
        $bestRating = $data['bestRating'] ?? null;
        $worstRating = $data['worstRating'] ?? null;

        if (is_null($ratingValue) && is_null($ratingCount)) {
            return null;
        }

        return \Spatie\SchemaOrg\Schema::aggregateRating()
            ->ratingValue((float)$ratingValue)
            ->ratingCount((int)$ratingCount)
            ->bestRating((float)($bestRating ?? 5))
            ->worstRating((float)($worstRating ?? 1));
    }

    private function formatDate($date): ?string
    {
        if (!$date) return null;
        return \Carbon\Carbon::parse($date)->toAtomString(); // ISO 8601 format
    }
}
