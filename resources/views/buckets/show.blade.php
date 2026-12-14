@extends('layouts.app')

@section('title', $currentFolder ? $currentFolder->name . ' — ' . $bucket->name : $bucket->name)
@section('page_context', 'File Manager • ' . $bucket->name)

@push('styles')
<style>
    .drive-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .85rem;
    }

    .drive-search {
        position: relative;
        flex: 1 1 260px;
        max-width: 440px;
    }

    .drive-search .bi-search {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .drive-search input {
        padding-left: 40px;
        border-radius: 10px;
        min-height: 42px;
    }

    .drive-section {
        overflow: hidden;
    }

    .drive-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .drive-folder-grid,
    .drive-file-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 12px;
    }

    .drive-folder-item,
    .drive-file-item {
        min-width: 0;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .drive-folder-item:hover,
    .drive-file-item:hover {
        border-color: #cbd5e1;
        box-shadow: 0 5px 16px rgba(15, 23, 42, .06);
    }

    .drive-folder-link {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        min-width: 0 !important;
        width: 100% !important;
        padding: 15px 16px !important;
        color: #1e293b;
        text-decoration: none;
    }

    .drive-folder-link .bi-chevron-right {
        flex-shrink: 0 !important;
        margin-left: auto !important;
    }

    .drive-folder-icon {
        display: flex;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #fffbeb;
        color: #d97706;
        font-size: 1.35rem;
    }

    .drive-folder-name,
    .drive-file-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .drive-folder-delete {
        padding: 0 12px 12px;
        text-align: right;
    }

    /* Mode List Folder */
    .drive-folder-grid.list-mode {
        grid-template-columns: 1fr !important;
        gap: 0;
        border-top: 1px solid #e2e8f0;
    }

    .drive-folder-grid.list-mode .drive-folder-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 10px;
        border: 0;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 0;
        box-shadow: none;
    }

    .drive-folder-grid.list-mode .drive-folder-link {
        flex: 1 1 auto !important;
        width: auto !important;
        padding: 6px 8px !important;
    }

    .drive-folder-grid.list-mode .drive-folder-delete {
        padding: 0 4px 0 0;
        flex-shrink: 0;
    }

    .drive-file-grid.list-mode {
        grid-template-columns: 1fr;
        gap: 0;
        border-top: 1px solid #e2e8f0;
    }

    .drive-file-grid.list-mode .drive-file-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 12px 14px;
        border: 0;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 0;
        box-shadow: none;
    }

    .drive-file-grid.list-mode .drive-file-main {
        flex: 1;
        min-width: 0;
    }

    .drive-file-main {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 15px;
    }

    .drive-file-icon {
        display: flex;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 11px;
        font-size: 1.3rem;
    }

    .drive-file-info {
        min-width: 0;
        flex: 1;
    }

    .drive-file-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 0 15px 15px;
    }

    .list-mode .drive-file-actions {
        padding: 0;
        flex-shrink: 0;
    }

    .drive-empty {
        padding: 34px 15px;
        text-align: center;
        color: #64748b;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
    }

    .dropzone-box {
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        padding: 1.5rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: all .2s ease;
    }

    .dropzone-box:hover,
    .dropzone-box.drag-over {
        border-color: var(--accent-primary);
        background: #eef2ff;
    }

    .drive-view-btn.active {
        color: #fff;
        background: var(--accent-primary);
        border-color: var(--accent-primary);
    }

    .drive-modal-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
    }

    @media (max-width: 575.98px) {
        .drive-file-grid {
            grid-template-columns: 1fr;
        }

        .drive-file-grid.list-mode .drive-file-item {
            align-items: flex-start;
        }

        .drive-file-grid.list-mode .drive-file-actions {
            flex-direction: column;
        }

        .drive-file-actions .btn {
            padding-left: .6rem;
            padding-right: .6rem;
        }


    /* =====================================
    NOVEXACLOUD - DETAIL BUCKET REDESIGN
    ===================================== */

    /* Main bucket header */
    .saas-card {
        border: 1px solid #e8edf4;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .saas-card h3 {
        color: #0f172a;
        letter-spacing: -.5px;
    }

    .icon-badge {
        border-radius: 13px;
    }

    /* Breadcrumb */
    .breadcrumb {
        font-size: 12px;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        color: #cbd5e1;
    }

    /* Toolbar */
    .drive-toolbar {
        gap: 15px;
    }

    .drive-toolbar .btn {
        min-height: 40px;
        border-radius: 9px;
        font-weight: 600;
    }

    .drive-search input {
        min-height: 43px;
        border-radius: 10px;
        background: #f8fafc;
        border-color: #e8edf4;
        font-size: 13px;
    }

    .drive-search input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    /* Section */
    .drive-section {
        border-radius: 16px;
        padding: 23px !important;
    }

    .drive-section-heading h6 {
        font-size: 15px;
        color: #0f172a;
    }

    /* Folder cards */
    .drive-folder-grid {
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 14px;
    }

    .drive-folder-item {
        border: 1px solid #e8edf4;
        border-radius: 13px;
        transition: .2s ease;
    }

    .drive-folder-item:hover {
        border-color: #bfdbfe;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .07);
        transform: translateY(-2px);
    }

    .drive-folder-link {
        padding: 17px !important;
    }

    .drive-folder-icon {
        background: #eff6ff;
        color: #2563eb;
        border-radius: 12px;
    }

    .drive-folder-name {
        color: #1e293b;
        font-size: 13px;
    }

    .drive-folder-delete {
        padding: 0 15px 13px;
    }

    .drive-folder-delete .btn {
        border-radius: 8px;
    }

    /* File cards */
    .drive-file-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 14px;
    }

    .drive-file-item {
        border: 1px solid #e8edf4;
        border-radius: 13px;
        transition: .2s ease;
    }

    .drive-file-item:hover {
        border-color: #bfdbfe;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .05);
    }

    .drive-file-main {
        padding: 17px;
    }

    .drive-file-icon {
        border-radius: 12px;
    }

    .drive-file-name {
        font-size: 13px;
        color: #1e293b;
    }

    .drive-file-actions {
        padding: 0 17px 15px;
        gap: 7px;
    }

    .drive-file-actions .btn {
        border-radius: 8px;
        font-size: 12px;
    }

    /* View buttons */
    .drive-view-btn {
        border-radius: 8px !important;
        min-width: 36px;
    }

    .drive-view-btn.active {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    /* Empty state */
    .drive-empty {
        border: 1px dashed #cbd5e1;
        border-radius: 13px;
        background: #f8fafc;
        padding: 42px 20px;
    }

    .drive-empty i {
        color: #93c5fd;
    }

    /* Upload area */
    .dropzone-box {
        border: 2px dashed #bfdbfe;
        border-radius: 15px;
        background: #f8fbff;
        padding: 35px 20px;
    }

    .dropzone-box:hover,
    .dropzone-box.drag-over {
        background: #eff6ff;
        border-color: #2563eb;
    }

    .dropzone-box i {
        color: #2563eb !important;
    }

    /* Modals */
    .drive-modal-card {
        border-radius: 17px;
    }

    .drive-modal-card .modal-header {
        padding: 22px 24px 0;
    }

    .drive-modal-card .form-control,
    .drive-modal-card .form-select {
        border-radius: 9px;
        min-height: 43px;
        border-color: #e2e8f0;
    }

    .drive-modal-card .form-control:focus,
    .drive-modal-card .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .drive-section {
            padding: 17px !important;
        }

        .drive-folder-grid,
        .drive-file-grid {
            grid-template-columns: 1fr;
        }

        .drive-toolbar {
            align-items: stretch;
        }

        .drive-search {
            max-width: 100%;
            flex-basis: 100%;
        }
    }

    @media (max-width: 576px) {
        .drive-file-actions {
            flex-wrap: wrap;
        }

        .drive-file-actions .btn {
            font-size: 11px;
        }
    }

    }
