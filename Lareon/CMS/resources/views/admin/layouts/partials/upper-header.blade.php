<div class="p-0.5 mb-6 flex flex-wrap items-center justify-between">
    <ul class="min-w-fit w-fit flex items-center justify-start gap-3">
       <li>
           <a href="{{route('admin.dashboard')}}" class="flex items-center gap-1 btn-stroke bg-slate-50">
               <i class="tkicon" data-icon="gage"></i>
               <span>
                {{__('dashboard')}}
           </span>
           </a>
       </li>
        @if(isset($moduleData) && is_array($moduleData))
                @foreach($moduleData as $data )
                    <li>
                        <a href="{{$data['link']}}" class="flex items-center gap-1 bg-slate-100 ">
                          @isset($data['icon'])
                                <i class="tkicon" data-icon="{{$data['icon']}}"></i>
                            @elseif($data['title'])
                              <span>
                                  {{$data['title']}}
                              </span>
                            @endisset
                            <span class="bg-red-600 text-zinc-50 rounded-full flex items-center justify-center text-center text-xs font-bold p-1 aspect-square ">
                                {{$data['count'] ?? 0}}
                            </span>
                        </a>
                    </li>
                @endforeach
        @endisset
    </ul>
    <hr class="border-dotted border-gray-300  my-3">
    <div class="min-w-fit w-fit flex justify-end  items-center gap-6 btn-stroke bg-slate-50">
        <a href="{{route('admin.setlang')}}">
            Fa\En
        </a>
        <a href="/">
            <i class="tkicon" data-icon="world"></i>
        </a>
        @if(\Illuminate\Support\Facades\Route::has('panel.dashboard'))
            <a href="{{route('panel.dashboard')}}">
                <i class="tkicon" data-icon="user"></i>
            </a>
        @endif
        <button class="hover:cursor-pointer" type="button" role="switch" @click="togglesSidebar()">
            <i class="tkicon" data-icon="bar-3"></i>
        </button>
    </div>
</div>
