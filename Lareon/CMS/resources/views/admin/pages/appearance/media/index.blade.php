<x-lareon::admin-layout>
    @section('title', __('file manager'))
    @section('description', __('in this page you can manage media files'))
   <div>
       <iframe src="{{route('admin.appearance.media.preview')}}" class="w-full h-auto min-h-screen"></iframe>
   </div>

</x-lareon::admin-layout>