</style>
@endpush

@section('content')

@php
    $fileMeta = function ($filename) {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return match ($ext) {
            'pdf' => ['icon' => 'bi-file-earmark-pdf-fill', 'color' => '#dc2626', 'bg' => '#fef2f2', 'label' => 'PDF'],
            'docx' => ['icon' => 'bi-file-earmark-word-fill', 'color' => '#2563eb', 'bg' => '#eff6ff', 'label' => 'DOCX'],
            'xlsx' => ['icon' => 'bi-file-earmark-excel-fill', 'color' => '#059669', 'bg' => '#ecfdf5', 'label' => 'XLSX'],
            'jpg', 'jpeg' => ['icon' => 'bi-file-earmark-image-fill', 'color' => '#7c3aed', 'bg' => '#f5f3ff', 'label' => strtoupper($ext)],
            default => ['icon' => 'bi-file-earmark-text-fill', 'color' => '#475569', 'bg' => '#f1f5f9', 'label' => strtoupper($ext ?: 'FILE')],
        };
    };

    $formatFileSize = function ($bytes) {
        $bytes = (float) ($bytes ?? 0);

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        return number_format($bytes / 1024, 2) . ' KB';
    };
@endphp

{{-- Navigasi dan breadcrumb --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <a href="{{ route('buckets.index') }}" class="btn btn-light border btn-sm px-3 py-2 fw-medium">
        <i class="bi bi-arrow-left me-1"></i> My Buckets
    </a>

    <a href="{{ route('search.index') }}" class="btn btn-outline-primary btn-sm px-3 py-2">
        <i class="bi bi-search me-1"></i> Pencarian Lintas Bucket
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
        <div class="fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan:
        </div>
        <ul class="small mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

{{-- Header bucket --}}
<div class="saas-card p-4 mb-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item">
                <a href="{{ route('buckets.show', $bucket->id) }}"
                   class="text-decoration-none fw-semibold"
                   style="color: var(--accent-primary);">
                    <i class="bi bi-hdd-stack me-1"></i>{{ $bucket->name }}
                </a>
            </li>

            @foreach($breadcrumbs as $crumb)
                @if(!$loop->last)
                    <li class="breadcrumb-item">
                        <a href="{{ route('folders.show', [$bucket->id, $crumb->id]) }}"
                           class="text-decoration-none text-secondary">
                            {{ $crumb->name }}
                        </a>
                    </li>
                @else
                    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
                        {{ $crumb->name }}
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="icon-badge"
                 style="width: 48px; height: 48px; background: {{ $currentFolder ? '#fffbeb' : '#eef2ff' }}; color: {{ $currentFolder ? '#d97706' : '#4f46e5' }}; font-size: 1.35rem;">
                <i class="bi {{ $currentFolder ? 'bi-folder2-open' : 'bi-database-fill' }}"></i>
            </div>

            <div class="min-w-0">
                <h3 class="fw-bold mb-1 text-break">
                    {{ $currentFolder ? $currentFolder->name : $bucket->name }}
                </h3>

                <p class="text-secondary small mb-0">
                    {{ $currentFolder ? 'Folder di dalam ' . $bucket->name : ($bucket->description ?: 'Kelola seluruh folder dan file dalam bucket ini.') }}
                </p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                <i class="bi bi-folder-fill text-warning me-1"></i>{{ $folders->count() }} Folder
            </span>

            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                <i class="bi bi-file-earmark text-primary me-1"></i>{{ $files->count() }} File
            </span>
        </div>
    </div>
</div>

{{-- Toolbar --}}
<div class="saas-card p-3 mb-4">
    <div class="drive-toolbar">
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-primary btn-sm px-3 py-2"
                    data-bs-toggle="modal" data-bs-target="#createFolderModal">
                <i class="bi bi-folder-plus me-1"></i> Folder Baru
            </button>

            <button type="button" class="btn btn-outline-primary btn-sm px-3 py-2"
                    data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                <i class="bi bi-cloud-arrow-up me-1"></i> Upload File
            </button>
        </div>

        <div class="drive-search">
            <i class="bi bi-search"></i>
            <input type="search" id="driveSearch" class="form-control"
                   placeholder="Cari folder atau file..." autocomplete="off">
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
        <span class="small text-secondary" id="searchResultInfo">
            Menampilkan {{ $folders->count() }} folder dan {{ $files->count() }} file
        </span>

        @if($currentFolder)
            <a href="{{ route('buckets.show', $bucket->id) }}" class="small text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Kembali ke root bucket
            </a>
        @endif
    </div>
</div>

{{-- Folder --}}
<div class="saas-card drive-section p-4 mb-4">
    <div class="drive-section-heading flex-wrap">
        <div>
            <h6 class="fw-bold mb-1">
                <i class="bi bi-folder-fill text-warning me-2"></i>Folder
            </h6>

            <span class="text-secondary small" id="folderCount">{{ $folders->count() }} item</span>
        </div>

        <div class="btn-group btn-group-sm" role="group" aria-label="Tampilan folder">
            <button type="button"
                    class="btn btn-outline-secondary drive-view-btn active"
                    id="folderGridViewBtn"
                    title="Tampilan card/grid">
                <i class="bi bi-grid-3x3-gap"></i>
            </button>

            <button type="button"
                    class="btn btn-outline-secondary drive-view-btn"
                    id="folderListViewBtn"
                    title="Tampilan list">
                <i class="bi bi-list-ul"></i>
            </button>
        </div>
    </div>

    @if($folders->count())
        <div class="drive-folder-grid" id="folderGrid">
            @foreach($folders as $folder)
                <div class="drive-folder-item searchable-item"
                     data-search="{{ strtolower($folder->name) }}"
                     data-item-type="folder">

                    <a href="{{ route('folders.show', ['bucket' => $bucket->id, 'folder' => $folder->id]) }}"
                       class="drive-folder-link">

                        <span class="drive-folder-icon">
                            <i class="bi bi-folder-fill"></i>
                        </span>

                        <span class="flex-grow-1 min-w-0">
                            <span class="drive-folder-name d-block fw-semibold">
                                {{ $folder->name }}
                            </span>
                            <span class="small text-secondary">Folder</span>
                        </span>

                        <i class="bi bi-chevron-right text-secondary small flex-shrink-0 ms-2"></i>
                    </a>

                    {{-- Tombol Edit dan Hapus Folder --}}
                    <div class="drive-folder-delete d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-sm btn-light text-primary border"
                                data-bs-toggle="modal"
                                data-bs-target="#renameFolderModal{{ $folder->id }}"
                                title="Rename folder"
                                aria-label="Rename folder">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <form action="{{ route('folders.destroy', $folder->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus folder ini beserta isinya?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-light text-danger border"
                                    title="Hapus folder"
                                    aria-label="Hapus folder">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Modal Rename Folder --}}
                <div class="modal fade"
                     id="renameFolderModal{{ $folder->id }}"
                     tabindex="-1"
                     aria-labelledby="renameFolderModalLabel{{ $folder->id }}"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content drive-modal-card shadow">
                            <div class="modal-header border-0 pb-0">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-badge"
                                         style="background: #fffbeb; color: #d97706;">
                                        <i class="bi bi-pencil-square"></i>
                                    </div>

                                    <div>
                                        <h5 class="modal-title fw-bold"
                                            id="renameFolderModalLabel{{ $folder->id }}">
                                            Rename Folder
                                        </h5>

                                        <p class="text-secondary small mb-0">
                                            Ubah nama folder penyimpanan.
                                        </p>
                                    </div>
                                </div>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                            </div>

                            <div class="modal-body p-4">
                                <form action="{{ route('folders.update', $folder->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="folderName{{ $folder->id }}"
                                               class="form-label small fw-semibold">
                                            Nama Folder
                                        </label>

                                        <input type="text"
                                               id="folderName{{ $folder->id }}"
                                               name="name"
                                               class="form-control"
                                               value="{{ $folder->name }}"
                                               maxlength="255"
                                               required>
                                    </div>

                                    <button type="submit"
                                            class="btn btn-primary w-100 py-2">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Simpan Perubahan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="drive-empty">
            <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>
            <div class="fw-semibold text-dark">Belum ada folder</div>
            <div class="small">Buat folder baru untuk mulai menyusun dokumen.</div>
        </div>
    @endif

    <div class="drive-empty d-none mt-3" id="folderNoResult">
        <i class="bi bi-search fs-4 d-block mb-2"></i>
        Tidak ada folder yang cocok dengan pencarian.
    </div>
