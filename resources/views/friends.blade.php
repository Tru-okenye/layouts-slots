<x-layout>


    @foreach($users as $user)
    <ul>
        <li>{{$user['name']}}</li>

        <li><a href="/friends/{{ $user['id'] }}">View user</a></li>
    
       
    </ul>
    @endforeach
</x-layout>