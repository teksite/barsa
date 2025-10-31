@props(['model' ,'id'=>rand(10,100)])
<x-modal name="reply-comment" :show="$errors?->userDeletion->isNotEmpty()" maxWidth="5xl" id="{{$id}}">
      <div id="replyModalComment">
          <h3 class="!mb-1">
              {{__('reply to')}}
          </h3>
          <div class="grid md:grid-cols-2 gap-3">
              <div>
                  <figure class="flex gap-3 items-center">
                      <img src="{{asset('/storage/admin/avatar-default.jpg')}}" alt="{{__('reply to user')}}" width="50" height="50" id="replyToAvatar" loading="lazy" fetchpriority="low" decoding="async">
                      <span id="replyToAuthor" class="h3 font-bold"></span>
                  </figure>
                  <p id="replyToMessage" class="!mb-1 mt-3 text-sm"></p>
              </div>
              <div id="">
                  <x-comment.new :model="$model"/>
              </div>
          </div>
      </div>
</x-modal>
