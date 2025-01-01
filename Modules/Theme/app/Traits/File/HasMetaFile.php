<?php

namespace Modules\Theme\Traits\File;

use Illuminate\Support\Arr;
use Modules\Theme\Models\FileModel;

trait HasMetaFile
{
    public function fileMeta()
    {
        return $this->morphMany(FileModel::class ,'model', 'model_type', 'model_id');
    }
    public function getFile(string $key)
    {
        return  $this->fileMeta()->firstWhere('key', $key)?->toArray() ?? [];
    }

    public function setMetaFile(array $data=[]){
        foreach ($data as $key => $value) {
            $this->fileMeta()->updateOrCreate(['key'=>$key] , Arr::except($data,['key']));
        }
    }
    public function setMetaSingleRaw(string $key ,  array $data=[]){
        if (!isset($data['title'] , $data['url'])){
            $this->fileMeta()->firstWhere('key',$key)?->delete();
        }else{
            $this->fileMeta()->updateOrCreate(['key'=>$key] , $data);
        }
    }
}
