<?php

namespace Modules\Main\Traits\Seo\Structures;

use Carbon\Carbon;
use Illuminate\Support\Facades\Request;
use phpseclib3\File\ASN1\Maps\IssuerAltName;
use Spatie\SchemaOrg\Clip;
use Spatie\SchemaOrg\DanceGroup;
use Spatie\SchemaOrg\Event;
use Spatie\SchemaOrg\ItemList;
use Spatie\SchemaOrg\MusicGroup;
use Spatie\SchemaOrg\Organization;
use Spatie\SchemaOrg\PerformingGroup;
use Spatie\SchemaOrg\Person;
use Spatie\SchemaOrg\Place;
use Spatie\SchemaOrg\PostalAddress;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\TheaterGroup;
use Spatie\SchemaOrg\VideoObject;
use Spatie\SchemaOrg\VirtualLocation;

trait EventSchema
{
    public function eventSchema(array $data = [], array $instance = []): Event
    {
        $schema = $data['schema'] ?? [];
        $time_zone = $schema['time_zone'] ?? $data['time_zone'] ?? '+03:30';
        $startDate = $schema['start_date'] ?? $data['start_date'] ?? $instance['start_date'];
        $startTime = $schema['start_time'] ?? $data['start_time'] ?? $instance['start_time'];
        $startDate = $startDate && $startTime ? $startDate . 'T' . $startTime . $time_zone  : null;

        $endDate = $schema['end_date'] ?? $data['end_date'] ?? $instance['end_date'];
        $endTime = $schema['end_time'] ?? $data['end_time'] ?? $instance['end_time'];
        $endDate = $endDate && $endTime ? $endDate . 'T' . $endTime . $time_zone  : null;
        $performer = match ($schema['eventPerformance'] ?? $data['eventPerformance'] ?? $instance['eventPerformance'] ?? 'Person') {
            'PerformingGroup' => (new PerformingGroup())->name($schema['performerName'] ?? $data['performerName'] ?? $instance['title'] ?? __(config('app.name'))),
            'MusicGroup' =>  (new MusicGroup())->name($schema['performerName'] ?? $data['performerName'] ?? $instance['title'] ?? __(config('app.name'))),
            'DanceGroup' =>  (new DanceGroup())->name($schema['performerName'] ?? $data['performerName'] ?? $instance['title'] ?? __(config('app.name'))),
            'TheaterGroup' => (new TheaterGroup())->name($schema['performerName'] ?? $data['performerName'] ?? $instance['title'] ?? __(config('app.name'))),
            default => (new Person())->name($schema['performerName'] ?? $data['performerName'] ?? $instance['title'] ?? __(config('app.name')))
        };
        $virtualAddress=(new VirtualLocation())->url($schema['address']['url'] ?? $data['address']['url'] ?? null);
        $place=(new Place())->name($schema['address']['name'] ?? $data['address']['name'] ?? __(config('app.name')))
            ->address((new PostalAddress())
                ->name($schema['address']['streetAddress'] ?? null)
                ->streetAddress($schema['address']['streetAddress'] ?? null)
                ->addressLocality($schema['address']['addressLocality'] ?? null)
                ->addressCountry($schema['address']['addressCountry'] ?? null)
                ->postalCode($schema['address']['postalCode'] ?? null)
            );
        if(in_array($schema['attendanceMode'] ?? $data['attendanceMode'] , ['online' , 'https://schema.org/OnlineEventAttendanceMode'])) {
            $location =$virtualAddress;
        }elseif(in_array($schema['attendanceMode'] ?? $data['attendanceMode'] , ['offline' , 'https://schema.org/OfflineEventAttendanceMode'])){

            $location = $place;
        }elseif(in_array($schema['attendanceMode'] ?? $data['attendanceMode'] , ['offline' ,'https://schema.org/MixedEventAttendanceMode'])) {
            $location = [$virtualAddress,$place];
        }

        return (new Event())
            ->name($schema['name'] ?? $data['name'] ?? $instance['name'] ?? $instance['title'])
            ->description($schema['description'] ?? $data['description'] ?? $instance['description'] ?? '')
            ->image($schema['image'] ?? $data['image'] ?? $instance['avatar'] ?? $instance['featured_image'] ?? '')
            ->if($startDate, function ($event) use ($startDate, $schema) {
                $event->startDate($startDate);
            })->if($endDate, function ($event) use ($endDate, $schema) {
                $event->endDate($endDate);
            })->performer($performer)
            ->eventAttendanceMode($schema['attendanceMode'] ?? $data['attendanceMode'])
            ->if(isset($location) && $schema['attendanceMode'] !== '' , function ($event) use ($location, $schema) {
                $event->location($location);
            })
            ->eventStatus($schema['eventStatus'] ?? $data['eventStatus'] ?? $instance['eventStatus'] ?? "https://schema.org/EventScheduled");

    }
}
