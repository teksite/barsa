<?php

namespace Lareon\Modules\Testimonial\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\Modules\Testimonial\App\Models\Testimonial;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class TestimonialLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Testimonial::class, ['body' , 'author'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            return Testimonial::query()->create($inputs);
        });
    }

    public function change(array $inputs, Testimonial $testimonial)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $testimonial) {
            $testimonial->update($inputs);
            return $testimonial;
        });
    }

    public function delete(Testimonial $testimonial)
    {
        return app(ServiceWrapper::class)(function () use ($testimonial) {
            $testimonial->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Testimonial::class;
    }


}

