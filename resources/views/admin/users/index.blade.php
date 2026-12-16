@extends('layouts.public')
@section('title', 'Manajemen Pengguna')
@section('content')
<section class="max-w-7xl mx-auto px-4 py-12"><h1 class="font-headline text-3xl font-bold text-light-primary">Manajemen Pengguna</h1><div class="mt-6 bg-white border rounded p-4"><ul>@foreach($users as $user)<li class="py-2 border-b">{{ $user->name }} — {{ $user->email }} ({{ $user->role }})</li>@endforeach</ul></div></section>
@endsection
