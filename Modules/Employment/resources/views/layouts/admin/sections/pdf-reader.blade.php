<x-main::accordion-editor :title="__('resume')" :open="$open">

@if(isset($instance) && $instance->file && file_exists(public_path($instance->file)))
        <object  data="{{url($instance->file)}}" width="800" height="600" class="w-full block" type="application/pdf"></object>
@else
        <p>
            {{__('the resume is deleted or is not uploaded')}}
        </p>
@endif
</x-main::accordion-editor>


