
@extends('layouts.app')

@section('content')

<style>
    .bucket-page {
        padding: 10px 5px 30px;
        color: #1e293b;
    }

    .bucket-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .bucket-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .bucket-subtitle {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .bucket-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 25px;
    }

    .bucket-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .bucket-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .bucket-search input {
        width: 100%;
        padding: 11px 15px 11px 42px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        outline: none;
        background: #fff;
    }

    .bucket-search input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    }

    .bucket-card {
        height: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        padding: 18px;
        transition: .2s ease;
        position: relative;
    }

    .bucket-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 8px 24px rgba(15,23,42,.07);
    }

    .bucket-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .bucket-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 25px;
    }

    .bucket-card h5 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 7px;
        color: #1e293b;
        word-break: break-word;
    }

    .bucket-description {
        color: #64748b;
        font-size: 13px;
        min-height: 20px;
        margin-bottom: 18px;
    }

    .bucket-stats {
        display: flex;
        gap: 18px;
        border-top: 1px solid #f1f5f9;
        padding-top: 14px;
        color: #64748b;
        font-size: 12px;
    }

    .bucket-stats i {
        margin-right: 5px;
    }

    .bucket-open {
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .bucket-open:hover {
        color: inherit;
    }

    .bucket-empty {
        text-align: center;
        padding: 65px 20px;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 15px;
    }

    .bucket-empty-icon {
        font-size: 55px;
        color: #94a3b8;
        margin-bottom: 15px;
    }

    .bucket-list-mode .bucket-item {
        width: 100%;
    }

    .bucket-list-mode .bucket-card {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 14px 20px;
    }

    .bucket-list-mode .bucket-card-top {
        margin: 0;
    }

    .bucket-list-mode .bucket-card-content {
        flex: 1;
        min-width: 0;
    }

    .bucket-list-mode .bucket-description {
        margin: 0;
        min-height: 0;
    }

    .bucket-list-mode .bucket-stats {
        border: none;
        padding: 0;
        min-width: 150px;
    }

    .bucket-list-mode .bucket-card-top .bucket-menu {
        display: none;
    }

    @media (max-width: 576px) {
        .bucket-title {
            font-size: 22px;
        }

        .bucket-toolbar {
            align-items: stretch;
        }

        .bucket-search {
            flex-basis: 100%;
        }

        .bucket-list-mode .bucket-card {
            flex-wrap: wrap;
        }

        .bucket-list-mode .bucket-stats {
            width: 100%;
            padding-left: 72px;
        }


    /* =====================================
    NOVEXACLOUD - BUCKETS REDESIGN
    ===================================== */

    .bucket-page {
        padding: 12px 8px 35px;
        color: #0f172a;
    }

    .bucket-title {
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -0.8px;
        color: #0f172a;
    }

    .bucket-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .bucket-header .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .15);
    }

    .bucket-header .btn-primary:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    /* Toolbar */

    .bucket-toolbar {
        background: #ffffff;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 25px;
        gap: 10px;
    }

    .bucket-search input {
        height: 44px;
        border-radius: 9px;
        background: #f8fafc;
        border-color: #e8edf4;
        font-size: 13px;
        transition: .2s ease;
    }

    .bucket-search input:focus {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .bucket-toolbar button {
        width: 43px;
        height: 43px;
        border-radius: 9px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #64748b;
    }

    .bucket-toolbar button.btn-primary {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    /* Bucket Cards */

    .bucket-card {
        padding: 21px;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
        transition: all .25s ease;
    }

    .bucket-card:hover {
        transform: translateY(-4px);
        border-color: #bfdbfe;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .07);
    }

    .bucket-card-top {
        margin-bottom: 20px;
    }

    .bucket-icon {
        width: 54px;
        height: 54px;
        border-radius: 15px;
        font-size: 24px;
    }

    .bucket-card h5 {
        font-size: 16px;
        font-weight: 700;
        color: #172554;
        margin-bottom: 8px;
    }

    .bucket-description {
        font-size: 13px;
        color: #64748b;
        line-height: 1.6;
        min-height: 21px;
    }

    .bucket-stats {
        display: flex;
        gap: 20px;
        padding-top: 15px;
        border-top: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 12px;
    }

    .bucket-stats span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .bucket-stats i {
        color: #94a3b8;
        margin: 0;
    }

    .bucket-open {
        display: block;
        border-radius: 8px;
    }

    /* Dropdown */

    .bucket-card .dropdown .btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        color: #64748b;
        background: #f8fafc;
    }

    .bucket-card .dropdown .btn:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .bucket-card .dropdown-menu {
        border: 1px solid #e8edf4;
        border-radius: 11px;
        padding: 6px;
    }

    .bucket-card .dropdown-item {
        border-radius: 7px;
        padding: 9px 11px;
        font-size: 13px;
    }

    /* Empty State */

    .bucket-empty {
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        background: #ffffff;
        padding: 70px 20px;
    }

    .bucket-empty-icon {
        color: #93c5fd;
        font-size: 52px;
    }

    /* List View */

    .bucket-list-mode .bucket-card {
        border-radius: 13px;
        padding: 16px 20px;
    }

    .bucket-list-mode .bucket-card-top {
        margin: 0;
    }

    .bucket-list-mode .bucket-stats {
        gap: 15px;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .bucket-page {
            padding: 8px 2px 25px;
        }

        .bucket-title {
            font-size: 23px;
        }

        .bucket-card {
            padding: 17px;
        }

        .bucket-header {
            align-items: flex-start;
        }
    }

    @media (max-width: 576px) {
        .bucket-header .btn-primary {
            width: 100%;
        }

        .bucket-toolbar {
            padding: 10px;
        }

        .bucket-list-mode .bucket-card {
            gap: 12px;
        }
    }

    }
