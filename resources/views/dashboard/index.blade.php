
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_context', 'Ringkasan Kapasitas & Bucket Penyimpanan')

@php
    $formatBytes = function ($bytes) {
        $bytes = (float) ($bytes ?? 0);

        if ($bytes <= 0) return '0 MB';
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';

        return number_format($bytes / 1048576, 2) . ' MB';
    };

    $colors = [
        ['bg' => '#eff6ff', 'color' => '#2563eb'],
        ['bg' => '#ecfdf5', 'color' => '#059669'],
        ['bg' => '#fffbeb', 'color' => '#d97706'],
        ['bg' => '#f5f3ff', 'color' => '#7c3aed'],
        ['bg' => '#fff1f2', 'color' => '#e11d48'],
        ['bg' => '#ecfeff', 'color' => '#0891b2'],
    ];

    $bucketMeta = function ($name) {
        return match ($name) {
            'bucket-akademik' => ['icon' => 'bi-mortarboard-fill', 'tag' => 'Mahasiswa'],
            'bucket-dosen' => ['icon' => 'bi-person-badge-fill', 'tag' => 'Dosen'],
            'bucket-materi' => ['icon' => 'bi-journal-bookmark-fill', 'tag' => 'Perkuliahan'],
            'bucket-administrasi' => ['icon' => 'bi-file-earmark-check-fill', 'tag' => 'Administrasi'],
            'bucket-arsip' => ['icon' => 'bi-archive-fill', 'tag' => 'Arsip'],
            default => ['icon' => 'bi-folder-fill', 'tag' => 'Bucket'],
        };
    };
@endphp

