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
     * @param string|array $column
     * @param mixed|null $default
     * @return mixed
     */
    public function getMeta(?string $key, array|string $column = 'value', mixed $default = null)
    {
        $query = $this->meta();

        if ($key !== null) {
            $record = $query->firstWhere('key', $key);
        } else {
            $record = $query;
        }

        if (!$record) {
            return $default;
        }

        if (is_array($column)) {
            return $record->select($column)->first();
        }

        return $record->$column ?? $default;
    }

    /**
     * Set or update meta data
     *
     * @param array $data
     * @return void
     */
    public function setMeta(array $data = [])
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
