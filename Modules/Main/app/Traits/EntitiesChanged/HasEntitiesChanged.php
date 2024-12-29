<?php

namespace Modules\Main\Traits\EntitiesChanged;

use Modules\Main\Events\PageChangedEvent;

trait HasEntitiesChanged
{
    /**
     * Boot the trait and listen for model events.
     */
    public static function bootHasEntitiesChanged()
    {

        // Listen for create, update, and delete events
        static::created(function ($model) {
            event(new PageChangedEvent($model, 'created'));
        });

        static::updated(function ($model) {
            event(new PageChangedEvent($model, 'updated'));
        });

        static::deleted(function ($model) {
            event(new PageChangedEvent($model, 'deleted'));
        });
    }
}
