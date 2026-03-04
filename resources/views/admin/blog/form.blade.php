@extends('layouts.admin')

@section('title', $post ? 'Редактировать статью' : 'Новая статья')
@section('page-title', $post ? 'Редактировать статью' : 'Новая статья')

@section('styles')
<style>
    .form-grid { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 6px; }
    .form-control { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 6px; font-family: inherit; font-size: 14px; color: var(--text); background: #fff; transition: border-color 0.2s; }
    .form-control:focus { outline: none; border-color: var(--blue); }
    textarea.form-control { resize: vertical; min-height: 120px; }
    .tabs { display: flex; gap: 0; border-bottom: 2px solid var(--border); margin-bottom: 24px; }
    .tab { padding: 10px 20px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; background: none; color: var(--text-muted); border-bottom: 2px solid transparent; margin-bottom: -2px; transition: all 0.2s; }
    .tab.active { color: var(--blue); border-bottom-color: var(--blue); }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }
    .section-card { background: #fff; border: 1px solid var(--border); border-radius: 10px; padding: 20px; margin-bottom: 20px; }
    .section-title { font-size: 14px; font-weight: 700; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border); }
</style>
@endsection

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.blog.index') }}" style="color:var(--text-muted);font-size:14px;">← Все статьи</a>
    </div>

    <form method="POST"
          action="{{ $post ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($post) @method('PUT') @endif

        <div class="form-grid">
            {{-- Left column --}}
            <div>
                {{-- Tabs for languages --}}
                <div class="tabs">
                    <button type="button" class="tab active" onclick="switchTab(event, 'ru')">🇷🇺 Русский</button>
                    <button type="button" class="tab" onclick="switchTab(event, 'uz')">🇺🇿 Узбекский</button>
                    <button type="button" class="tab" onclick="switchTab(event, 'en')">🇬🇧 English</button>
                </div>

                @foreach(['ru' => 'Русский', 'uz' => "O'zbek", 'en' => 'English'] as $locale => $langLabel)
                    @php $tr = $post?->translations->firstWhere('locale', $locale); @endphp
                    <div id="tab-{{ $locale }}" class="tab-pane {{ $locale === 'ru' ? 'active' : '' }}">
                        <div class="section-card">
                            <div class="section-title">{{ $langLabel }}</div>

                            <div class="form-group">
                                <label class="form-label">Заголовок</label>
                                <input type="text" name="translations[{{ $locale }}][title]"
                                    value="{{ old("translations.{$locale}.title", $tr?->title) }}"
                                    class="form-control" placeholder="Заголовок статьи...">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Краткое описание (excerpt)</label>
                                <textarea name="translations[{{ $locale }}][excerpt]"
                                    class="form-control" rows="3"
                                    placeholder="Краткое описание для превью...">{{ old("translations.{$locale}.excerpt", $tr?->excerpt) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Содержание</label>
                                <textarea name="translations[{{ $locale }}][content]"
                                    class="form-control" rows="12"
                                    placeholder="Текст статьи...">{{ old("translations.{$locale}.content", $tr?->content) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="translations[{{ $locale }}][meta_title]"
                                    value="{{ old("translations.{$locale}.meta_title", $tr?->meta_title) }}"
                                    class="form-control">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Meta Description</label>
                                <textarea name="translations[{{ $locale }}][meta_description]"
                                    class="form-control" rows="2">{{ old("translations.{$locale}.meta_description", $tr?->meta_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Right sidebar --}}
            <div>
                <div class="section-card">
                    <div class="section-title">Публикация</div>

                    <div class="form-group">
                        <label class="form-label">Статус</label>
                        <select name="status" class="form-control">
                            <option value="draft" {{ old('status', $post?->status) === 'draft' ? 'selected' : '' }}>Черновик</option>
                            <option value="published" {{ old('status', $post?->status) === 'published' ? 'selected' : '' }}>Опубликован</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Дата публикации</label>
                        <input type="datetime-local" name="published_at"
                            value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}"
                            class="form-control">
                    </div>

                    <div style="display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">
                            {{ $post ? 'Сохранить' : 'Создать' }}
                        </button>
                        <a href="{{ route('admin.blog.index') }}" class="btn" style="background:var(--bg);border:1px solid var(--border);">Отмена</a>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-title">Основное</div>

                    <div class="form-group">
                        <label class="form-label">URL (slug)</label>
                        <input type="text" name="slug"
                            value="{{ old('slug', $post?->slug) }}"
                            class="form-control" placeholder="url-stati" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Категория</label>
                        <input type="text" name="category"
                            value="{{ old('category', $post?->category) }}"
                            class="form-control" placeholder="Направления, Советы...">
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-title">Обложка</div>

                    @if($post?->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}"
                             alt="thumbnail"
                             style="width:100%;border-radius:6px;margin-bottom:12px;object-fit:cover;height:160px;">
                    @endif

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Изображение</label>
                        <input type="file" name="thumbnail" accept="image/*" class="form-control">
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    function switchTab(e, locale) {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        e.target.classList.add('active');
        document.getElementById('tab-' + locale).classList.add('active');
    }
</script>
@endsection