</style>

<div class="bucket-page">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif


    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- Header --}}
    <div class="bucket-header">
        <div>
            <h2 class="bucket-title">My Buckets</h2>
            <p class="bucket-subtitle">
                Kelola dan atur seluruh penyimpanan file kamu.
            </p>
        </div>

        <button type="button" class="btn btn-primary px-4 py-2"
            data-bs-toggle="modal"
            data-bs-target="#createBucketModal">
            <i class="bi bi-plus-lg me-1"></i>
            New Bucket
        </button>
    </div>

    {{-- Toolbar --}}
    <div class="bucket-toolbar">

        <div class="bucket-search">
            <i class="bi bi-search"></i>
            <input type="text" id="bucketSearch"
                placeholder="Cari nama bucket...">
        </div>

        <button type="button" class="btn btn-light border"
            id="gridViewBtn" title="Grid View">
            <i class="bi bi-grid-3x3-gap"></i>
        </button>

        <button type="button" class="btn btn-light border"
            id="listViewBtn" title="List View">
            <i class="bi bi-list-ul"></i>
        </button>

    </div>

    
{{-- Bucket List --}}
<div class="row g-3" id="bucketContainer">

    @forelse($buckets as $index => $bucket)

        @php
            $colors = [
                ['bg' => '#dbeafe', 'color' => '#2563eb'],
                ['bg' => '#dcfce7', 'color' => '#16a34a'],
                ['bg' => '#fef3c7', 'color' => '#d97706'],
                ['bg' => '#f3e8ff', 'color' => '#9333ea'],
                ['bg' => '#ffe4e6', 'color' => '#e11d48'],
                ['bg' => '#cffafe', 'color' => '#0891b2'],
            ];

            $color = $colors[$index % count($colors)];
        @endphp

        <div class="col-12 col-md-6 col-xl-4 bucket-item"
            data-name="{{ strtolower($bucket->name) }}">

            <div class="bucket-card">

                <div class="bucket-card-top">

                    <div class="bucket-icon"
                        style="background: {{ $color['bg'] }};
                               color: {{ $color['color'] }};">
                        <i class="bi bi-folder-fill"></i>
                    </div>

                    {{-- Menu Edit dan Delete --}}
                    <div class="dropdown">
                        <button type="button"
                            class="btn btn-light btn-sm border-0"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                            <li>
                                <button type="button"
                                    class="dropdown-item"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editBucket{{ $bucket->id }}">
                                    <i class="bi bi-pencil me-2"></i>
                                    Edit Bucket
                                </button>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <button type="button"
                                    class="dropdown-item text-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteBucket{{ $bucket->id }}">
                                    <i class="bi bi-trash me-2"></i>
                                    Delete Bucket
                                </button>
                            </li>

                        </ul>
                    </div>

                </div>

                {{-- Klik untuk membuka bucket --}}
                <a href="{{ route('buckets.show', $bucket) }}"
                    class="bucket-open text-decoration-none">

                    <div class="bucket-card-content">
                        <h5>{{ $bucket->name }}</h5>

                        <p class="bucket-description">
                            {{ $bucket->description ?: 'Tidak ada deskripsi bucket.' }}
                        </p>
                    </div>

                    <div class="bucket-stats">
                        <span>
                            <i class="bi bi-folder2"></i>
                            {{ $bucket->folders_count }} Folder
                        </span>

                        <span>
                            <i class="bi bi-file-earmark"></i>
                            {{ $bucket->files_count }} File
                        </span>
                    </div>

                </a>

            </div>
        </div>

        {{-- Modal Edit Bucket --}}
        <div class="modal fade" id="editBucket{{ $bucket->id }}"
            tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">

                    <form action="{{ route('buckets.update', $bucket) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Edit Bucket
                            </h5>

                            <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Bucket Name
                                </label>

                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ $bucket->name }}"
                                    maxlength="255"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea name="description"
                                    class="form-control"
                                    rows="3"
                                    maxlength="1000">{{ $bucket->description }}</textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit"
                                class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{-- Modal Delete Bucket --}}
        <div class="modal fade" id="deleteBucket{{ $bucket->id }}"
            tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-danger">
                            Delete Bucket
                        </h5>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p>
                            Apakah kamu yakin ingin menghapus bucket
                            <strong>{{ $bucket->name }}</strong>?
                        </p>

                        <p class="text-muted small mb-0">
                            Bucket hanya dapat dihapus jika belum memiliki
                            folder atau file.
                        </p>
                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <form action="{{ route('buckets.destroy', $bucket) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Delete
                            </button>

                        </form>

                    </div>

                </div>
            </div>
        </div>

    @empty

        <div class="col-12" id="emptyBucket">
            <div class="bucket-empty">
                <div class="bucket-empty-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>

                <h5 class="fw-bold">Belum Ada Bucket</h5>

                <p class="text-muted">
                    Kamu belum memiliki bucket penyimpanan.
                    Buat bucket pertamamu untuk mulai menyimpan file.
                </p>

                <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#createBucketModal">
                    <i class="bi bi-plus-lg me-1"></i>
                    Buat Bucket Pertama
                </button>
            </div>
        </div>

    @endforelse

