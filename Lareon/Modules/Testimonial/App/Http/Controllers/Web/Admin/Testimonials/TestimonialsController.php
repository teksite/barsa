<?php

namespace Lareon\Modules\Testimonial\App\Http\Controllers\Web\Admin\Testimonials;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Testimonial\App\Http\Controllers\Controller;
use Lareon\Modules\Testimonial\App\Http\Requests\Admin\NewTestimonialRequest;
use Lareon\Modules\Testimonial\App\Http\Requests\Admin\UpdateTestimonialRequest;
use Lareon\Modules\Testimonial\App\Logic\TestimonialLogic;
use Lareon\Modules\Testimonial\App\Models\Testimonial;
use Teksite\Lareon\Facade\WebResponse;

class TestimonialsController extends Controller implements HasMiddleware
{
    public function __construct(public TestimonialLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.testimonial.read'),
            new Middleware('can:admin.testimonial.create', only: ['create', 'store']),
            new Middleware('can:admin.testimonial.edit', only: ['edit', 'update']),
            new Middleware('can:admin.testimonial.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials = $this->logic->get()->result;
        return view('testimonial::admin.pages.testimonials.index', compact('testimonials' ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('testimonial::admin.pages.testimonials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewTestimonialRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.testimonials.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial)
    {
        return redirect($testimonial->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $testimonial)
    {
        return view('testimonial::admin.pages.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial)
    {
        $res = $this->logic->change($request->validated(), $testimonial);
        return WebResponse::byResult($res, route('admin.testimonials.edit', $testimonial))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial)
    {
        $res = $this->logic->delete($testimonial);
        return WebResponse::byResult($res, route('admin.testimonials.index'))->go();
    }
}
