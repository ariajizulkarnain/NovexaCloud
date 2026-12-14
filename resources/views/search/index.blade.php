
@extends('layouts.app')

@section('title', 'Pencarian File')
@section('page_context', 'Search • File Manager')

@push('styles')
<style>
    .search-page {
        color: #0f172a;
    }

    .search-heading {
        font-size: 1.65rem;
        font-weight: 750;
        letter-spacing: -0.6px;
    }

    .search-subtitle {
        color: #64748b;
        font-size: .92rem;
    }

    .search-panel {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
    }

    .search-input {
        min-height: 52px;
        border: 1px solid #dce4ef;
        border-radius: 11px 0 0 11px !important;
        padding: 12px 16px;
        box-shadow: none !important;
    }

    .search-input:focus {
        border-color: #2563eb;
    }

    .search-submit {
        border: none;
        background: #2563eb;
        color: white;
        border-radius: 0 11px 11px 0 !important;
        padding: 0 22px;
        font-weight: 600;
    }

    .search-submit:hover {
        background: #1d4ed8;
        color: white;
    }

    .search-result-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .search-result-title {
        font-size: 1.08rem;
        font-weight: 700;
        margin: 0;
    }

    .search-result-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .search-result-item:last-child {
        border-bottom: none;
    }

    .search-file-info {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .search-file-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 13px;
        font-size: 1.35rem;
    }

    .search-file-name {
        font-weight: 650;
        color: #172033;
        overflow-wrap: anywhere;
    }

    .search-file-meta {
        color: #64748b;
        font-size: .82rem;
        margin-top: 5px;
        line-height: 1.7;
    }

    .search-download {
        flex-shrink: 0;
        border: 1px solid #dbeafe;
        color: #2563eb;
        background: #fff;
        border-radius: 9px;
        padding: 8px 13px;
        font-size: .84rem;
        font-weight: 600;
        text-decoration: none;
    }

    .search-download:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .search-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .search-empty-icon {
        width: 72px;
        height: 72px;
        margin: 0 auto 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 22px;
        font-size: 2rem;
    }

    .search-empty h6 {
        font-weight: 700;
        margin-bottom: 7px;
    }

    .search-empty p {
        color: #64748b;
        font-size: .9rem;
        margin: 0;
    }

    @media (max-width: 576px) {
        .search-panel {
            padding: 17px;
        }

        .search-result-item {
            align-items: flex-start;
        }

        .search-download {
            padding: 8px 10px;
        }

        .search-download span {
            display: none;
        }
    }
</style>
@endpush

@section('content')

<div class="search-page">

    <div class="mb-4">
        <h3 class="search-heading mb-1">
            <i class="bi bi-search text-primary me-2"></i>
            Pencarian File
        </h3>
        <p class="search-subtitle mb-0">
            Temukan file yang tersimpan di seluruh bucket NovexaCloud.
        </p>
    </div>

    {{-- FORM PENCARIAN --}}
    <div class="search-panel mb-4">
        <form action="{{ route('search.index') }}" method="GET">
            <label class="form-label fw-semibold mb-2">
                Nama file yang ingin dicari
            </label>

            <div class="input-group">
                <input
                    type="text"
                    name="q"
                    class="form-control search-input"
                    placeholder="Contoh: laporan, dokumen, foto..."
                    value="{{ $keyword }}"
                    autofocus
                >

                <button type="submit" class="btn search-submit">
                    <i class="bi bi-search me-1"></i>
                    Cari File
                </button>
            </div>

            <small class="text-secondary d-block mt-2">
                Gunakan nama file untuk menemukan dokumen dengan lebih cepat.
            </small>
        </form>
    </div>

    {{-- HASIL PENCARIAN --}}
    <div class="search-panel">

        <div class="search-result-header">
            <div>
                <h5 class="search-result-title">Hasil Pencarian</h5>

                @if($keyword)
                    <small class="text-secondary">
                        Kata kunci: "{{ $keyword }}"
                    </small>
                @else
                    <small class="text-secondary">
                        File yang ditemukan akan ditampilkan di sini.
                    </small>
                @endif
            </div>

            @if($keyword)
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                    {{ $files->total() }} hasil
                </span>
            @endif
        </div>

        @forelse($files as $file)

            <div class="search-result-item">

                <div class="search-file-info">
                    <div class="search-file-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div>
                        <div class="search-file-name">
                            {{ $file->original_name }}
                        </div>

                        <div class="search-file-meta">
                            <span>
                                <i class="bi bi-cloud me-1"></i>
                                {{ $file->bucket->name }}
                            </span>

                            <span class="mx-1">•</span>

                            <span>
                                <i class="bi bi-folder me-1"></i>
                                @if($file->folder)
                                    {{ $file->folder->name }}
                                @else
                                    Folder Utama
                                @endif
                            </span>

                            <span class="mx-1">•</span>

                            <span>
                                {{ number_format($file->size / 1024, 2) }} KB
                            </span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('files.download', $file->id) }}"
                   class="search-download">
                    <i class="bi bi-download me-1"></i>
                    <span>Download</span>
                </a>

            </div>

        @empty

            <div class="search-empty">
                <div class="search-empty-icon">
                    <i class="bi bi-search"></i>
                </div>

                @if($keyword)
                    <h6>File tidak ditemukan</h6>
                    <p>
                        File "{{ $keyword }}" belum ditemukan.
                        Coba gunakan kata kunci lain.
                    </p>
                @else
                    <h6>Mulai pencarian file</h6>
                    <p>
                        Masukkan nama file pada kolom pencarian di atas.
                    </p>
                @endif
            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if($files->hasPages())
            <div class="mt-3 pt-3 border-top">
                {{ $files->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
