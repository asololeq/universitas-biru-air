@extends('layouts.public')
@section('title', 'Berita')
@section('content')
<section class="max-w-7xl mx-auto px-4 py-12"><h1 class="font-headline text-3xl font-bold">Pusat Berita Universitas Biru Air</h1><div class="mt-8 grid gap-6 md:grid-cols-3">@forelse($posts as $post)<article class="rounded-lg border bg-white p-5"><p class="text-sm text-light-secondary">{{ $post->kategori }}</p><h2 class="mt-2 text-xl font-bold"><a href="{{ route('public.berita.show', $post->slug) }}">{{ $post->judul }}</a></h2><p class="mt-2">{{ $post->ringkasan }}</p></article>@empty<p>Belum ada berita.</p>@endforelse</div><div class="mt-8">{{ $posts->withQueryString()->links() }}</div></section>
@endsection
