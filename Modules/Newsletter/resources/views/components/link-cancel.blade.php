@props(['route'])
<form action="{{$route}}" method="POST">
    @csrf @method('delete')

    <button class="inline-flex justify-center items-center" type="submit">
       <i class="tkicon ban fill-none stroke-red-600"></i>
    </button>

</form>
