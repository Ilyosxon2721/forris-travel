@extends('layouts.app')

@php $t = $post->translation; @endphp

@section('title', ($t?->title ?? 'Статья') . ' — FORRIS TRAVEL')
@section('meta_description', Str::limit(strip_tags($t?->excerpt ?? $t?->content ?? ''), 160))

@section('content')

    {{-- Breadcrumbs --}}
    <div class="bg-[#F8FAFD] border-b border-[#E8EDF7] py-3">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[var(--blue)]">Главная</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-[var(--blue)]">Блог</a>
                @if($post->category)
                    <span>/</span>
                    <a href="{{ route('blog.index', ['category' => $post->category]) }}" class="hover:text-[var(--blue)]">{{ ucfirst($post->category) }}</a>
                @endif
                <span>/</span>
                <span class="text-[var(--navy)] font-medium">{{ Str::limit($t?->title, 50) }}</span>
            </nav>
        </div>
    </div>

    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Category + Meta --}}
        <div class="flex flex-wrap items-center gap-3 mb-4">
            @if($post->category)
                <a href="{{ route('blog.index', ['category' => $post->category]) }}"
                   class="px-3 py-1 bg-blue-50 text-[var(--blue)] text-xs font-bold uppercase tracking-wider rounded-full">
                    {{ ucfirst($post->category) }}
                </a>
            @endif
            <span class="text-xs text-gray-400">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
            @if($post->views)
                <span class="text-xs text-gray-400 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    {{ number_format($post->views) }} просмотров
                </span>
            @endif
        </div>

        {{-- Title --}}
        <h1 class="font-['Barlow_Condensed'] text-3xl sm:text-5xl font-black text-[var(--navy)] uppercase leading-tight mb-6">
            {{ $t?->title ?? 'Статья' }}
        </h1>

        {{-- Excerpt --}}
        @if($t?->excerpt)
            <p class="text-xl text-gray-500 leading-relaxed mb-8 border-l-4 border-[var(--blue)] pl-5">
                {{ $t->excerpt }}
            </p>
        @endif

        {{-- Thumbnail --}}
        @if($post->thumbnail)
            <div class="mb-8 rounded-2xl overflow-hidden" style="max-height:480px;">
                <img src="{{ asset('storage/' . $post->thumbnail) }}"
                     alt="{{ $t?->title }}"
                     class="w-full object-cover" style="max-height:480px;">
            </div>
        @endif

        {{-- Content --}}
        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed mb-12">
            {!! nl2br(e($t?->content ?? '')) !!}
        </div>

        {{-- Author --}}
        @if($post->author)
        <div class="flex items-center gap-4 p-5 bg-[#F8FAFD] rounded-2xl border border-[#E8EDF7] mb-12">
            <div class="w-12 h-12 rounded-full bg-[var(--blue)] text-white flex items-center justify-center font-bold text-lg shrink-0">
                {{ strtoupper(substr($post->author->name, 0, 1)) }}
            </div>
            <div>
                <div class="font-semibold text-[var(--navy)]">{{ $post->author->name }}</div>
                <div class="text-sm text-gray-400">Автор статьи</div>
            </div>
        </div>
        @endif

        {{-- Share --}}
        <div class="flex items-center gap-3 mb-12">
            <span class="text-sm text-gray-500 font-semibold">Поделиться:</span>
            <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($t?->title ?? '') }}"
               target="_blank"
               class="px-4 py-2 bg-[#0088cc] text-white rounded-lg text-sm font-semibold hover:opacity-90 transition-opacity">
                Telegram
            </a>
        </div>

        {{-- Related --}}
        @if($related->count())
        <section class="border-t border-[#E8EDF7] pt-12">
            <h2 class="font-['Barlow_Condensed'] text-2xl font-black text-[var(--navy)] uppercase mb-6">Читайте также</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($related as $rel)
                    <x-blog-card :post="$rel" />
                @endforeach
            </div>
        </section>
        @endif

    </article>

@endsection
