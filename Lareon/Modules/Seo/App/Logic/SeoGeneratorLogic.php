<?php

namespace Lareon\Modules\Seo\App\Logic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Lareon\Modules\Seo\App\Models\SeoModel;

use Lareon\Modules\Seo\App\Services\MetaTagsGeneratorService;
use Lareon\Modules\Seo\App\Services\SchemaGeneratorService;
use Lareon\Modules\Seo\App\Services\WebsiteGeneratorService;
use Spatie\SchemaOrg\Graph;
use Teksite\Handler\Actions\ServiceWrapper;
use function Symfony\Component\Translation\t;


class SeoGeneratorLogic
{
    public function generate(null|Model $model=null ,null|array $manualData=[])
    {
        return app(ServiceWrapper::class)(function () use ($manualData, $model) {
            $metaScript=$this->prepareMetaTags($model ,$manualData);
            $siteSchema=$this->prepareWebsiteSchema() ?? [];
            $pageSchema=$this->preparePageSchema($model ,$manualData) ?? [];

            $graph=(new Graph());

            foreach ([...$siteSchema ,...$pageSchema]  as $item){
                $graph->set($item);
            }
            $schema= $graph->toScript();

            return $metaScript ."\n". $schema.'<!-- SINA ZANGIBAND 09126037279 -->' ."\n";

       }, hasTransaction: false);
    }


    public function prepareWebsiteSchema(bool $stringMode=false): array|string|null
    {
        $site =(new WebsiteGeneratorService())->generate();
        if(!$stringMode) return $site;

        $siteItems=[];

        foreach ($site  as $item){
            $siteItems[]=$item->toScript();
        }
        return implode("\n" ,$siteItems);
    }

    public function prepareMetaTags(null|Model $model=null ,null|array $manualData=[]): ?string
    {
        if (is_null($model) &&  (is_null($manualData) || count($manualData) == 0)) return null;

        $meta =(new MetaTagsGeneratorService($model , $manualData))->generate();

        return implode("", $meta);
    }

    public function preparePageSchema(null|Model $model=null ,null|array $manualData=[] , bool $stringMode=false): null|string|array
    {
        if (is_null($model) &&  (is_null($manualData) || count($manualData) == 0)) return null;
        $schema =(new SchemaGeneratorService($model , $manualData))->generate();
        if (!$stringMode) return $schema;

        $graph=(new Graph());
        foreach ($schema  as $item){
            $graph->set($item);
        }
        return $graph->toScript();
    }
}
