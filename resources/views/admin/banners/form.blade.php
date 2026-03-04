@extends('layouts.admin')

@section('title', isset($banner) ? 'Редактировать баннер' : 'Новый баннер')
@section('page-title', isset($banner) ? 'Редактировать баннер' : 'Новый баннер')

@section('styles')
<style>
    .form-wrap { max-width: 700px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display:block;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:6px; }
    .form-control { width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;color:var(--text);background:#fff;transition:border-color 0.2s; }
    .form-control:focus { outline:none;border-color:var(--blue); }
    .form-row { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
    .section-card { background:#fff;border:1px solid var(--border);border-radius:10px;padding:24px;margin-bottom:20px; }
    .section-title { font-size:15px;font-weight:700;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--border); }
</style>
@endsection

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.banners.index') }}" style="color:var(--text-muted);font-size:14px;">← Все баннеры</a>
    </div>

    <div class="form-wrap">
        <form method="POST"
              action="{{ isset($banner) ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if(isset($banner)) @method('PUT') @endif

            <div class="section-card">
                <div class="section-title">Содержимое баннера</div>

                <div class="form-group">
                    <label class="form-label">Заголовок *</label>
                    <input type="text" name="title"
                        value="{{ old('title', $banner->title ?? '') }}"
                        class="form-control" placeholder="Горящие туры в Дубай" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Подзаголовок</label>
                    <textarea name="subtitle" class="form-control" rows="2"
                        placeholder="Скидки до 40% на лучшие отели">{{ old('subtitle', $banner->subtitle ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Ссылка (URL)</label>
                    <input type="url" name="link"
                        value="{{ old('link', $banner->link ?? '') }}"
                        class="form-control" placeholder="https://forristravel.uz/tours">
                </div>
            </div>

            <div class="section-card">
                <div class="section-title">Изображение</div>

                @if(isset($banner) && $banner->image_path)
                    <div style="margin-bottom:16px;">
                        <img src="{{ asset('storage/' . $banner->image_path) }}"
                             alt="{{ $banner->title }}"
                             style="max-width:100%;border-radius:8px;border:1px solid var(--border);max-height:200px;object-fit:cover;">
                    </div>
                @endif

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">{{ isset($banner) ? 'Заменить изображение' : 'Изображение *' }}</label>
                    <input type="file" name="image" accept="image/*" class="form-control"
                        {{ !isset($banner) ? 'required' : '' }}>
                    <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">Рекомендуемый размер: 1920×600px. Макс. 5 МБ.</p>
                </div>
            </div>

            <div class="section-card">
                <div class="section-title">Настройки</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Страница *</label>
                        <select name="page" class="form-control">
                            @foreach(['home' => 'Главная', 'tours' => 'Туры', 'flights' => 'Авиабилеты', 'hotels' => 'Отели'] as $val => $label)
                                <option value="{{ $val }}" {{ old('page', $banner->page ?? 'home') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Порядок</label>
                        <input type="number" name="sort_order"
                            value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                            class="form-control" min="0">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>
                        <span style="font-size:14px;font-weight:500;">Баннер активен</span>
                    </label>
                </div>
            </div>

            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    {{ isset($banner) ? 'Сохранить изменения' : 'Создать баннер' }}
                </button>
                <a href="{{ route('admin.banners.index') }}" class="btn" style="background:var(--bg);border:1px solid var(--border);">Отмена</a>
            </div>
        </form>
    </div>
@endsection
