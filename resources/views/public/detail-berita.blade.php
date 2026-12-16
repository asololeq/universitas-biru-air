@extends('layouts.public')
@section('title', $post->judul)
@section('content')
<article class="mx-auto max-w-4xl px-4 py-12"><p class="text-sm text-light-secondary">{{ $post->kategori }}</p><h1 class="mt-2 font-headline text-4xl font-bold">{{ $post->judul }}</h1><p class="mt-4 text-lg">{{ $post->ringkasan }}</p><div class="prose mt-8 max-w-none">{!! nl2br(e($post->konten)) !!}</div><h2 class="mt-12 text-2xl font-bold">Berita &amp; Pengumuman Lainnya</h2><div class="mt-4 grid gap-4">@foreach($relatedPosts as $related)<a href="{{ route('public.berita.show', $related->slug) }}">{{ $related->judul }}</a>@endforeach</div></article>
@endsection
