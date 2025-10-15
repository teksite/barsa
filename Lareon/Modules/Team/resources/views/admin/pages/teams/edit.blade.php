<x-lareon::admin-editor-layout type="update"  :instance="$team">
    @section('title', __('edit the :title',['title'=>__('team') . " ($team->name)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('team') . " ($team->name)"]))

    @section('formRoute', route('admin.teams.update', $team))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.teams.index')" :title="__('all :title',['title'=>__('teams')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.teams.create')" :title="__('new :title',['title'=>__('teams')])" color="create" can="admin.team.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.teams.destroy', $team)" can="admin.team.delete"/>
    @endsection
    @section('form')
        <x-lareon::accordion.box :title="__('contact')" :accordion="false">
            <section>
                <div class="grid gap-6 md:grid-cols-2 mb-6">
                    <x-lareon::sections.text :value="old('name' , $team->name)" :title="__('name')" name="name"
                                             :placeholder="__('enter a unique :title',['title'=>__('name')])"
                                             :required="true"/>
                    <x-lareon::sections.text :value="old('label' , $team->label)" :title="__('label')" name="label"
                                             :placeholder="__('write a :title',['title'=>__('label')])"
                                             :required="false"/>

                    <x-lareon::sections.text :value="old('url' , $team->url)" :title="__('url')" name="url" dir="ltr"
                                             :placeholder="__('write a :title',['title'=>__('link')])"
                                             :required="false"/>

                </div>
                <div class="w-full mb-6">
                    <x-lareon::input.label :title="__('description')" for="contact_body"/>
                    <x-lareon::input.textarea name="excerpt" id="contact_excerpt"
                                              class="block w-full">{!!old('excerpt' ,$team->excerpt) ?? '' !!}</x-lareon::input.textarea>
                </div>
                <div class="grid gap-6 md:grid-cols-2 mb-6">
                    <x-lareon::sections.text :value="old('linkedin' , $team->linkedin)" :title="__('linkedin')" name="linkedin" dir="ltr"
                                             :placeholder="__('write a :title',['title'=>__('linkedin')])"
                                             :required="false"/>
                    <x-lareon::sections.text :value="old('whatsapp' , $team->whatsapp)" :title="__('whatsapp')" name="whatsapp" dir="ltr"
                                             :placeholder="__('write a :title',['title'=>__('whatsapp')])"
                                             :required="false"/>
                    <x-lareon::sections.text :value="old('telegram' , $team->telegram)" :title="__('telegram')" name="telegram" dir="ltr"
                                             :placeholder="__('write a :title',['title'=>__('telegram')])"
                                             :required="false"/>

                    <x-lareon::sections.text :value="old('email' , $team->email)" :title="__('email')" name="email" dir="ltr"
                                             :placeholder="__('write a :title',['title'=>__('email')])" type="email"
                                             :required="false"/>
                    <x-lareon::sections.text :value="old('phone' , $team->phone)" :title="__('phone')" name="phone" dir="ltr"
                                             :placeholder="__('write a :title',['title'=>__('phone')])" type="tel"
                                             :required="false"/>

                </div>
            </section>
        </x-lareon::accordion.box>


    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $team->featured_image}}" :title="__('featured image')" name="featured_image" />
    @endsection
</x-lareon::admin-editor-layout>
