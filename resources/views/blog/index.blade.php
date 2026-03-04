@extends('layouts.app')

@section('title', 'Блог — советы путешественникам | FORRIS TRAVEL')
@section('meta_description', 'Статьи о путешествиях, гиды по направлениям, советы туристам и новости туризма.')

@section('content')

    {{-- Hero --}}
    <section style="background:linear-gradient(135deg,var(--navy) 0%,#162B52 60%,#1D3A7A 100%);padding:80px 0 60px;position:relative;overflow:hidden;">
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 80% 50%,rgba(29,86,206,0.25) 0%,transparent 60%);"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-[var(--gold-light)] text-xs font-semibold uppercase tracking-[3px] mb-3">Журнал</p>
            <h1 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-black text-white uppercase leading-tight mb-4">Блог</h1>
            <p class="text-white/60 text-lg">Полезные статьи, гиды и советы для путешественников</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Categories + Search --}}
        <div class="flex flex-wrap items-center gap-3 mb-10">
            <a href="{{ route('blog.index') }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ !request('category') ? 'bg-[var(--blue)] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Все
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.index', ['category' => $cat]) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('category') === $cat ? 'bg-[var(--blue)] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ ucfirst($cat) }}
                </a>
            @endforeach

            <form method="GET" action="{{ route('blog.index') }}" class="ml-auto flex gap-2">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Поиск статей..."
                    class="px-4 py-2 border border-gray-200 rounded-full text-sm focus:outline-none focus:border-[var(--blue)] w-48">
                <button type="submit" class="px-4 py-2 bg-[var(--blue)] text-white rounded-full text-sm font-semibold">Найти</button>
            </form>
        </div>

        {{-- Featured --}}
        @if($featured && !request('search') && !request('category'))
        <div class="mb-10">
            <x-blog-card :post="$featured" :featured="true" />
        </div>
        @endif

        {{-- Grid --}}
        @if($posts->isEmpty())
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📝</div>
                <h3 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-2">Статьи не найдены</h3>
                <a href="{{ route('blog.index') }}" class="btn-blue px-6 py-3 rounded-xl font-semibold text-sm inline-block mt-4">Сбросить фильтры</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($posts as $post)
                    @if($post->id !== $featured?->id || request('search') || request('category'))
                        <x-blog-card :post="$post" />
                    @endif
                @endforeach
            </div>

            {{ $posts->links() }}
        @endif
    </div>

@endsection
