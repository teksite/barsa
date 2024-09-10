@props(['route'])
<form action="{{$route}}" method="POST">
    @csrf @method('PATCH')

    <button class="inline-flex justify-center items-center" type="submit">
       <i class="tkicon reload fill-none stroke-blue-600"></i>
    </button>

</form>
