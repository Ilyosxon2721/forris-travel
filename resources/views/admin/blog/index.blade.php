@extends('layouts.admin')

@section('title', 'Блог')
@section('page-title', 'Блог')

@section('content')
    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Статьи блога</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $posts->total() }}</p>
        </div>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">+ Добавить статью</a>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.blog.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Название статьи..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:160px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Категория</label>
                    <select name="category" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все категории</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="status" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Черновик</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Опубликован</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.blog.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body">
            @if($posts->isEmpty())
                <div style="padding:48px;text-align:center;color:var(--text-muted);">
                    <div style="font-size:48px;margin-bottom:12px;">📝</div>
                    <p>Статьи не найдены</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Статья</th>
                            <th>Категория</th>
                            <th>Автор</th>
                            <th>Статус</th>
                            <th>Публикация</th>
                            <th>Просмотры</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            @php $t = $post->translation; @endphp
                            <tr>
                                <td>
                                    <div style="font-weight:600;font-size:14px;">{{ $t?->title ?? '—' }}</div>
                                    <div style="font-size:12px;color:var(--text-muted);">/blog/{{ $post->slug }}</div>
                                </td>
                                <td>
                                    @if($post->category)
                                        <span class="badge badge-blue">{{ $post->category }}</span>
                                    @else
                                        <span style="color:var(--text-muted);">—</span>
                                    @endif
                                </td>
                                <td style="font-size:13px;">{{ $post->author?->name ?? '—' }}</td>
                                <td>
                                    @if($post->status === 'published')
                                        <span class="badge badge-green">Опубликован</span>
                                    @else
                                        <span class="badge badge-gray">Черновик</span>
                                    @endif
                                </td>
                                <td style="font-size:13px;">
                                    {{ $post->published_at?->format('d.m.Y') ?? '—' }}
                                </td>
                                <td style="font-size:13px;">{{ number_format($post->views) }}</td>
                                <td>
                                    <div style="display:flex;gap:8px;">
                                        <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-sm btn-primary">Редактировать</a>
                                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" onsubmit="return confirm('Удалить статью?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background:#FEE2E2;color:#991B1B;border:none;">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if($posts->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border);">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
