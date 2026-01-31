@can('admin.course.read')
    <x-lareon::box>
        <section class="gap-6 grid grid-cols-3">
            <div class="flex flex-col gap-3 items-center justify-center p-3">
                <div class="aspect-square bg-blue-600 inline-flex flex-col gap-3 items-center justify-center rounded-full p-3">
                 <span class=" aspect-square bg-slate-100 w-16 h-16 inline-flex items-center justify-center rounded-full p-3">
                <span class="font-bold">
                     {{\Lareon\Modules\Academy\App\Models\CourseGroup::count()}}
                 </span>
            </span>
                </div>
                <span class="font-bold">
            {{__('groups')}}
        </span>
            </div>
            <div class="flex flex-col gap-3 items-center justify-center p-3">
                <div class="aspect-square bg-blue-600 inline-flex flex-col gap-3 items-center justify-center rounded-full p-3">
                <span class=" aspect-square bg-slate-100 w-16 h-16 inline-flex items-center justify-center rounded-full p-3">
                    <span class="font-bold">
                         {{\Lareon\Modules\Academy\App\Models\Course::count()}}
                     </span>
                </span>

                </div>
                <span class="font-bold">
            {{__('courses')}}
        </span>
            </div>
            <div class="flex flex-col gap-3 items-center justify-center p-3">
                <div class="aspect-square bg-blue-600 inline-flex gap-3 items-center justify-center rounded-full p-3">
            <span class=" aspect-square bg-slate-100 w-16 h-16 inline-flex items-center justify-center rounded-full p-3">
                <span class="font-bold">
                     {{\Lareon\Modules\Academy\App\Models\Episode::count()}}
                 </span>
            </span>
                </div>
                <span class="font-bold">
            {{__('episodes')}}
        </span>
            </div>

        </section>
    </x-lareon::box>
@endcan
