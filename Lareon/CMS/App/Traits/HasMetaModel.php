<?php

namespace Lareon\CMS\App\Traits;

use Illuminate\Database\Eloquent\Collection;
use Lareon\CMS\App\Models\MetaModel;

trait HasMetaModel
{
    public function meta()
    {
        return $this->morphMany(MetaModel::class, 'model', 'model_type', 'model_id');
    }

    /**
     * Get meta-value or full record
     *
     * @param string|null $key
     * @param array|string $columns
     * @param mixed|null $default
     * @return mixed
     */
    public function getMeta(?string $key = null, array|string $columns = 'value', mixed $default = null)
    {

        $cols = (array)$columns;

        if (!in_array('key', $cols, true)) $cols[] = 'key';

        $query = $this->meta()->select($cols);

        if ($key) {
            $record = $query->where('key', $key)->first();
            return $record ?
                (is_array($columns) ? $record->toArray() : $record->$columns)
                : $default;
        }
        return is_array($columns) ?
            $query->get()->keyBy('key')->toArray() :
            $query->get()->keyBy('key')->pluck($columns, 'key')->toArray();
    }

    /**
     * Set or update meta data
     *
     * @param array $data
     * @param bool $forget
     * @return void
     */
    public function setMeta(array $data = [] , bool $forget =false)
    {

        foreach ($data as $key => $value) {
            $this->meta()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    /**
     * Forget/delete meta by key or all
     *
     * @param string|null $key
     * @return void
     */
    public function forgetMeta(?string $key = null)
    {
        if ($key) {
            $this->meta()->where('key', $key)->delete();
        } else {
            $this->meta()->delete();
        }
    }
}
