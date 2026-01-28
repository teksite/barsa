<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit', $page)}}</x-slot>
    <main>
        <h1 class="text-center mt-24">{{__('blog')}}</h1>
       @if(isset($pinnedPosts) && count($pinnedPosts))
            <section class="inner-container flex items-center">
                <div>
                    <h2>
                        {{__('important posts')}}
                    </h2>
                    <div class="flex flex-col lg:flex-row items-center gap-6">
                        <div class="lg:w-1/2">
                            <a href="{{$pinnedPosts->first()?->path()}}" class="w-full h-full">
                                <figure class="flex items-center flex-col justify-between gap-3">
                                    <img class="w-full h-full" decoding="sync" fetchpriority="high" loading="eager" src="{{$pinnedPosts->first()->featured_image}}" alt="{{$pinnedPosts->first()->title}}" width="600" height="300">
                                    <figcaption>
                                        {{$pinnedPosts->first()?->title}}
                                    </figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="lg:w-1/2 space-y-3">
                            @foreach($pinnedPosts ?? [] as $item)
                                @if($loop->index > 0)
                                    <div class="">
                                        <a href="{{$item->path()}}">
                                            <figure class="flex flex-col lg:flex-row items-center gap-6">
                                                <img src="{{$item->featured_image}}" alt="{{$item->title}}" width="150" height="75" loading="lazy" decoding="async" fetchpriority="high">
                                                <figcaption class="text-center lg:text-start">
                                                    {{$item->title}}
                                                </figcaption>
                                            </figure>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
       @endif
        <hr class="border-slate-300 mx-auto w-11/12 my-24">

        <section class="inner-container-wide mb-24">
          <div class="grid gap-12 xl:grid-cols-5">
              <div class="xl:col-span-4 order-2 xl:order-1">
                  <h2 class="text-center mb-24" id="posts">
                      {{request()->categories ? request()->categories :__('posts')}}
                  </h2>
                  <ul class="grid gap-12 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-3 2xl:grid-cols-4" id="all-posts">
                      @foreach($posts as $post)
                          <li>
                              <x-box class="!p-0 h-full overflow-hidden relative">
                                  <article class="flex flex-col justify-between h-full">
                                      <header>
                                          <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="600" height="300"
                                               class="w-full h-auto mb-3" loading="lazy" fetchpriority="low" decoding="async">
                                          <h3 class="text-sm text-center px-3 !mb-0">
                                              <a href="{{$post->path()}}">{{$post->title}}</a>
                                          </h3>
                                      </header>
                                     <div>
                                         <hr class="my-3 border-zinc-300">
                                         <footer class="text-end px-3 py-1">
                                             <div class="flex items-center justify-between gap-3">
                                             <span
                                                 class="text-slate-600 text-sm relative z-10">
                                                 {{$post->categories->first()->title}}
                                             </span>
                                                 <a href="{{$post->path()}}"
                                                    title="{{__('visit :title',['title'=>$post->title])}}"
                                                    class="regular font-bold text-sm p-1">
                                                     {{__('read')}}
                                                 </a>
                                             </div>
                                         </footer>
                                     </div>
                                  </article>
                              </x-box>
                          </li>
                      @endforeach
                  </ul>
                  <div class="my-6">
                      {!! $posts->appends($_GET)->links() !!}
                  </div>
              </div>
              <aside class="xl:col-span-1 order-1 xl:order-2">
                  <form action="" class="block xl:hidden mb-6 mt-12  bordering p-3 rounded-lg">
                      <div class="flex items-center justify-between">
                          <div class="flex items-center gap-3 w-full">
                              <x-input.label :title="__('category')" for="group-selector" />
                              <x-input.select title="{{__('choose category')}}" name="categories" id="group-selector">
                                  <option value="">{{__('show all')}}</option>
                                  @foreach($categories as $group)
                                      <option class="text-sm" value="{{$group->title}}"  @selected(request()->categories == $group->title)>
                                          {{$group->title}}
                                      </option>
                                  @endforeach
                              </x-input.select>
                          </div>
                          <x-button.solid type="submit" title="submit" class="min-w-fit w-fit" size="md">
                              {{__('filter')}}
                          </x-button.solid>
                      </div>
                  </form>
                  <div class="hidden xl:block  bordering p-3 rounded-lg">
                      <h2 class="text-center">
                          {{__('categories')}}
                      </h2>
                      <hr class="border-zinc-300 mt-6 mb-6">
                      <nav>
                          <ul class="space-y-6 list-circle list-inside flex items-center justify-start xl:block flex-wrap  gap-6">
                              <li class="">
                                  <a href="{{request()->fullUrlWithoutQuery('categories')}}"
                                     class="rounded-lg p-3">
                                      {{__('all')}}
                                  </a>
                              </li>
                              @foreach($categories as $category)
                                  @if($category->posts()->count())
                                      <li class="">
                                          <a href="{{route('blog.posts.index')}}/?categories={{$category->title}}#posts"
                                             class="rounded-lg p-3 ">
                                              {{$category->title}}
                                          </a>
                                      </li>
                                  @endif

                              @endforeach
                          </ul>
                      </nav>
                  </div>
              </aside>
          </div>
        </section>
    </main>
</x-client-layout>
