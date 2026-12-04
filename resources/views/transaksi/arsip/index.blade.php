<x-layouts.app title="Arsip Dokumen" activeMenu="arsip">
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
        .btn-action-box:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
        .btn-action-box svg {
            color: inherit;
            stroke: currentColor;
        }
    </style>
    <div x-data="arsipApp()" class="container-xl">
        <!-- PAGE HEADER -->
        <div class="page-header d-print-none mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Arsip Dokumen</h2>
                </div>
            </div>
        </div>

        <!-- CARD DAFTAR ARSIP -->
        <div class="card shadow-sm">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h3 class="card-title fw-bold mb-0">Daftar Dokumen Selesai / Arsip</h3>
                    <p class="text-secondary small mb-0">Kumpulan berkas pengajuan surat yang telah selesai diproses &amp; di-ACC.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" @click="resetFilters()">
                        Reset Filter
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table table-hover">
                    <thead>
                        <tr>
                            <th class="w-1 text-center">NO</th>
                            <th>NO. SURAT</th>
                            <th>PERIHAL</th>
                            <th>TUJUAN</th>
                            <th>JENIS SURAT</th>
                            <th>TGL KIRIM</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-center">DETAIL</th>
                        </tr>
                        <tr class="bg-light">
                            <th></th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Filter No. Surat..." x-model="filterNoSurat">
                            </th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Filter Perihal..." x-model="filterPerihal">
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
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredList.length === 0">
                            <tr>
                                <td colspan="8" class="text-center py-5 text-secondary">
                                    Belum ada dokumen arsip yang selesai diproses.
                                </td>
                            </tr>
                        </template>
                        <template x-for="(item, index) in filteredList" :key="item.id">
                            <tr>
                                <td class="text-center text-secondary" x-text="index + 1"></td>
                                <td class="font-monospace small fw-bold text-dark" x-text="item.nomor_surat || item.no_pengajuan || '-'"></td>
                                <td class="fw-semibold text-dark" x-text="item.perihal"></td>
                                <td x-text="item.tujuan"></td>
                                <td>
                                    <span class="badge bg-azure-lt" x-text="item.jenis_surat"></span>
                                </td>
                                <td class="text-secondary small" x-text="item.tgl_kirim"></td>
                                <td class="text-center">
                                    <span class="badge bg-success text-white fw-bold d-inline-flex align-items-center gap-1 px-2 py-1" style="font-size: 0.78rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg>
                                        <span>FINISH</span>
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-flex align-items-center justify-content-center gap-1">
                                        <button type="button" class="btn-action-box" @click="openLacak(item)" title="Lacak Riwayat">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                            <span class="mt-1">LACAK</span>
                                        </button>
                                        <button type="button" class="btn-action-box" @click="previewFile(item, 'file1')" :disabled="!item.file1_path" title="Lihat File 1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/></svg>
                                            <span class="mt-1">FILE1</span>
                                        </button>
                                        <button type="button" class="btn-action-box" @click="previewFile(item, 'file2')" :disabled="!item.file2_path" title="Lihat File 2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/></svg>
                                            <span class="mt-1">FILE2</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="text-secondary small">
                    Menampilkan <strong x-text="filteredList.length"></strong> dari <strong x-text="arsipList.length"></strong> dokumen arsip
                </span>
            </div>
        </div>

        <!-- MODAL LACAK RIWAYAT -->
        <div class="modal modal-blur fade" id="modal-lacak-arsip" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Riwayat Pengajuan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4" x-show="selectedItem">
                        <div class="row g-3 mb-4 pb-3 border-bottom">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <small class="text-secondary d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Nomor Surat</small>
                                    <strong class="text-dark font-monospace" x-text="selectedItem ? (selectedItem.nomor_surat || selectedItem.no_pengajuan) : '-'"></strong>
                                </div>
                                <div>
                                    <small class="text-secondary d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Tujuan</small>
                                    <strong class="text-dark" x-text="selectedItem ? selectedItem.tujuan : '-'"></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <small class="text-secondary d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Jenis Surat</small>
                                    <strong class="text-dark" x-text="selectedItem ? selectedItem.jenis_surat : '-'"></strong>
                                </div>
                                <div>
                                    <small class="text-secondary d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Perihal</small>
                                    <strong class="text-dark" x-text="selectedItem ? selectedItem.perihal : '-'"></strong>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>TANGGAL</th>
                                        <th>POSISI</th>
                                        <th>CATATAN</th>
                                        <th>DURASI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(log, idx) in (selectedItem?.tracking || [])" :key="idx">
                                        <tr>
                                            <td class="small text-secondary text-nowrap" x-text="log.waktu || '-'"></td>
                                            <td class="small fw-semibold" x-text="log.tahap || '-'"></td>
                                            <td class="small" x-text="log.keterangan || '-'"></td>
                                            <td class="small text-nowrap" x-text="log.durasi || '-'"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL PREVIEW PDF -->
        <div class="modal modal-blur fade" id="modal-preview-arsip" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" x-text="previewFileName"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0" style="height: 75vh;">
                        <iframe :src="previewUrl" class="w-100 h-100 border-0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function arsipApp() {
            return {
                arsipList: @json($arsipList),
                filterNoSurat: '',
                filterPerihal: '',
                filterTujuan: '',
                filterJenis: '',
                selectedItem: null,
                previewUrl: '',
                previewFileName: 'Pratinjau Dokumen',

                get filteredList() {
                    return this.arsipList.filter(item => {
                        const noSurat = (item.nomor_surat || item.no_pengajuan || '').toLowerCase();
                        const perihal = (item.perihal || '').toLowerCase();
                        const matchNo = !this.filterNoSurat || noSurat.includes(this.filterNoSurat.toLowerCase());
                        const matchPerihal = !this.filterPerihal || perihal.includes(this.filterPerihal.toLowerCase());
                        const matchTujuan = !this.filterTujuan || item.tujuan === this.filterTujuan;
                        const matchJenis = !this.filterJenis || item.jenis_surat === this.filterJenis;
                        return matchNo && matchPerihal && matchTujuan && matchJenis;
                    });
                },

                resetFilters() {
                    this.filterNoSurat = '';
                    this.filterPerihal = '';
                    this.filterTujuan = '';
                    this.filterJenis = '';
                },

                openLacak(item) {
                    this.selectedItem = item;
                    const modalEl = document.getElementById('modal-lacak-arsip');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                previewFile(item, type) {
                    this.previewFileName = (type === 'file2' ? item.file2_name : item.file1_name) || 'Dokumen.pdf';
                    this.previewUrl = `{{ url('transaksi/pengajuan') }}/${item.id}/preview/${type}`;
                    const modalEl = document.getElementById('modal-preview-arsip');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                }
            };
        }
    </script>
</x-layouts.app>
