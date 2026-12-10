@extends('welcome')
    @section('content')
        <h3 class="bg-red-500 p-6 mb-3">Home Page</h3>
        <a class="block p-3 bg-amber-400 mb-5" href="{{route('user')}}">User</a>
        <a class="block p-3 bg-amber-400" href="{{route('user.id',["5","Salomon"])}}">User ID</a>
    @endsection
    
