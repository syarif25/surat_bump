<x-layouts.app title="Dashboard" activeMenu="dashboard">
    <div class="container-xl">
        <!-- Page header -->
        <div class="page-header d-print-none mb-3">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">Ringkasan Sistem</div>
                    <h2 class="page-title">Dashboard e-Surat BUMP</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <a href="{{ route('pengajuan.index') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                        Kelola Pengajuan
                    </a>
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

        <!-- Recent Pengajuan Table -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title fw-bold mb-0">Pengajuan Terbaru</h3>
                <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-hover">
                    <thead>
                        <tr>
                            <th>NO. PENGAJUAN</th>
                            <th>PERIHAL</th>
                            <th>TUJUAN</th>
                            <th>JENIS SURAT</th>
                            <th>POSISI</th>
                            <th class="text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPengajuan ?? [] as $item)
                            @php
                                $isSelesai = $item->sipasti_status === 'selesai' || str_contains($item->posisi ?? '', 'Selesai');
                                $isRevisi = $item->sipasti_status === 'revisi' || str_contains($item->posisi ?? '', 'Revisi');
                            @endphp
                            <tr>
                                <td class="font-monospace small fw-bold">{{ $item->no_pengajuan }}</td>
                                <td class="fw-semibold">{{ $item->perihal }}</td>
                                <td>{{ $item->tujuan }}</td>
                                <td><span class="badge bg-azure-lt">{{ $item->jenis_surat }}</span></td>
                                <td class="small">{{ $item->posisi }}</td>
                                <td class="text-center">
                                    @if($isSelesai)
                                        <span class="badge bg-success text-white">FINISH</span>
                                    @elseif($isRevisi)
                                        <span class="badge bg-warning text-dark">REVISI</span>
                                    @else
                                        <span class="badge bg-warning-lt text-warning">DALAM PROSES</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">Belum ada data pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
