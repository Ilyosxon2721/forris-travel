@extends('layouts.admin')

@section('title', 'Баннеры')
@section('page-title', 'Баннеры')

@section('content')
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Баннеры слайдера</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Перетащите для изменения порядка</p>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">+ Добавить баннер</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($banners->isEmpty())
                <div style="padding:48px;text-align:center;color:var(--text-muted);">
                    <div style="font-size:48px;margin-bottom:12px;">🖼️</div>
                    <p>Баннеры не добавлены</p>
                    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary" style="margin-top:16px;">Добавить первый баннер</a>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px;">⠿</th>
                            <th>Баннер</th>
                            <th>Страница</th>
                            <th>Ссылка</th>
                            <th>Статус</th>
                            <th>Порядок</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody id="sortableList">
                        @foreach($banners as $banner)
                            <tr data-id="{{ $banner->id }}" style="cursor:grab;">
                                <td style="color:var(--text-muted);font-size:18px;text-align:center;">⠿</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <img src="{{ asset('storage/' . $banner->image_path) }}"
                                             alt="{{ $banner->title }}"
                                             style="width:80px;height:50px;object-fit:cover;border-radius:6px;border:1px solid var(--border);">
                                        <div>
                                            <div style="font-weight:600;font-size:14px;">{{ $banner->title }}</div>
                                            @if($banner->subtitle)
                                                <div style="font-size:12px;color:var(--text-muted);">{{ Str::limit($banner->subtitle, 50) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-blue">{{ $banner->page }}</span>
                                </td>
                                <td style="font-size:12px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $banner->link ?? '—' }}
                                </td>
                                <td>
                                    @if($banner->is_active)
                                        <span class="badge badge-green">Активен</span>
                                    @else
                                        <span class="badge badge-gray">Скрыт</span>
                                    @endif
                                </td>
                                <td style="font-size:13px;color:var(--text-muted);">{{ $banner->sort_order }}</td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-primary">Изменить</a>
                                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Удалить баннер?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background:#FEE2E2;color:#991B1B;border:none;">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Simple drag-n-drop reorder via fetch
    const tbody = document.getElementById('sortableList');
    if (tbody) {
        let dragging = null;

        tbody.querySelectorAll('tr').forEach(row => {
            row.setAttribute('draggable', true);

            row.addEventListener('dragstart', () => { dragging = row; row.style.opacity = '0.5'; });
            row.addEventListener('dragend', () => {
                row.style.opacity = '1';
                dragging = null;
                saveOrder();
            });
            row.addEventListener('dragover', e => {
                e.preventDefault();
                const after = row.getBoundingClientRect().top + row.offsetHeight / 2 < e.clientY;
                tbody.insertBefore(dragging, after ? row.nextSibling : row);
            });
        });

        function saveOrder() {
            const ids = [...tbody.querySelectorAll('tr')].map(r => r.dataset.id);
            fetch('{{ route('admin.banners.reorder') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ items: ids }),
            });
        }
    }
</script>
@endsection