@push('styles')
<style>
    .dash-page {
        color: #0f172a;
        padding-bottom: 30px;
    }

    .dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 28px;
    }

    .dash-title {
        font-size: 1.7rem;
        font-weight: 750;
        letter-spacing: -.7px;
        margin-bottom: 6px;
    }

    .dash-subtitle {
        color: #64748b;
        font-size: .9rem;
        margin: 0;
    }

    .dash-btn {
        border-radius: 10px;
        font-weight: 600;
        padding: 10px 16px;
        font-size: .87rem;
    }

    .dash-stat {
        height: 100%;
        padding: 21px;
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        transition: .2s ease;
    }

    .dash-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, .055);
        border-color: #dbeafe;
    }

    .dash-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 19px;
    }

    .dash-stat-label {
        color: #64748b;
        font-size: .84rem;
        font-weight: 600;
    }

    .dash-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .dash-stat-value {
        font-size: 1.8rem;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.6px;
        color: #0f172a;
    }

    .dash-stat-note {
        color: #94a3b8;
        font-size: .78rem;
        margin-top: 7px;
    }

    .dash-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 34px;
        margin-bottom: 18px;
    }

    .dash-section-title {
        font-size: 1.08rem;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .dash-toolbar {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 19px;
    }

    .dash-search {
        position: relative;
        flex: 1;
    }

    .dash-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .dash-search input {
        width: 100%;
        height: 45px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0 15px 0 42px;
        outline: none;
        background: white;
        font-size: .88rem;
    }

    .dash-search input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .dash-view-btn {
        width: 43px;
        height: 43px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dash-view-btn.active {
        color: #2563eb;
        border-color: #bfdbfe;
        background: #eff6ff;
    }

    .dash-bucket-card {
        height: 100%;
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: .2s ease;
    }

    .dash-bucket-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .055);
    }

    .dash-bucket-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 19px;
    }

    .dash-bucket-icon {
        width: 49px;
        height: 49px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .dash-bucket-card h5 {
        font-size: .98rem;
        font-weight: 750;
        color: #172033;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .dash-bucket-desc {
        color: #64748b;
        font-size: .82rem;
        line-height: 1.6;
        min-height: 40px;
        margin-bottom: 19px;
    }

    .dash-bucket-footer {
        border-top: 1px solid #f1f5f9;
        padding-top: 15px;
    }

    .dash-bucket-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 17px;
        color: #64748b;
        font-size: .77rem;
        margin-bottom: 15px;
    }

    .dash-bucket-stats i {
        margin-right: 5px;
        color: #94a3b8;
    }

    .dash-open-btn {
        width: 100%;
        border-radius: 9px;
        font-weight: 600;
        padding: 9px;
        font-size: .84rem;
    }

    .dash-empty {
        text-align: center;
        padding: 55px 20px;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
    }

    .dash-empty-icon {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 29px;
    }

    /* List view */
    .dash-list-mode {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .dash-list-mode .dash-bucket-item {
        width: 100%;
    }

    .dash-list-mode .dash-bucket-card {
        flex-direction: row;
        align-items: center;
        gap: 20px;
        padding: 15px 19px;
    }

    .dash-list-mode .dash-bucket-top {
        margin: 0 0 9px;
        justify-content: flex-start;
    }

    .dash-list-mode .dash-bucket-body {
        flex: 1;
        min-width: 0;
    }

    .dash-list-mode .dash-bucket-desc {
        min-height: 0;
        margin: 0;
    }

    .dash-list-mode .dash-bucket-footer {
        border: 0;
        padding: 0;
        min-width: 180px;
    }

    .dash-list-mode .dash-bucket-stats {
        margin-bottom: 10px;
    }

    @media(max-width: 767px) {
        .dash-list-mode .dash-bucket-card {
            flex-wrap: wrap;
        }

        .dash-list-mode .dash-bucket-footer {
            width: 100%;
        }
    }

    @media(max-width: 576px) {
        .dash-title {
            font-size: 1.4rem;
        }

        .dash-stat-value {
            font-size: 1.55rem;
        }

        .dash-toolbar {
            flex-wrap: wrap;
        }

        .dash-search {
            flex-basis: 100%;
        }

        .dash-header .dash-btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')

<div class="dash-page">

    {{-- HEADER --}}
    <div class="dash-header">
        <div>
            <h2 class="dash-title">Dashboard Penyimpanan</h2>
            <p class="dash-subtitle">
                Pantau dan kelola seluruh dokumen Anda dalam satu tempat.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('search.index') }}" class="btn btn-light border dash-btn">
                <i class="bi bi-search me-1"></i> Cari File
            </a>

            <a href="{{ route('buckets.index') }}" class="btn btn-primary dash-btn">
                <i class="bi bi-hdd-stack me-1"></i> Kelola Buckets
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Total Bucket</span>
                    <div class="dash-stat-icon" style="background:#eff6ff;color:#2563eb">
                        <i class="bi bi-hdd-stack"></i>
                    </div>
                </div>
                <div class="dash-stat-value">{{ $totalBuckets }}</div>
                <div class="dash-stat-note">Bucket penyimpanan aktif</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Total Folder</span>
                    <div class="dash-stat-icon" style="background:#fffbeb;color:#d97706">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                </div>
                <div class="dash-stat-value">{{ $totalFolders }}</div>
                <div class="dash-stat-note">Folder dan subfolder</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Total File</span>
                    <div class="dash-stat-icon" style="background:#f5f3ff;color:#7c3aed">
                        <i class="bi bi-files"></i>
                    </div>
                </div>
                <div class="dash-stat-value">{{ $totalFiles }}</div>
                <div class="dash-stat-note">Dokumen tersimpan</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-stat">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Total Penyimpanan</span>
                    <div class="dash-stat-icon" style="background:#ecfdf5;color:#059669">
                        <i class="bi bi-cloud-check"></i>
                    </div>
                </div>
                <div class="dash-stat-value">{{ $formatBytes($totalStorage) }}</div>
                <div class="dash-stat-note">Akumulasi ukuran seluruh file</div>
            </div>
        </div>

    </div>

    {{-- DAFTAR BUCKET --}}
    <div class="dash-section-head">
        <div>
            <h5 class="dash-section-title">Daftar Bucket Penyimpanan</h5>
            <p class="dash-subtitle">
                Pilih bucket untuk melihat dan mengelola file.
            </p>
        </div>

        <a href="{{ route('buckets.index') }}"
           class="btn btn-light border dash-btn">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    {{-- TOOLBAR --}}
    <div class="dash-toolbar">
        <div class="dash-search">
            <i class="bi bi-search"></i>
            <input type="text" id="dashBucketSearch"
                   placeholder="Cari nama atau kategori bucket...">
        </div>

        <button type="button" class="dash-view-btn active"
                id="dashGridBtn" title="Grid View">
            <i class="bi bi-grid-3x3-gap"></i>
        </button>

        <button type="button" class="dash-view-btn"
                id="dashListBtn" title="List View">
            <i class="bi bi-list-ul"></i>
        </button>
    </div>

    {{-- BUCKET CARDS --}}
    <div class="row g-3" id="dashBucketContainer">

        @forelse($buckets as $index => $bucket)

            @php
                $color = $colors[$index % count($colors)];
                $meta = $bucketMeta($bucket->name);
            @endphp

            <div class="col-12 col-md-6 col-xl-4 dash-bucket-item"
                 data-search="{{ strtolower($bucket->name . ' ' . $meta['tag']) }}">

                <div class="dash-bucket-card">

                    <div>
                        <div class="dash-bucket-top">
                            <div class="dash-bucket-icon"
                                 style="background:{{ $color['bg'] }};color:{{ $color['color'] }}">
                                <i class="bi {{ $meta['icon'] }}"></i>
                            </div>

                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-2">
                                {{ $meta['tag'] }}
                            </span>
                        </div>

                        <div class="dash-bucket-body">
                            <h5>{{ $bucket->name }}</h5>
                            <p class="dash-bucket-desc">
                                {{ $bucket->description ?: 'Bucket penyimpanan dokumen dan berkas.' }}
                            </p>
                        </div>
                    </div>

                    <div class="dash-bucket-footer">

                        <div class="dash-bucket-stats">
                            <span>
                                <i class="bi bi-folder2"></i>
                                {{ $bucket->folders_count }} Folder
                            </span>

                            <span>
                                <i class="bi bi-file-earmark"></i>
                                {{ $bucket->files_count }} File
                            </span>
                        </div>

                        <a href="{{ route('buckets.show', $bucket->id) }}"
                           class="btn btn-primary dash-open-btn">
                            Buka Bucket
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="dash-empty">
                    <div class="dash-empty-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>

                    <h5 class="fw-bold">Belum Ada Bucket</h5>

                    <p class="text-secondary mb-3">
                        Belum ada bucket penyimpanan yang tersedia.
                    </p>

                    <a href="{{ route('buckets.index') }}" class="btn btn-primary dash-btn">
                        <i class="bi bi-plus-lg me-1"></i>
                        Kelola Bucket
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    {{-- SEARCH EMPTY --}}
    <div class="dash-empty mt-3 d-none" id="dashSearchEmpty">
        <div class="dash-empty-icon">
            <i class="bi bi-search"></i>
        </div>

        <h5 class="fw-bold">Bucket Tidak Ditemukan</h5>
        <p class="text-secondary mb-0">
            Coba gunakan kata kunci yang berbeda.
        </p>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('dashBucketSearch');
    const container = document.getElementById('dashBucketContainer');
    const items = document.querySelectorAll('.dash-bucket-item');
    const searchEmpty = document.getElementById('dashSearchEmpty');

    const gridBtn = document.getElementById('dashGridBtn');
    const listBtn = document.getElementById('dashListBtn');

    if (!container || !gridBtn || !listBtn) return;

    function setView(mode) {
        const isList = mode === 'list';

        container.classList.toggle('dash-list-mode', isList);

        items.forEach(function (item) {
            item.classList.remove('col-md-6', 'col-xl-4');
            item.classList.add(isList ? 'col-12' : 'col-md-6', ...(!isList ? ['col-xl-4'] : []));
        });

        gridBtn.classList.toggle('active', !isList);
        listBtn.classList.toggle('active', isList);
    }

    gridBtn.addEventListener('click', function () {
        setView('grid');
    });

    listBtn.addEventListener('click', function () {
        setView('list');
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            items.forEach(function (item) {
                const match = (item.dataset.search || '').includes(keyword);

                item.classList.toggle('d-none', !match);

                if (match) visibleCount++;
            });

            if (searchEmpty) {
                searchEmpty.classList.toggle(
                    'd-none',
                    visibleCount > 0 || keyword === '' || items.length === 0
                );
            }
        });
    }
});
</script>
@endpush
