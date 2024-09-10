<x-main::admin-layout>
    @section('title' , __('announcement'))
    @section('formRoute',route('admin.announcements.store'))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('announcement') , 'item'=>$announcement->title]))

    @section('hero-start')
        <x-main::link-header :title="__('all :title',['title'=>__('announcements')])" :href="route('admin.announcements.index')"/>
    @can('announcement-create')
            <x-main::link-header :title="__('new :title',['title'=>__('announcements')])" :href="route('admin.announcements.create')"/>
        @endcan
    @endsection
    @section('hero-end')

        @can('announcement-delete')
            <x-main::link-delete :route="route('admin.announcements.destroy',$announcement)" title="{{$announcement->title}}"/>
        @endcan
    @endsection
    <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-6">
      <div class="xl:col-span-2">
          <x-main::box class='mb-6'>
              <x-main::table :header="['','',]">
                  <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                      <th class="p-3 w-fit min-w-fit text-nowrap">{{__('users')}}</th>
                      <td class="p-3 text-xs">
                          @foreach($announcement->users as $user)
                              <span title="{{__('read at')}}: {{$user->pivot->read_at ?? '-'}}">
                                  {{$user->name}}({{$user->id}})
                              </span>

                          @endforeach
                      </td>
                  </tr>
                  <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                      <th class="p-3 w-fit min-w-fit text-nowrap">{{__('title')}}</th>
                      <td class="p-3">{{$announcement->title}}</td>
                  </tr>
                  <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                      <th class="p-3 w-fit min-w-fit text-nowrap">{{__('message')}}</th>
                      <td class="p-3"><pre class="pre-text">{{$announcement->message}}</pre></td>
                  </tr>

              </x-main::table>
          </x-main::box>
          <x-main::box class='mb-6'>
              <x-main::table :header="['','',]">
                  <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                      <th class="p-3">{{__('creator')}}</th>
                      <td class="p-3">
                          @if($announcement->creator_id)
                              <a href="{{$announcement->creator->path()}}" class="regular">{{$announcement->creator->name}}</a>
                          @else
                             SYSTEM
                          @endif
                      </td>
                  </tr>
                  <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                      <th class="p-3">{{__('pinned')}}</th>
                      <td class="p-3">{{$announcement->pinned ? __('yes') : __('no')}}</td>
                  </tr>
              </x-main::table>
          </x-main::box>
      </div>
       <div class="">
            @include('main::layouts.admin.sections.publish' , ['instance'=>$announcement])
        </div>
    </div>



</x-main::admin-layout>
