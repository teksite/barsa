<?php

namespace Modules\Main\Traits\Seo;

use Illuminate\Database\Eloquent\Model;
use Modules\Main\Models\SeoModel;

trait SeoSaver
{

    public function saveSeo(array $inputs): void
    {
        $meta = $inputs['meta'] ?? null;
        $schema = $inputs['schema'] ?? null;
        $sitemap = $inputs['sitemap'] ?? null;

        $this->updateOrCreateSeoData($meta, $schema, $sitemap);

    }


    public function insertSeo(array|null $meta = null, array|null $schema = null, array|null $sitemap = null)
    {
        $this->updateOrCreateSeoData($meta, $schema, $sitemap);

    }


    private function updateOrCreateSeoData(array|null $meta = null, array|null $schema = null, array|null $sitemap = null)
    {
        $this->seo()->updateOrCreate(
            [
                'model_id' => $this->id,
                'model_type' => get_class($this),
            ],
            [
                'title' => $meta['title'] ?? $this->title ?? $this->name ?? null,
                'description' => $meta['description'] ?? null,
                'keywords' => exploding($meta['keywords'] ?? null),
                'conical_url' => $meta['conical_url'] ?? null,
                'indexable' => $meta['indexable'] ?? 'index',
                'followable' => $meta['followable'] ?? 'follow',
                'seo_type' => $schema['seo_type'] ?? 'WebPage',
                'schema' => $schema ?? null,
                'sitemap' => $sitemap ?? null,
            ]
        );
    }
}
