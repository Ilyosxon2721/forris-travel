@props(['post', 'featured' => false])

@php
    $pt = $post->translation;
    $categoryLabels = [
        'travel' => ['label' => 'Путешествия', 'color' => 'bg-blue-50 text-blue-700'],
        'tips' => ['label' => 'Советы', 'color' => 'bg-emerald-50 text-emerald-700'],
        'news' => ['label' => 'Новости', 'color' => 'bg-amber-50 text-amber-700'],
        'reviews' => ['label' => 'Обзоры', 'color' => 'bg-purple-50 text-purple-700'],
        'guides' => ['label' => 'Гиды', 'color' => 'bg-rose-50 text-rose-700'],
    ];
    $cat = $categoryLabels[$post->category] ?? ['label' => ucfirst($post->category ?? 'Статья'), 'color' => 'bg-gray-100 text-gray-600'];
@endphp

@if($featured)
    {{-- Featured (large) variant --}}
    <div class="group relative rounded-xl overflow-hidden bg-white border border-gray-100 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(15,30,60,0.12)]">
        <a href="{{ route('blog.show', $post->slug) }}" class="block md:flex">
            {{-- Image --}}
            <div class="relative md:w-1/2 h-64 md:h-auto overflow-hidden">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/' . $post->thumbnail) }}"
                         alt="{{ $pt?->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">
                @else
                    <div class="w-full h-full min-h-[280px] bg-gradient-to-br from-[#162B52] to-[#1D56CE] flex items-center justify-center">
                        <span class="text-6xl opacity-30">📝</span>
                    </div>
                @endif
            </div>

            {{-- Content --}}
            <div class="md:w-1/2 p-8 flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $cat['color'] }}">{{ $cat['label'] }}</span>
                    <span class="text-[11px] text-gray-400">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                </div>
                <h3 class="font-['Barlow_Condensed'] text-2xl font-bold text-[#0F1E3C] uppercase leading-tight mb-3 group-hover:text-[#1D56CE] transition-colors duration-200">
                    {{ $pt?->title ?? 'Статья' }}
                </h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-3">
                    {{ Str::limit(strip_tags($pt?->excerpt ?? $pt?->content ?? ''), 200) }}
                </p>
                <div class="flex items-center gap-4 text-[11px] text-gray-400">
                    @if($post->author)
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $post->author->name }}
                        </span>
                    @endif
                    @if($post->views)
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            {{ number_format($post->views) }}
                        </span>
                    @endif
                </div>
            </div>
        </a>
    </div>
@else
    {{-- Standard card --}}
    <div class="group relative rounded-xl overflow-hidden bg-white border border-gray-100 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(15,30,60,0.12)]">
        <a href="{{ route('blog.show', $post->slug) }}" class="block">
            {{-- Image --}}
            <div class="relative h-52 overflow-hidden">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/' . $post->thumbnail) }}"
                         alt="{{ $pt?->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-[#162B52] to-[#1D56CE] flex items-center justify-center">
                        <span class="text-5xl opacity-30">📝</span>
                    </div>
                @endif

                {{-- Category badge --}}
                <div class="absolute top-3 left-3">
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider {{ $cat['color'] }}">{{ $cat['label'] }}</span>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-5">
                {{-- Meta --}}
                <div class="flex items-center gap-3 text-[11px] text-gray-400 mb-3">
                    <span>{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                    @if($post->views)
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            {{ number_format($post->views) }}
                        </span>
                    @endif
                </div>

                {{-- Title --}}
                <h3 class="font-['Barlow_Condensed'] text-lg font-semibold text-[#0F1E3C] uppercase leading-tight mb-2 group-hover:text-[#1D56CE] transition-colors duration-200 line-clamp-2">
                    {{ $pt?->title ?? 'Статья' }}
                </h3>

                {{-- Excerpt --}}
                <p class="text-sm text-gray-500 leading-relaxed line-clamp-2">
                    {{ Str::limit(strip_tags($pt?->excerpt ?? $pt?->content ?? ''), 100) }}
                </p>
            </div>
        </a>
    </div>
@endif
