<x-layouts.app title="Dashboard" activeMenu="dashboard">
    <div class="container-xl">
        <!-- Page header -->
        <div class="page-header d-print-none mb-3">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">Ringkasan Sistem</div>
                    <h2 class="page-title">Dashboard e-Surat BUMP</h2>
                </div>
            </div>
        </div>

        <!-- Filter Periode -->
        <div class="card shadow-sm mb-4">
            <div class="card-body py-2 px-3">
                <form action="{{ route('dashboard') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-auto">
                        <span class="text-secondary small fw-bold text-uppercase">Filter Periode:</span>
                    </div>
                    <div class="col-auto">
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate ?? '' }}" aria-label="Dari Tanggal">
                    </div>
                    <div class="col-auto">
                        <span class="text-secondary small">s/d</span>
                    </div>
                    <div class="col-auto">
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate ?? '' }}" aria-label="Sampai Tanggal">
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                        @if(!empty($startDate) || !empty($endDate))
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Pengajuan</div>
                        </div>
                        <div class="h1 mb-1 mt-2">{{ $stats['total'] ?? 0 }}</div>
                        <div class="text-secondary small">Seluruh berkas pengajuan</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader text-warning">Dalam Proses</div>
                        </div>
                        <div class="h1 mb-1 mt-2 text-warning">{{ $stats['proses'] ?? 0 }}</div>
                        <div class="text-secondary small">Sedang diverifikasi SIPASTI</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader text-danger">Perlu Revisi</div>
                        </div>
                        <div class="h1 mb-1 mt-2 text-danger">{{ $stats['revisi'] ?? 0 }}</div>
                        <div class="text-secondary small">Dikembalikan untuk perbaikan</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader text-success">Selesai / Arsip</div>
                        </div>
                        <div class="h1 mb-1 mt-2 text-success">{{ $stats['selesai'] ?? 0 }}</div>
                        <div class="text-secondary small">Sudah ACC &amp; selesai</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Posisi Surat Cards -->
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="subheader text-primary">Posisi Sekretariat</div>
                        <div class="h1 mb-1 mt-2 text-primary">{{ $stats['sekretariat'] ?? 0 }}</div>
                        <div class="text-secondary small">Berkas di Sekretariat</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="subheader text-azure">Posisi BPK2M</div>
                        <div class="h1 mb-1 mt-2 text-azure">{{ $stats['bpk2m'] ?? 0 }}</div>
                        <div class="text-secondary small">Berkas di BPK2M</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="subheader text-purple">Posisi Bendahara</div>
                        <div class="h1 mb-1 mt-2 text-purple">{{ $stats['bendahara'] ?? 0 }}</div>
                        <div class="text-secondary small">Berkas di Bendahara</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