</div>


    {{-- Pesan pencarian kosong --}}
    <div class="bucket-empty mt-3 d-none" id="searchEmpty">
        <div class="bucket-empty-icon">
            <i class="bi bi-search"></i>
        </div>

        <h5 class="fw-bold">Bucket Tidak Ditemukan</h5>

        <p class="text-muted">
            Coba gunakan kata kunci pencarian yang berbeda.
        </p>
    </div>

</div>


{{-- Modal Create Bucket --}}
<div class="modal fade" id="createBucketModal"
    tabindex="-1" aria-labelledby="createBucketLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <form action="{{ route('buckets.store') }}" method="POST">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold"
                            id="createBucketLabel">
                            Create New Bucket
                        </h5>

                        <p class="text-muted small mb-0 mt-1">
                            Buat ruang penyimpanan baru.
                        </p>
                    </div>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body pt-4">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Bucket Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Dokumen Kuliah"
                            value="{{ old('name') }}"
                            maxlength="255"
                            required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">
                            Description
                            <span class="text-muted fw-normal">
                                (Optional)
                            </span>
                        </label>

                        <textarea name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="3"
                            maxlength="1000"
                            placeholder="Jelaskan kegunaan bucket ini...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0">

                    <button type="button"
                        class="btn btn-light px-4"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                        class="btn btn-primary px-4">
                        <i class="bi bi-plus-lg me-1"></i>
                        Create Bucket
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('bucketSearch');
    const bucketContainer = document.getElementById('bucketContainer');
    const bucketItems = document.querySelectorAll('.bucket-item');
    const searchEmpty = document.getElementById('searchEmpty');

    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');

    // Pencarian bucket
    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        bucketItems.forEach(function (item) {

            const name = item.dataset.name;

            if (name.includes(keyword)) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }

        });

        searchEmpty.classList.toggle(
            'd-none',
            visibleCount > 0 || keyword === '' || bucketItems.length === 0
        );

    });

    // Grid View
    gridViewBtn.addEventListener('click', function () {

        bucketContainer.classList.remove('bucket-list-mode');

        bucketItems.forEach(function (item) {
            item.className = 'col-12 col-md-6 col-xl-4 bucket-item' +
                (item.classList.contains('d-none') ? ' d-none' : '');
        });

        gridViewBtn.classList.add('btn-primary');
        gridViewBtn.classList.remove('btn-light');

        listViewBtn.classList.remove('btn-primary');
        listViewBtn.classList.add('btn-light');

    });

    // List View
    listViewBtn.addEventListener('click', function () {

        bucketContainer.classList.add('bucket-list-mode');

        bucketItems.forEach(function (item) {
            item.className = 'col-12 bucket-item' +
                (item.classList.contains('d-none') ? ' d-none' : '');
        });

        listViewBtn.classList.add('btn-primary');
        listViewBtn.classList.remove('btn-light');

        gridViewBtn.classList.remove('btn-primary');
        gridViewBtn.classList.add('btn-light');

    });

});
</script>

{{-- Buka kembali modal jika validasi gagal --}}
@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('createBucketModal');

            if (modalElement && window.bootstrap) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
        });
    </script>
@endif

@endsection
