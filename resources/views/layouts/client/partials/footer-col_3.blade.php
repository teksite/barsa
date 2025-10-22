<section id="footer-col-3" class="footer-col mx-auto w-full">
    <h3 class="!mb-0 text-gray-200">{{__('last posts')}}</h3>
    <hr class="my-3 border-main_color">
    <ul class="space-y-6 text-zinc-50 list-disc list-inside  text-sm">
        @foreach(\Lareon\Modules\Blog\App\Models\Post::query()->latest()->limit(3)->get() as $post)
            <li class="">
                <a href="{{$post->path()}}" class="regular-white">
                    {{$post->title}}
                </a>
            </li>
        @endforeach
    </ul>
</section>
