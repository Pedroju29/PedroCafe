@extends('layouts.app')

@section('content')
<div class="text-center py-16">
    <h1 class="text-4xl font-bold mb-4">Welcome to Pedro Café</h1>
    <p class="mb-6 text-gray-600">Delicious coffee & treats.</p>
    <a href="{{ route('menu.index') }}" class="bg-blue-600 text-white px-5 py-3 rounded">View menu</a>
</div>
@endsection
