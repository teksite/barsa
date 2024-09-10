<?php

namespace Modules\Main\Traits\Seo;

use Illuminate\Database\Eloquent\Model;
use Modules\Main\Traits\Seo\Meta\MetaTags;
use Modules\Main\Traits\Seo\Structures\BreadcrumbSchema;
use Modules\Main\Traits\Seo\Structures\PageSchemaGenerator;
use Modules\Main\Traits\Seo\Structures\SiteTypeSchema;
use Modules\Main\Traits\Seo\Structures\WebSiteSchema;
use Spatie\SchemaOrg\Graph;

trait SeoGenerator
{
    use PageSchemaGenerator, BreadcrumbSchema, WebSiteSchema, SiteTypeSchema, MetaTags;

    public function generateSeo(array $seoData = [], array $default = [])
    {
        $seoData = $this instanceof Model && $this->seo ? $this->seo->toArray() : $seoData;
        $default = $this instanceof Model ? $this->toArray() : $default;

        $schemaScripts = $this->schemaScriptes($seoData, $default);
        $seoDataHTML = $this->metaScriptes($seoData, $default);

        return $seoDataHTML . " \n " . $schemaScripts;
    }

    private function schemaScriptes(array $seoData, array $default)
    {
        $schemaStructures = [];
        $schemaStructures[] = $this->siteTypeSchema();
        $schemaStructures[] = $this->websiteSchema();
        $pageSchema = $this->pageSchema($seoData ,$default)->toScript();

        $schemaStructures[] = $this->generatingPageSchema($seoData, $default);

        $breadcrumbArray=method_exists($this, 'breadcrumb') ? $this->breadcrumb() : ($seoData['breadcrumb'] ?? []);
        $schemaStructures[] = $this->generateBreadcrumbSchema($breadcrumbArray);

        $graph = new Graph();
        foreach ($schemaStructures as $sch) if ($sch) $graph->set($sch);
        return $pageSchema ." \n " .$graph->toScript();
    }

    private function metaScriptes(array $seoData, array $default)
    {
        return $this->generateMetaTag($seoData, $default);
    }
}