</div>

{{-- File --}}
<div class="saas-card drive-section p-4">
    <div class="drive-section-heading flex-wrap">
        <div>
            <h6 class="fw-bold mb-1">
                <i class="bi bi-files text-primary me-2"></i>File
            </h6>

            <span class="text-secondary small" id="fileCount">{{ $files->count() }} file</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <label for="fileSort" class="small text-secondary mb-0">Urutkan:</label>

            <select id="fileSort" class="form-select form-select-sm" style="width: auto;">
                <option value="name-asc">Nama (A–Z)</option>
                <option value="name-desc">Nama (Z–A)</option>
                <option value="size-desc">Ukuran terbesar</option>
                <option value="size-asc">Ukuran terkecil</option>
            </select>

            <div class="btn-group btn-group-sm" role="group" aria-label="Tampilan file">
                <button type="button"
                        class="btn btn-outline-secondary drive-view-btn active"
                        id="gridViewBtn"
                        title="Tampilan grid">
                    <i class="bi bi-grid-3x3-gap"></i>
                </button>

                <button type="button"
                        class="btn btn-outline-secondary drive-view-btn"
                        id="listViewBtn"
                        title="Tampilan list">
                    <i class="bi bi-list-ul"></i>
                </button>
            </div>
        </div>
    </div>

    @if($files->count())
        <div class="drive-file-grid" id="fileGrid">
            @foreach($files as $file)
                @php $meta = $fileMeta($file->original_name); @endphp

                <div class="drive-file-item searchable-item"
                     data-search="{{ strtolower($file->original_name) }}"
                     data-item-type="file"
                     data-name="{{ strtolower($file->original_name) }}"
                     data-size="{{ (int) $file->size }}">

                    <div class="drive-file-main">
                        <div class="drive-file-icon"
                             style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }};">
                            <i class="bi {{ $meta['icon'] }}"></i>
                        </div>

                        <div class="drive-file-info">
                            <div class="drive-file-name fw-semibold text-dark"
                                 title="{{ $file->original_name }}">
                                {{ $file->original_name }}
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                <span class="badge bg-light text-dark border">
                                    {{ $meta['label'] }}
                                </span>

                                <span class="small text-secondary">
                                    {{ $formatFileSize($file->size) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="drive-file-actions">
                        <a href="{{ route('files.download', $file->id) }}"
                           class="btn btn-outline-primary btn-sm"
                           title="Download file">
                            <i class="bi bi-download me-1"></i><span>Download</span>
                        </a>

                        <button type="button"
                                class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#renameFileModal{{ $file->id }}"
                                title="Rename file"
                                aria-label="Rename file">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <form action="{{ route('files.destroy', $file->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus file ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm"
                                    title="Hapus file"
                                    aria-label="Hapus file">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Modal Rename File --}}
                <div class="modal fade"
                     id="renameFileModal{{ $file->id }}"
                     tabindex="-1"
                     aria-labelledby="renameFileModalLabel{{ $file->id }}"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content drive-modal-card shadow">
                            <div class="modal-header border-0 pb-0">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-badge"
                                         style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }};">
                                        <i class="bi bi-pencil-square"></i>
                                    </div>

                                    <div>
                                        <h5 class="modal-title fw-bold"
                                            id="renameFileModalLabel{{ $file->id }}">
                                            Rename File
                                        </h5>

                                        <p class="text-secondary small mb-0">
                                            Ekstensi <strong>.{{ strtolower(pathinfo($file->original_name, PATHINFO_EXTENSION)) }}</strong> akan dipertahankan otomatis.
                                        </p>
                                    </div>
                                </div>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                            </div>

                            <div class="modal-body p-4">
                                <form action="{{ route('files.rename', $file->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="fileName{{ $file->id }}"
                                               class="form-label small fw-semibold">
                                            Nama File
                                        </label>

                                        <input type="text"
                                               id="fileName{{ $file->id }}"
                                               name="name"
                                               class="form-control"
                                               value="{{ pathinfo($file->original_name, PATHINFO_FILENAME) }}"
                                               maxlength="200"
                                               required>
                                    </div>

                                    <button type="submit"
                                            class="btn btn-primary w-100 py-2">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Simpan Nama File
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="drive-empty">
            <i class="bi bi-file-earmark-x fs-2 d-block mb-2"></i>
            <div class="fw-semibold text-dark">Belum ada file</div>
            <div class="small">Upload dokumen untuk menyimpannya di bucket ini.</div>
        </div>
    @endif

    <div class="drive-empty d-none mt-3" id="fileNoResult">
        <i class="bi bi-search fs-4 d-block mb-2"></i>
        Tidak ada file yang cocok dengan pencarian.
    </div>
