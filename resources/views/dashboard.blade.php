<x-layouts.app title="Dashboard" activeMenu="dashboard">
    <!-- Page Header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">Ringkasan</div>
                    <h2 class="page-title">Dashboard Persuratan</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="javascript:void(0)" class="btn btn-outline-primary d-none d-sm-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 14l11 -11"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
                            Buat Surat Keluar
                        </a>
                        <a href="javascript:void(0)" class="btn btn-primary d-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                            Catat Surat Masuk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Body -->
    <div class="page-body">
        <div class="container-xl">
            <!-- Ringkasan Statistik -->
            <div class="row row-cards mb-4">
                <!-- Stat 1: Surat Masuk -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-primary text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/><path d="M3 7l9 6l9 -6"/></svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium fs-2 lh-1">128</div>
                                    <div class="text-secondary small mt-1">Surat Masuk (12 baru)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat 2: Surat Keluar -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-green text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 14l11 -11"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium fs-2 lh-1">84</div>
                                    <div class="text-secondary small mt-1">Surat Keluar (5 diproses)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat 3: Disposisi Aktif -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-yellow text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 18m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M7 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M7 8v8"/><path d="M9 18h6a2 2 0 0 0 2 -2v-5"/></svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium fs-2 lh-1">19</div>
                                    <div class="text-secondary small mt-1">Disposisi Berjalan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat 4: Selesai / Arsip -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-teal text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium fs-2 lh-1">193</div>
                                    <div class="text-secondary small mt-1">Surat Selesai & Diarsipkan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Konten Utama Dashboard -->
            <div class="row row-deck row-cards">
                <!-- Tabel Surat Masuk Terbaru -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Surat Masuk Terbaru</h3>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary">
                                Lihat Semua
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table card-table table-vcenter text-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th class="w-1">No. Agenda</th>
                                        <th>Pengirim / Asal Surat</th>
                                        <th>Perihal</th>
                                        <th>Sifat</th>
                                        <th>Status</th>
                                        <th class="w-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-secondary">AG-0284</td>
                                        <td>
                                            <div class="fw-semibold">Kementerian Keuangan RI</div>
                                            <div class="small text-secondary">No: S-1044/MK.02/2026 &bull; 27 Nov 2026</div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px;">
                                                Undangan Rapat Koordinasi Anggaran Triwulan IV
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger-lt">Segera</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning-lt">Menunggu Disposisi</span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-icon btn-ghost-secondary btn-sm" title="Buka Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">AG-0283</td>
                                        <td>
                                            <div class="fw-semibold">Dinas Perhubungan Provinsi</div>
                                            <div class="small text-secondary">No: 551.1/892/Dishub &bull; 26 Nov 2026</div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px;">
                                                Permohonan Data Realisasi Moda Transportasi
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-blue-lt">Biasa</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-blue-lt">Didisposisikan</span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-icon btn-ghost-secondary btn-sm" title="Buka Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">AG-0282</td>
                                        <td>
                                            <div class="fw-semibold">Sekretariat Daerah</div>
                                            <div class="small text-secondary">No: 005/1432/Setda &bull; 26 Nov 2026</div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px;">
                                                Penyampaian Laporan Kinerja Tahunan 2026
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-orange-lt">Penting</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-blue-lt">Didisposisikan</span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-icon btn-ghost-secondary btn-sm" title="Buka Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">AG-0281</td>
                                        <td>
                                            <div class="fw-semibold">Bappeda Kota</div>
                                            <div class="small text-secondary">No: 050/331/Bappeda &bull; 25 Nov 2026</div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px;">
                                                Evaluasi Rencana Kerja Anggaran Tahun 2027
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-purple-lt">Rahasia</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success-lt">Selesai</span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-icon btn-ghost-secondary btn-sm" title="Buka Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Disposisi Perlu Tindak Lanjut -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Disposisi Menunggu</h3>
                            <span class="badge bg-warning text-white">3 Perlu Tindak</span>
                        </div>
                        <div class="list-group list-group-flush">
                            <!-- Item 1 -->
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="badge bg-danger"></span>
                                    </div>
                                    <div class="col text-truncate">
                                        <div class="text-reset d-block fw-medium">Koordinasi Anggaran Q4</div>
                                        <div class="small text-secondary text-truncate mt-n1">
                                            Instruksi: "Tindak lanjuti & siapkan bahan paparan"
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-danger-lt">Hari ini</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="badge bg-warning"></span>
                                    </div>
                                    <div class="col text-truncate">
                                        <div class="text-reset d-block fw-medium">Realisasi Moda Transportasi</div>
                                        <div class="small text-secondary text-truncate mt-n1">
                                            Instruksi: "Verifikasi kelengkapan data lapangan"
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-warning-lt">29 Nov</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="badge bg-blue"></span>
                                    </div>
                                    <div class="col text-truncate">
                                        <div class="text-reset d-block fw-medium">Laporan Kinerja Tahunan</div>
                                        <div class="small text-secondary text-truncate mt-n1">
                                            Instruksi: "Susun draf bersama tim perencana"
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-blue-lt">01 Des</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center py-2">
                            <a href="javascript:void(0)" class="text-secondary small text-decoration-none">
                                Buka Lembar Disposisi &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
