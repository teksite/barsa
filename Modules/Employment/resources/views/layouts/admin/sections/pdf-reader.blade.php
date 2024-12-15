<x-main::accordion.single :title="__('resume')" :open="$open">

@if(isset($instance) && $instance->file && file_exists(public_path($instance->file)))
        <iframe src="{{url($instance->file)}}" width="100%" height="600px" type="application/pdf"></iframe>

    @else
        <p>
            {{__('the resume is deleted or is not uploaded')}}
        </p>
@endif
</x-main::accordion.single>