</div>

{{-- Modal Buat Folder --}}
<div class="modal fade"
     id="createFolderModal"
     tabindex="-1"
     aria-labelledby="createFolderModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content drive-modal-card shadow">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-badge" style="background: #fffbeb; color: #d97706;">
                        <i class="bi bi-folder-plus"></i>
                    </div>

                    <div>
                        <h5 class="modal-title fw-bold" id="createFolderModalLabel">
                            Buat Folder Baru
                        </h5>

                        <p class="text-secondary small mb-0">
                            Buat direktori untuk merapikan dokumen.
                        </p>
                    </div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4">
                <form action="{{ route('folders.store', $bucket->id) }}"
                      method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="folderNameInput"
                               class="form-label small fw-semibold">
                            Nama Folder
                        </label>

                        <input type="text"
                               id="folderNameInput"
                               name="name"
                               class="form-control"
                               placeholder="Contoh: Semester_Ganjil_2026"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="parentFolderSelect"
                               class="form-label small fw-semibold">
                            Folder Induk
                        </label>

                        <select id="parentFolderSelect"
                                name="parent_id"
                                class="form-select">
                            <option value="">Folder Utama (Root)</option>

                            @foreach($bucket->folders as $folder)
                                <option value="{{ $folder->id }}"
                                    @selected(old('parent_id', $currentFolder?->id) == $folder->id)>
                                    {{ $folder->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-folder-plus me-1"></i>Buat Folder
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Upload File --}}
<div class="modal fade"
     id="uploadFileModal"
     tabindex="-1"
     aria-labelledby="uploadFileModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content drive-modal-card shadow">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-badge" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>

                    <div>
                        <h5 class="modal-title fw-bold" id="uploadFileModalLabel">
                            Upload File
                        </h5>

                        <p class="text-secondary small mb-0">
                            Unggah satu atau beberapa dokumen sekaligus.
                        </p>
                    </div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4">
                <form action="{{ route('files.store', $bucket->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      id="uploadFileForm">
                    @csrf

                    <div class="mb-3">
                        <label for="uploadFolderSelect"
                               class="form-label small fw-semibold">
                            Tujuan Folder
                        </label>

                        <select id="uploadFolderSelect"
                                name="folder_id"
                                class="form-select">
                            <option value="">Folder Utama (Root)</option>

                            @foreach($bucket->folders as $folder)
                                <option value="{{ $folder->id }}"
                                    @selected(old('folder_id', $currentFolder?->id) == $folder->id)>
                                    {{ $folder->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dropzone-box" id="dropzoneArea">
                        <input type="file"
                               id="fileInput"
                               name="files[]"
                               class="d-none"
                               accept=".pdf,.docx,.xlsx,.jpg,.jpeg"
                               multiple
                               required>

                        <i class="bi bi-cloud-upload fs-1 d-block mb-2"
                           style="color: var(--accent-primary);"></i>

                        <div class="fw-semibold text-dark">
                            Seret file ke sini atau
                            <span class="text-decoration-underline"
                                  style="color: var(--accent-primary);">
                                pilih dari perangkat
                            </span>
                        </div>

                        <div class="text-secondary small mt-1">
                            PDF, DOCX, XLSX, JPG, JPEG · Maksimal 10 MB per file
                        </div>
                    </div>

                    <div id="selectedFilesList" class="mt-3 small"></div>

                    <button type="submit"
                            class="btn btn-primary w-100 py-2 mt-3">
                        <i class="bi bi-upload me-1"></i>Unggah File
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const searchInput = document.getElementById('driveSearch');
    const folderGrid = document.getElementById('folderGrid');
    const fileGrid = document.getElementById('fileGrid');
    const folderNoResult = document.getElementById('folderNoResult');
    const fileNoResult = document.getElementById('fileNoResult');
    const folderCount = document.getElementById('folderCount');
    const fileCount = document.getElementById('fileCount');
    const searchResultInfo = document.getElementById('searchResultInfo');

    function filterItems() {
        const keyword = (searchInput?.value || '').trim().toLocaleLowerCase();

        const folderItems = folderGrid
            ? Array.from(folderGrid.querySelectorAll('.searchable-item'))
            : [];

        const fileItems = fileGrid
            ? Array.from(fileGrid.querySelectorAll('.searchable-item'))
            : [];

        let visibleFolders = 0;
        let visibleFiles = 0;

        folderItems.forEach(item => {
            const visible = (item.dataset.search || '').includes(keyword);
            item.classList.toggle('d-none', !visible);

            if (visible) visibleFolders++;
        });

        fileItems.forEach(item => {
            const visible = (item.dataset.search || '').includes(keyword);
            item.classList.toggle('d-none', !visible);

            if (visible) visibleFiles++;
        });

        if (folderCount) folderCount.textContent = `${visibleFolders} item`;
        if (fileCount) fileCount.textContent = `${visibleFiles} file`;

        if (folderNoResult) {
            folderNoResult.classList.toggle(
                'd-none',
                visibleFolders !== 0 || folderItems.length === 0
            );
        }

        if (fileNoResult) {
            fileNoResult.classList.toggle(
                'd-none',
                visibleFiles !== 0 || fileItems.length === 0
            );
        }

        if (searchResultInfo) {
            searchResultInfo.textContent =
                `Menampilkan ${visibleFolders} folder dan ${visibleFiles} file`;
        }
    }

    searchInput?.addEventListener('input', filterItems);

    // Grid / List view untuk Folder
    const folderGridViewBtn = document.getElementById('folderGridViewBtn');
    const folderListViewBtn = document.getElementById('folderListViewBtn');

    function setFolderViewMode(mode) {
        if (!folderGrid) return;

        const isList = mode === 'list';
        folderGrid.classList.toggle('list-mode', isList);
        folderGridViewBtn?.classList.toggle('active', !isList);
        folderListViewBtn?.classList.toggle('active', isList);
    }

    folderGridViewBtn?.addEventListener('click', () => setFolderViewMode('grid'));
    folderListViewBtn?.addEventListener('click', () => setFolderViewMode('list'));

    // Grid / List view untuk File
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');

    function setViewMode(mode) {
        if (!fileGrid) return;

        const isList = mode === 'list';
        fileGrid.classList.toggle('list-mode', isList);
        gridViewBtn?.classList.toggle('active', !isList);
        listViewBtn?.classList.toggle('active', isList);
    }

    gridViewBtn?.addEventListener('click', () => setViewMode('grid'));
    listViewBtn?.addEventListener('click', () => setViewMode('list'));

    // Sorting file
    const fileSort = document.getElementById('fileSort');

    function sortFiles() {
        if (!fileGrid || !fileSort) return;

        const sortBy = fileSort.value;
        const items = Array.from(fileGrid.querySelectorAll('.drive-file-item'));

        items.sort((a, b) => {
            const nameA = a.dataset.name || '';
            const nameB = b.dataset.name || '';
            const sizeA = Number(a.dataset.size || 0);
            const sizeB = Number(b.dataset.size || 0);

            if (sortBy === 'name-asc') return nameA.localeCompare(nameB);
            if (sortBy === 'name-desc') return nameB.localeCompare(nameA);
            if (sortBy === 'size-desc') return sizeB - sizeA;
            if (sortBy === 'size-asc') return sizeA - sizeB;
            return 0;
        });

        items.forEach(item => fileGrid.appendChild(item));
    }

    fileSort?.addEventListener('change', sortFiles);

    // Dropzone upload file
    const dropzoneArea = document.getElementById('dropzoneArea');
    const fileInput = document.getElementById('fileInput');
    const selectedFilesList = document.getElementById('selectedFilesList');

    function renderSelectedFiles(files) {
        if (!selectedFilesList) return;

        if (!files || !files.length) {
            selectedFilesList.innerHTML = '';
            return;
        }

        const listItems = Array.from(files)
            .map(f => `<li class="text-dark">${f.name}</li>`)
            .join('');

        selectedFilesList.innerHTML = `<div class="fw-semibold mb-1">File dipilih:</div><ul class="mb-0 ps-3">${listItems}</ul>`;
    }

    dropzoneArea?.addEventListener('click', () => fileInput?.click());

    dropzoneArea?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzoneArea.classList.add('drag-over');
    });

    dropzoneArea?.addEventListener('dragleave', () => {
        dropzoneArea.classList.remove('drag-over');
    });

    dropzoneArea?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzoneArea.classList.remove('drag-over');

        if (e.dataTransfer?.files?.length && fileInput) {
            fileInput.files = e.dataTransfer.files;
            renderSelectedFiles(fileInput.files);
        }
    });

    fileInput?.addEventListener('change', () => renderSelectedFiles(fileInput.files));
})();
</script>
@endpush