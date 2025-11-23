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
            $siteSchema=$this->prepareWebsiteSchema();
            $metaScript=$this->prepareMetaTags($model ,$manualData);
            $pageSchema=$this->preparePageSchema($model ,$manualData);
            return $metaScript ."\n". $siteSchema.'<!-- SINA ZANGIBAND 09126037279 -->' ."\n".$pageSchema;

       }, hasTransaction: false);
    }


    public function prepareWebsiteSchema(): string
    {
        $site =(new WebsiteGeneratorService())->generate();
        $siteItems=[];

        foreach ($site  as $item){
            $siteItems[]=$item->toScript();
        }
        return implode("\n" ,$siteItems);
    }

    public function prepareMetaTags(null|Model $model=null ,null|array $manualData=[]): string
    {
        if (is_null($model) &&  (is_null($manualData) || count($manualData) == 0)) return '';

        $meta =(new MetaTagsGeneratorService($model , $manualData))->generate();
        return implode("", $meta);
    }

    public function preparePageSchema(null|Model $model=null ,null|array $manualData=[]): string
    {
        if (is_null($model) &&  (is_null($manualData) || count($manualData) == 0)) return '';
        $schema =(new SchemaGeneratorService($model , $manualData))->generate();
        $graph=(new Graph());
        foreach ($schema  as $item){
            $graph->set($item);
        }
        return $graph->toScript();
    }
}
