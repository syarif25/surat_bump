<x-layouts.app title="Pengajuan Surat" activeMenu="pengajuan">
    <!-- Custom Style untuk Tombol Detail Kotak Sesuai Referensi -->
    <style>
        .btn-action-box {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 48px;
            padding: 3px 2px;
            border: 1.5px solid #00bcd4;
            border-radius: 6px;
            background-color: #ffffff;
            color: #00bcd4;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            line-height: 1;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
        }
        .btn-action-box:hover:not(:disabled) {
            background-color: #00bcd4;
            color: #ffffff;
            border-color: #00bcd4;
        }
        .btn-action-box svg {
            color: inherit;
            stroke: currentColor;
        }
        .btn-action-box:disabled {
            border-color: #e2e8f0;
            color: #94a3b8;
            background-color: #f8fafc;
            cursor: not-allowed;
            opacity: 0.55;
        }
        .btn-pengantar-pill {
            background-color: #00bcd4;
            border: 1px solid #00bcd4;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            padding: 3px 12px;
            border-radius: 50rem;
            box-shadow: 0 1px 3px rgba(0, 188, 212, 0.3);
            transition: all 0.15s ease-in-out;
        }
        .btn-pengantar-pill:hover {
            background-color: #00acc1;
            border-color: #00acc1;
            color: #ffffff;
        }
        .badge-proses {
            background-color: #fff9e6;
            color: #f59f00;
            border: 1px solid #ffe8cc;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 4px 10px;
            border-radius: 4px;
        }
        .badge-selesai {
            background-color: #e6fcf5;
            color: #20c997;
            border: 1px solid #c3fae8;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 4px 10px;
            border-radius: 4px;
        }
        .badge-revisi {
            background-color: #fff5f5;
            color: #d63939;
            border: 1px solid #ffc9c9;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 4px 10px;
            border-radius: 4px;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            #print-area-pengantar, #print-area-pengantar * {
                visibility: visible;
            }
            #print-area-pengantar {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>

    <div x-data="pengajuanManager">
        <!-- Page Header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Transaksi Persuratan</div>
                        <h2 class="page-title">Pengajuan Surat</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal-tambah-pengajuan">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                            <span>Buat Pengajuan Baru</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Body -->
        <div class="page-body">
            <div class="container-xl">
                <!-- Flash Alert -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                            </div>
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4"/><path d="M12 16v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/></svg>
                            </div>
                            <div>
                                <div class="fw-bold mb-1">Terjadi kesalahan input:</div>
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <!-- Card Tabel Pengajuan -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            
                        </div>
                        <div class="d-flex align-items-center gap-2" x-show="filterNo || filterPerihal || filterTujuan || filterJenis || filterStatus" x-cloak>
                            <span class="badge bg-blue-lt">Filter Aktif</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary" @click="resetFilters()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg>
                                Reset Filter
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table card-table table-vcenter text-nowrap datatable">
                            <thead>
                                <!-- Baris Judul Kolom & Pengurutan (Sorting) -->
                                <tr>
                                    <th class="w-1 text-center">No</th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'perihal' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('perihal')">
                                            Perihal
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'tujuan' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('tujuan')">
                                            Tujuan
                                        </button>
                                    </th>
                                    <th class="w-1">
                                        <button type="button" class="table-sort" :class="sortCol === 'jenis_surat' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('jenis_surat')">
                                            Jenis Surat
                                        </button>
                                    </th>
                                    <th class="w-1">
                                        <button type="button" class="table-sort" :class="sortCol === 'posisi' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('posisi')">
                                            Posisi
                                        </button>
                                    </th>
                                    <th class="w-1">
                                        <button type="button" class="table-sort" :class="sortCol === 'tgl_kirim' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('tgl_kirim')">
                                            Tgl Kirim
                                        </button>
                                    </th>
                                    <th class="w-1 text-center">Aksi</th>
                                    <th class="w-1 text-center">Detail</th>
                                </tr>

                                <!-- Baris Filter Per Kolom -->
                                <tr class="bg-body-tertiary">
                                    <th class="py-2 text-center">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                    <th class="py-2">
                                        <input type="text" 
                                               class="form-control form-control-sm" 
                                               placeholder="Filter Perihal..." 
                                               x-model="filterPerihal">
                                    </th>
                                    <th class="py-2">
                                        <select class="form-select form-select-sm" x-model="filterTujuan">
                                            <option value="">Semua Tujuan</option>
                                            @foreach($tujuanOptions as $opt)
                                                <option value="{{ $opt }}">{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th class="py-2">
                                        <select class="form-select form-select-sm" x-model="filterJenis">
                                            <option value="">Semua Jenis</option>
                                            @foreach($jenisSuratList as $j)
                                                <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th class="py-2">
                                        <input type="text" class="form-control form-control-sm" placeholder="Filter Posisi..." x-model="filterPosisi">
                                    </th>
                                    <th class="py-2">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                    <th class="py-2 text-center">
                                        <select class="form-select form-select-sm" x-model="filterStatus">
                                            <option value="">Semua Status</option>
                                            <option value="DALAM PROSES">Dalam Proses</option>
                                            <option value="SELESAI">Selesai</option>
                                        </select>
                                    </th>
                                    <th class="py-2 text-center">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Baris Pengajuan (Reaktif via Alpine.js) -->
                                <template x-for="(item, index) in paginatedPengajuan" :key="item.id">
                                    <tr>
                                        <td class="text-center">
                                            <span class="text-secondary fw-medium" x-text="(currentPage - 1) * perPage + index + 1"></span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark text-wrap" style="max-width: 320px;" x-text="item.perihal"></div>
                                        </td>
                                        <td>
                                            <span class="fw-medium text-dark" x-text="item.tujuan"></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-indigo-lt" x-text="item.jenis_surat"></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark" x-text="(item.posisi || '-').split(' (')[0]"></div>
                                            <div class="text-secondary small" x-show="(item.posisi || '').includes('(')" x-text="'(' + (item.posisi || '').split(' (')[1]"></div>
                                        </td>
                                        <td>
                                            <span class="text-secondary small" x-text="item.tgl_kirim"></span>
                                        </td>

                                        <!-- KOLOM AKSI: STATUS (DALAM PROSES / REVISI BERKAS / FINISH) -->
                                        <td class="text-center align-middle">
                                            <template x-if="item.sipasti_status === 'revisi' || (item.posisi && item.posisi.includes('Revisi'))">
                                                <button type="button" class="btn btn-warning btn-sm fw-bold d-inline-flex align-items-center gap-1" @click="openRevisi(item)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                                    <span>REVISI BERKAS</span>
                                                </button>
                                            </template>
                                            <template x-if="item.sipasti_status === 'selesai' || (item.posisi && item.posisi.includes('Selesai'))">
                                                <span class="badge bg-success text-white fw-bold d-inline-flex align-items-center gap-1 px-2 py-1" style="font-size: 0.78rem;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg>
                                                    <span>FINISH</span>
                                                </span>
                                            </template>
                                            <template x-if="item.sipasti_status !== 'revisi' && item.sipasti_status !== 'selesai' && (!item.posisi || (!item.posisi.includes('Revisi') && !item.posisi.includes('Selesai')))">
                                                <span class="badge-proses">DALAM PROSES</span>
                                            </template>
                                        </td>

                                        <!-- KOLOM DETAIL: LACAK, FILE1, FILE2 (SESUAI GAMBAR) -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <!-- Tombol EDIT -->
                                                <button type="button"
                                                        class="btn-action-box"
                                                        @click="openEdit(item)"
                                                        title="Edit Pengajuan">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                                    <span class="mt-1">EDIT</span>
                                                </button>

                                                <!-- Tombol LACAK -->
                                                <button type="button" 
                                                        class="btn-action-box" 
                                                        @click="openLacak(item)"
                                                        title="Lacak Alur Pengajuan">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                                    <span class="mt-1">LACAK</span>
                                                </button>

                                                <!-- Tombol FILE1 -->
                                                <button type="button" 
                                                        class="btn-action-box" 
                                                        @click="downloadOrPreview(item, 'file1')"
                                                        title="Lihat / Unduh File 1 (Naskah Surat)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4"/><path d="M5 18h1.5a1.5 1.5 0 0 0 0 -3h-1.5v6"/><path d="M17 18h2"/><path d="M20 15h-3v6"/><path d="M11 15v6h1a2 2 0 0 0 2 -2v-2a2 2 0 0 0 -2 -2h-1z"/></svg>
                                                    <span class="mt-1">FILE1</span>
                                                </button>

                                                <!-- Tombol FILE2 -->
                                                <button type="button" 
                                                        class="btn-action-box" 
                                                        :disabled="!item.file2"
                                                        @click="item.file2 && downloadOrPreview(item, 'file2')"
                                                        :title="item.file2 ? 'Lihat / Unduh File 2 (Lampiran)' : 'File 2 Tidak Ada'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4"/><path d="M5 18h1.5a1.5 1.5 0 0 0 0 -3h-1.5v6"/><path d="M17 18h2"/><path d="M20 15h-3v6"/><path d="M11 15v6h1a2 2 0 0 0 2 -2v-2a2 2 0 0 0 -2 -2h-1z"/></svg>
                                                    <span class="mt-1">FILE2</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Pesan Filter Kosong -->
                                <tr x-show="filteredPengajuan.length === 0" x-cloak>
                                    <td colspan="7" class="text-center text-secondary py-4">
                                        <div class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                        </div>
                                        Tidak ada berkas pengajuan yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-secondary small">Show</span>
                            <select class="form-select form-select-sm w-auto" x-model.number="perPage" @change="currentPage = 1">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="text-secondary small">entries &bull; Menampilkan <strong class="text-dark" x-text="paginatedPengajuan.length"></strong> dari <span x-text="filteredPengajuan.length"></span> berkas</span>
                        </div>
                        <ul class="pagination m-0" x-show="totalPages > 1">
                            <li class="page-item" :class="currentPage <= 1 ? 'disabled' : ''">
                                <a class="page-link" href="#" @click.prevent="if (currentPage > 1) currentPage--">Previous</a>
                            </li>
                            <template x-for="page in totalPages" :key="page">
                                <li class="page-item" :class="currentPage === page ? 'active' : ''">
                                    <a class="page-link" href="#" @click.prevent="currentPage = page" x-text="page"></a>
                                </li>
                            </template>
                            <li class="page-item" :class="currentPage >= totalPages ? 'disabled' : ''">
                                <a class="page-link" href="#" @click.prevent="if (currentPage < totalPages) currentPage++">Next</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL CETAK LEMBAR PENGANTAR -->
        <div class="modal modal-blur fade" id="modal-cetak-pengantar" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content" x-show="selectedPengantar">
                    <div class="modal-header d-print-none">
                        <h5 class="modal-title">Lembar Pengantar Pengajuan Surat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4" id="print-area-pengantar">
                        <div class="text-center border-bottom pb-3 mb-3">
                            <h3 class="mb-1 text-uppercase fw-bold">Badan Usaha Milik Pesantren (BUMP)</h3>
                            <h4 class="mb-1 text-secondary">SISTEM INFORMASI PERSURATAN & DISPOSISI (e-SURAT)</h4>
                            <p class="small text-muted mb-0">Jl. Raya Pesantren No. 01 &bull; Telp: (021) 12345678</p>
                        </div>
                        <div class="text-center mb-4">
                            <h4 class="text-uppercase text-decoration-underline fw-bold mb-1">LEMBAR PENGANTAR PENGAJUAN</h4>
                            <span class="badge bg-primary-lt font-monospace fs-4" x-text="selectedPengantar ? selectedPengantar.no_pengajuan : ''"></span>
                        </div>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="bg-body-tertiary fw-semibold" style="width: 25%;">Tanggal Pengajuan</td>
                                        <td x-text="selectedPengantar ? selectedPengantar.tgl_kirim : ''"></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-body-tertiary fw-semibold">Tujuan Surat</td>
                                        <td class="fw-bold text-dark" x-text="selectedPengantar ? selectedPengantar.tujuan : ''"></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-body-tertiary fw-semibold">Jenis Surat</td>
                                        <td x-text="selectedPengantar ? selectedPengantar.jenis_surat : ''"></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-body-tertiary fw-semibold">Perihal Surat</td>
                                        <td class="fw-semibold text-dark" x-text="selectedPengantar ? selectedPengantar.perihal : ''"></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-body-tertiary fw-semibold">Status Alur</td>
                                        <td>
                                            <span class="badge text-uppercase"
                                                  :class="selectedPengantar && selectedPengantar.posisi && selectedPengantar.posisi.includes('Selesai') ? 'badge-selesai' : 'badge-proses'"
                                                  x-text="selectedPengantar && selectedPengantar.posisi && selectedPengantar.posisi.includes('Selesai') ? 'SELESAI' : 'DALAM PROSES'">
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row text-center mt-5">
                            <div class="col-6">
                                <p class="small text-muted mb-5">Petugas Konseptor Pengajuan,</p>
                                <p class="fw-bold mb-0">Staff Persuratan</p>
                            </div>
                            <div class="col-6">
                                <p class="small text-muted mb-5">Verifikator Tata Usaha,</p>
                                <p class="fw-bold mb-0">Kasubag Umum / TU</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-print-none">
                        <button type="button" class="btn btn-secondary me-auto" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-1" onclick="window.print()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2"/><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4"/><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z"/></svg>
                            <span>Cetak Lembar Pengantar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL LACAK ALUR PENGAJUAN (FORMAT TABEL RIWAYAT SIPASTI) -->
        <div class="modal modal-blur fade" id="modal-lacak-pengajuan" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content" x-show="selectedItem">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title d-flex align-items-center gap-2 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg>
                            <span>Riwayat Pengajuan</span>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <!-- Grid Header Informasi Surat -->
                        <div class="row mb-4 p-3 bg-body-tertiary border rounded">
                            <div class="col-md-6">
                                <small class="text-secondary d-block">Pengirim</small>
                                <strong class="text-dark">BUMP</strong>
                                <small class="text-secondary d-block mt-2">Tujuan</small>
                                <strong class="text-dark" x-text="selectedItem ? selectedItem.tujuan : '-'"></strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-secondary d-block">Nomor Surat</small>
                                <strong class="text-dark font-monospace" x-text="selectedItem ? (selectedItem.nomor_surat || selectedItem.no_pengajuan) : '-'"></strong>
                                <small class="text-secondary d-block mt-2">Perihal</small>
                                <strong class="text-dark" x-text="selectedItem ? selectedItem.perihal : '-'"></strong>
                            </div>
                        </div>

                        <!-- Tabel Riwayat Kronologis -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover text-dark">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-dark fw-bold">Tanggal</th>
                                        <th class="text-dark fw-bold">Posisi</th>
                                        <th class="text-dark fw-bold">Catatan</th>
                                        <th class="text-dark fw-bold">Durasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="!selectedItem || !selectedItem.tracking || selectedItem.tracking.length === 0">
                                        <tr>
                                            <td colspan="4" class="text-center text-secondary py-3">Belum ada riwayat.</td>
                                        </tr>
                                    </template>
                                    <template x-if="selectedItem && selectedItem.tracking">
                                        <template x-for="(step, idx) in selectedItem.tracking" :key="idx">
                                            <tr>
                                                <td class="font-monospace small" x-text="step.waktu || '-'"></td>
                                                <td class="fw-semibold" x-text="step.tahap || '-'"></td>
                                                <td x-text="step.keterangan || '-'"></td>
                                                <td class="small" x-text="step.durasi || '-'"></td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary ms-auto" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH PENGAJUAN BARU -->
        <div class="modal modal-blur fade" id="modal-tambah-pengajuan" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Buat Pengajuan Surat Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" :disabled="isUploading"></button>
                    </div>
                    <form id="form-tambah-pengajuan" @submit.prevent="submitTambahPengajuan($event)" autocomplete="off">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required" for="add-jenis-surat">Jenis Surat</label>
                                    <select class="form-select" id="add-jenis-surat" name="jenis_surat" :disabled="isUploading" required>
                                        <option value="">Pilih Jenis Surat...</option>
                                        @foreach($jenisSuratList as $j)
                                            <option value="{{ $j->jenis_surat }}" {{ old('jenis_surat') == $j->jenis_surat ? 'selected' : '' }}>
                                                {{ $j->jenis_surat }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required" for="add-tujuan">Tujuan</label>
                                    <select class="form-select" id="add-tujuan" name="tujuan" :disabled="isUploading" required>
                                        <option value="">Pilih Tujuan...</option>
                                        @foreach($tujuanOptions as $opt)
                                            <option value="{{ $opt }}" {{ old('tujuan') == $opt ? 'selected' : '' }}>
                                                {{ $opt }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label required" for="add-nomor-surat">Nomor Surat</label>
                                    <input type="text" class="form-control" id="add-nomor-surat" name="nomor_surat" value="{{ old('nomor_surat') }}" placeholder="Contoh: 001/BUMP/XII/2026" :disabled="isUploading" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label required" for="add-perihal">Perihal Surat</label>
                                    <input type="text" class="form-control" id="add-perihal" name="perihal" value="{{ old('perihal') }}" placeholder="Contoh: Permohonan Narasumber Sosialisasi Sistem BUMP" :disabled="isUploading" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required" for="add-file1">File 1: Naskah Surat (PDF)</label>
                                    <input type="file" 
                                           class="form-control" 
                                           id="add-file1" 
                                           name="file1" 
                                           accept=".pdf,application/pdf" 
                                           @change="onFileChange($event, 1)" 
                                           :disabled="isUploading"
                                           required>
                                    <div class="mt-1" x-show="file1Info" x-cloak>
                                        <span class="badge bg-green-lt d-inline-flex align-items-center gap-1 font-monospace text-truncate mw-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 15l2 2l4 -4"/></svg>
                                            <span class="text-truncate" x-text="file1Info"></span>
                                        </span>
                                    </div>
                                    <small class="form-hint" x-show="!file1Info">Konsep surat dinas resmi dalam format PDF (maks. 20MB).</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="add-file2">File 2: Lampiran Pendukung (PDF, Opsional)</label>
                                    <input type="file" 
                                           class="form-control" 
                                           id="add-file2" 
                                           name="file2" 
                                           accept=".pdf,application/pdf"
                                           @change="onFileChange($event, 2)"
                                           :disabled="isUploading">
                                    <div class="mt-1" x-show="file2Info" x-cloak>
                                        <span class="badge bg-green-lt d-inline-flex align-items-center gap-1 font-monospace text-truncate mw-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l4 -4"/></svg>
                                            <span class="text-truncate" x-text="file2Info"></span>
                                        </span>
                                    </div>
                                    <small class="form-hint" x-show="!file2Info">Daftar lampiran atau data pendukung dalam format PDF (maks. 20MB).</small>
                                </div>

                                <!-- Progress Bar Saat Mengunggah Berkas PDF -->
                                <div class="col-12" x-show="isUploading" x-cloak>
                                    <div class="card bg-blue-lt border border-blue p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                                <span class="fw-bold text-dark small" x-text="uploadStatusText"></span>
                                            </div>
                                            <span class="badge bg-primary text-white font-monospace fs-4 px-2" x-text="uploadProgress + '%'"></span>
                                        </div>
                                        <div class="progress progress-md mb-2">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                                                 role="progressbar" 
                                                 :style="`width: ${uploadProgress}%`" 
                                                 :aria-valuenow="uploadProgress" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between small text-secondary">
                                            <span class="font-monospace text-truncate" style="max-width: 250px;" x-text="uploadFileName"></span>
                                            <span x-text="uploadProgress >= 100 ? 'Memverifikasi berkas...' : 'Mengirim data ke server...'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal" :disabled="isUploading">Batal</button>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1" :disabled="isUploading">
                                <span class="spinner-border spinner-border-sm" x-show="isUploading" x-cloak></span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" x-show="!isUploading"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 14l11 -11"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
                                <span x-text="isUploading ? 'Sedang Mengunggah...' : 'Kirim Pengajuan'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL UPLOAD REVISI PENGAJUAN (FORMAT SIPASTI) -->
        <div class="modal modal-blur fade" id="modal-revisi-pengajuan" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
                            Revisi Pengajuan
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitRevisi($event)" autocomplete="off">
                        <div class="modal-body p-4">
                            <div class="alert alert-info mb-3" x-show="revisiCatatanDariSipasti">
                                <div class="fw-bold small text-uppercase mb-1">Catatan Revisi</div>
                                <div class="small" x-text="revisiCatatanDariSipasti"></div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required text-uppercase small fw-bold" for="revisi-nomor-surat">Nomor Surat</label>
                                    <input type="text" class="form-control" id="revisi-nomor-surat" name="nomor_surat" x-model="revisiForm.nomor_surat" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required text-uppercase small fw-bold" for="revisi-jenis-surat">Jenis Surat</label>
                                    <select class="form-select" id="revisi-jenis-surat" name="jenis_surat" x-model="revisiForm.jenis_surat" required>
                                        <option value="">-- Pilih Jenis Surat --</option>
                                        @foreach($jenisSuratList as $j)
                                            <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label required text-uppercase small fw-bold" for="revisi-perihal">Perihal</label>
                                    <input type="text" class="form-control" id="revisi-perihal" name="perihal" x-model="revisiForm.perihal" required>
                                </div>
                            </div>

                            <!-- FILE PENGESAHAN -->
                            <div class="card mb-3">
                                <div class="card-body p-3">
                                    <div class="fw-bold text-uppercase small mb-2">File Pengesahan</div>
                                    <div class="d-flex gap-4 mb-2">
                                        <label class="form-check">
                                            <input class="form-check-input" type="radio" name="ubah_file1" value="tidak" x-model="revisiForm.ubah_file1">
                                            <span class="form-check-label">Tidak Ada Perubahan</span>
                                        </label>
                                        <label class="form-check">
                                            <input class="form-check-input" type="radio" name="ubah_file1" value="ya" x-model="revisiForm.ubah_file1">
                                            <span class="form-check-label">Ada Perubahan</span>
                                        </label>
                                    </div>
                                    <div x-show="revisiForm.ubah_file1 === 'ya'" class="mt-2">
                                        <label class="form-label text-uppercase small text-secondary" for="revisi-file1">Upload File Pengesahan Baru (PDF)</label>
                                        <input type="file" class="form-control" id="revisi-file1" name="file1" accept=".pdf,application/pdf" :required="revisiForm.ubah_file1 === 'ya'">
                                    </div>
                                </div>
                            </div>

                            <!-- FILE LAMPIRAN -->
                            <div class="card mb-3">
                                <div class="card-body p-3">
                                    <div class="fw-bold text-uppercase small mb-2">File Lampiran</div>
                                    <div class="d-flex gap-4 mb-2">
                                        <label class="form-check">
                                            <input class="form-check-input" type="radio" name="ubah_file2" value="tidak" x-model="revisiForm.ubah_file2">
                                            <span class="form-check-label">Tidak Ada Perubahan</span>
                                        </label>
                                        <label class="form-check">
                                            <input class="form-check-input" type="radio" name="ubah_file2" value="ya" x-model="revisiForm.ubah_file2">
                                            <span class="form-check-label">Ada Perubahan</span>
                                        </label>
                                    </div>
                                    <div x-show="revisiForm.ubah_file2 === 'ya'" class="mt-2">
                                        <label class="form-label text-uppercase small text-secondary" for="revisi-file2">Upload File Lampiran Baru</label>
                                        <input type="file" class="form-control" id="revisi-file2" name="file2" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" :required="revisiForm.ubah_file2 === 'ya'">
                                        <small class="form-hint">Format: PDF / JPG / PNG</small>
                                    </div>
                                </div>
                            </div>

                            <!-- KIRIM REVISI KE -->
                            <div class="mb-1">
                                <label class="form-label required text-uppercase small fw-bold text-danger" for="revisi-tujuan">Kirim Revisi Ke</label>
                                <select class="form-select" id="revisi-tujuan" name="tujuan" x-model="revisiForm.tujuan" required>
                                    <option value="">--Pilih Tujuan--</option>
                                    @foreach($tujuanOptions as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">BATAL</button>
                            <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4" :disabled="isUploading">KIRIM REVISI</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT PENGAJUAN -->
        <div class="modal modal-blur fade" id="modal-edit-pengajuan" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Edit Pengajuan Surat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitEdit($event)" autocomplete="off">
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required" for="edit-jenis-surat">Jenis Surat</label>
                                    <select class="form-select" id="edit-jenis-surat" name="jenis_surat" x-model="editForm.jenis_surat" required>
                                        <option value="">-- Pilih Jenis Surat --</option>
                                        @foreach($jenisSuratList as $j)
                                            <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required" for="edit-tujuan">Tujuan</label>
                                    <select class="form-select" id="edit-tujuan" name="tujuan" x-model="editForm.tujuan" required>
                                        <option value="">-- Pilih Tujuan --</option>
                                        @foreach($tujuanOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label required" for="edit-perihal">Perihal Surat</label>
                                    <input type="text" class="form-control" id="edit-perihal" name="perihal" x-model="editForm.perihal" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="edit-file1">Ganti File 1: Naskah Surat (PDF, Opsional)</label>
                                    <input type="file" class="form-control" id="edit-file1" name="file1" accept=".pdf,application/pdf">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="edit-file2">Ganti File 2: Lampiran (PDF, Opsional)</label>
                                    <input type="file" class="form-control" id="edit-file2" name="file2" accept=".pdf,application/pdf">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary fw-bold" :disabled="isUploading">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL PREVIEW DOKUMEN PDF -->
        <div class="modal modal-blur fade" id="modal-preview-file" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
                            <span x-text="previewLabel || 'Pratinjau Dokumen'"></span>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0" style="background-color: #2b2d30;">
                        <template x-if="previewUrl">
                            <iframe :src="previewUrl" style="width: 100%; height: 75vh; border: none; display: block;" title="Pratinjau Dokumen PDF"></iframe>
                        </template>
                        <template x-if="!previewUrl">
                            <div class="text-center py-5 bg-white">
                                <span class="avatar avatar-xl bg-red-lt text-red rounded mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 15l2 2l4 -4"/></svg>
                                </span>
                                <h3 class="mb-1" x-text="previewFileName"></h3>
                                <p class="text-secondary small mb-0">Data contoh (seeder) tidak memiliki berkas fisik PDF di server.</p>
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">TUTUP</button>
                        <template x-if="previewUrl">
                            <a :href="previewUrl" target="_blank" class="btn btn-primary d-inline-flex align-items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 6h-6a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-6"/><path d="M11 13l9 -9"/><path d="M15 4h5v5"/></svg>
                                <span>BUKA DI TAB BARU</span>
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Alpine.js Data Definition -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('pengajuanManager', () => ({
                pengajuanList: @json($pengajuanList),
                sortCol: 'no_pengajuan',
                sortAsc: true,
                filterNo: '',
                filterPerihal: '',
                filterTujuan: '',
                filterJenis: '',
                filterPosisi: '',
                filterStatus: '',
                selectedItem: null,
                selectedPengantar: null,
                previewFileName: '',
                previewLabel: '',
                previewUrl: '',
                revisiId: '',
                revisiCatatanDariSipasti: '',
                selectedRevisiItem: null,

                // Upload Progress State
                isUploading: false,
                uploadProgress: 0,
                uploadStatusText: '',
                uploadFileName: '',
                file1Info: '',
                file2Info: '',

                onFileChange(e, fileNum) {
                    const file = e.target.files[0];
                    if (file) {
                        const sizeStr = file.size >= 1048576 
                            ? (file.size / 1048576).toFixed(1) + ' MB' 
                            : Math.round(file.size / 1024) + ' KB';

                        // Peringatan jika file > 20MB
                        if (file.size > 20 * 1024 * 1024) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Ukuran Berkas Terlalu Besar',
                                html: `Ukuran berkas <b>${file.name}</b> (${sizeStr}) melebihi batas maksimal <b>20MB</b>.<br>Silakan kompresi atau pilih berkas PDF yang lebih kecil.`,
                                confirmButtonColor: '#206bc4'
                            });
                            e.target.value = '';
                            if (fileNum === 1) this.file1Info = '';
                            else this.file2Info = '';
                            return;
                        }

                        if (fileNum === 1) {
                            this.file1Info = `${file.name} (${sizeStr})`;
                        } else {
                            this.file2Info = `${file.name} (${sizeStr})`;
                        }
                    } else {
                        if (fileNum === 1) this.file1Info = '';
                        else this.file2Info = '';
                    }
                },

                submitTambahPengajuan(e) {
                    const form = e.target;
                    const formData = new FormData(form);

                    // Validasi file 1
                    const file1Input = document.getElementById('add-file1');
                    if (!file1Input || file1Input.files.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Pilih Berkas Naskah',
                            text: 'File 1 (Naskah Surat PDF) wajib diunggah.',
                            confirmButtonColor: '#206bc4'
                        });
                        return;
                    }

                    this.isUploading = true;
                    this.uploadProgress = 0;
                    this.uploadFileName = file1Input.files[0].name;
                    this.uploadStatusText = 'Mempersiapkan unggahan berkas...';

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '{{ route('pengajuan.store') }}', true);
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                    // Event listener progres unggah
                    xhr.upload.addEventListener('progress', (event) => {
                        if (event.lengthComputable) {
                            // Hitung persentase sampai 95% selama transmisi data
                            const percent = Math.min(95, Math.round((event.loaded / event.total) * 100));
                            this.uploadProgress = percent;
                            this.uploadStatusText = `Mengunggah berkas (${percent}%)...`;
                        }
                    });

                    xhr.onreadystatechange = () => {
                        if (xhr.readyState === XMLHttpRequest.DONE) {
                            if (xhr.status === 200 || xhr.status === 201) {
                                this.uploadProgress = 100;
                                this.uploadStatusText = 'Selesai diproses!';

                                let resData = {};
                                try {
                                    resData = JSON.parse(xhr.responseText);
                                } catch(err) {}

                                if (resData.data) {
                                    this.pengajuanList.unshift(resData.data);
                                }

                                // Beri jeda singkat agar animasi progress bar 100% terlihat jelas
                                setTimeout(() => {
                                    this.isUploading = false;

                                    // Tutup modal
                                    const modalEl = document.getElementById('modal-tambah-pengajuan');
                                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                                        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                                        modal.hide();
                                    }

                                    // Pastikan backdrop dan class modal-open bersih
                                    setTimeout(() => {
                                        if (!document.querySelector('.modal.show')) {
                                            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                                            document.body.classList.remove('modal-open');
                                            document.body.style.removeProperty('overflow');
                                            document.body.style.removeProperty('padding-right');
                                        }
                                    }, 300);

                                    // Reset form & state
                                    form.reset();
                                    this.file1Info = '';
                                    this.file2Info = '';
                                    this.uploadProgress = 0;
                                    this.uploadFileName = '';

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil Diajukan!',
                                        text: resData.message || 'Pengajuan surat berhasil dikirim.',
                                        timer: 2500,
                                        showConfirmButton: false
                                    });
                                }, 600);
                            } else {
                                this.isUploading = false;
                                let errorHtml = 'Terjadi kesalahan sistem saat mengunggah.';
                                try {
                                    const raw = (xhr.responseText || '').trim();
                                    const jsonStart = raw.indexOf('{');
                                    const jsonStr = jsonStart !== -1 ? raw.substring(jsonStart) : raw;
                                    const resData = JSON.parse(jsonStr);
                                    if (resData.errors) {
                                        errorHtml = '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                            Object.values(resData.errors).flat().map(err => `<li>${err}</li>`).join('') + 
                                            '</ul>';
                                    } else if (resData.message) {
                                        errorHtml = resData.message;
                                    }
                                } catch(err) {
                                    if (xhr.status === 413) {
                                        errorHtml = 'Ukuran berkas melebihi batas unggahan server (maksimal 20MB).';
                                    }
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal Mengunggah',
                                    html: errorHtml,
                                    confirmButtonColor: '#d63939'
                                });
                            }
                        }
                    };

                    xhr.onerror = () => {
                        this.isUploading = false;
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Jaringan',
                            text: 'Gagal terhubung ke server saat mengunggah berkas. Periksa koneksi Anda.',
                            confirmButtonColor: '#d63939'
                        });
                    };

                    xhr.send(formData);
                },

                sortBy(col) {
                    if (this.sortCol === col) {
                        this.sortAsc = !this.sortAsc;
                    } else {
                        this.sortCol = col;
                        this.sortAsc = true;
                    }
                },

                resetFilters() {
                    this.filterNo = '';
                    this.filterPerihal = '';
                    this.filterTujuan = '';
                    this.filterJenis = '';
                    this.filterPosisi = '';
                    this.filterStatus = '';
                },

                perPage: 10,
                currentPage: 1,

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredPengajuan.length / this.perPage));
                },

                get paginatedPengajuan() {
                    if (this.currentPage > this.totalPages) this.currentPage = this.totalPages;
                    const start = (this.currentPage - 1) * this.perPage;
                    return this.filteredPengajuan.slice(start, start + this.perPage);
                },

                get filteredPengajuan() {
                    let result = this.pengajuanList.filter(item => {
                        const matchNo = !this.filterNo || (item.no_pengajuan || '').toLowerCase().includes(this.filterNo.toLowerCase());
                        const matchPerihal = !this.filterPerihal || (item.perihal || '').toLowerCase().includes(this.filterPerihal.toLowerCase());
                        const matchTujuan = !this.filterTujuan || item.tujuan === this.filterTujuan;
                        const matchJenis = !this.filterJenis || item.jenis_surat === this.filterJenis;
                        const matchPosisi = !this.filterPosisi || (item.posisi || '').toLowerCase().includes(this.filterPosisi.toLowerCase());
                        const matchStatus = !this.filterStatus || (
                            this.filterStatus === 'SELESAI'
                                ? (item.posisi && item.posisi.includes('Selesai'))
                                : (!item.posisi || !item.posisi.includes('Selesai'))
                        );
                        return matchNo && matchPerihal && matchTujuan && matchJenis && matchPosisi && matchStatus;
                    });

                    if (this.sortCol) {
                        result.sort((a, b) => {
                            let valA = (a[this.sortCol] || '').toLowerCase();
                            let valB = (b[this.sortCol] || '').toLowerCase();
                            return this.sortAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
                        });
                    }

                    return result;
                },

                openPengantar(item) {
                    this.selectedPengantar = item;
                    const modalEl = document.getElementById('modal-cetak-pengantar');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                openLacak(item) {
                    this.selectedItem = item;
                    const modalEl = document.getElementById('modal-lacak-pengajuan');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                editId: null,
                editForm: {
                    jenis_surat: '',
                    tujuan: '',
                    perihal: '',
                },
                openEdit(item) {
                    this.editId = item.id;
                    this.editForm = {
                        jenis_surat: item.jenis_surat || '',
                        tujuan: item.tujuan || '',
                        perihal: item.perihal || '',
                    };
                    const modalEl = document.getElementById('modal-edit-pengajuan');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitEdit(e) {
                    const form = e.target;
                    const formData = new FormData(form);
                    formData.append('_method', 'PUT');
                    this.isUploading = true;

                    try {
                        const response = await fetch(`{{ url('transaksi/pengajuan') }}/${this.editId}`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        });

                        const resData = await response.json();
                        if (!response.ok) {
                            Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', text: resData.message || 'Periksa kembali isian Anda.' });
                            return;
                        }

                        if (resData.data) {
                            const idx = this.pengajuanList.findIndex(p => p.id === this.editId);
                            if (idx !== -1) this.pengajuanList[idx] = resData.data;
                        }

                        const modalEl = document.getElementById('modal-edit-pengajuan');
                        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        }
                        form.reset();

                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: resData.message || 'Perubahan pengajuan disimpan.', timer: 2000, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    } finally {
                        this.isUploading = false;
                    }
                },

                revisiForm: {
                    nomor_surat: '',
                    jenis_surat: '',
                    perihal: '',
                    tujuan: '',
                    ubah_file1: 'tidak',
                    ubah_file2: 'tidak',
                },
                openRevisi(item) {
                    this.selectedRevisiItem = item;
                    this.revisiId = item.id;
                    this.revisiCatatanDariSipasti = item.catatan_revisi || '';
                    this.revisiForm = {
                        nomor_surat: item.nomor_surat || item.no_pengajuan || '',
                        jenis_surat: item.jenis_surat || '',
                        perihal: item.perihal || '',
                        tujuan: item.tujuan || '',
                        ubah_file1: 'tidak',
                        ubah_file2: 'tidak',
                    };
                    const modalEl = document.getElementById('modal-revisi-pengajuan');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitRevisi(e) {
                    const form = e.target;
                    const formData = new FormData(form);
                    this.isUploading = true;

                    try {
                        const response = await fetch(`{{ url('transaksi/pengajuan') }}/${this.revisiId}/revisi`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        });

                        const resData = await response.json();
                        if (!response.ok) {
                            Swal.fire({ icon: 'error', title: 'Gagal Mengirim Revisi', text: resData.message || 'Periksa kembali berkas PDF Anda.' });
                            return;
                        }

                        if (resData.data) {
                            const idx = this.pengajuanList.findIndex(p => p.id === this.revisiId);
                            if (idx !== -1) this.pengajuanList[idx] = resData.data;
                        }

                        const modalEl = document.getElementById('modal-revisi-pengajuan');
                        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        }
                        form.reset();

                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: resData.message, timer: 2000, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    } finally {
                        this.isUploading = false;
                    }
                },

                downloadOrPreview(item, type) {
                    const filePath = type === 'file2' ? item.file2_path : item.file1_path;
                    const fileName = type === 'file2' ? item.file2 : item.file1;

                    this.previewLabel = 'Pratinjau Dokumen';
                    this.previewFileName = fileName || 'Dokumen.pdf';
                    this.previewUrl = filePath ? `{{ url('transaksi/pengajuan') }}/${item.id}/preview/${type}?v=${Date.now()}` : '';

                    const modalEl = document.getElementById('modal-preview-file');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                }
            }));
        });
    </script>
</x-layouts.app>
