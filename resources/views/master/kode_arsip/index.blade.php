<x-layouts.app title="Master Kode Arsip" activeMenu="kode_arsip">
    <div x-data="kodeArsipManager">
        <!-- Page Header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Master Data</div>
                        <h2 class="page-title">Kode Arsip</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" @click="openTambah()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                            <span>Tambah Kode Arsip</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Body -->
        <div class="page-body">
            <div class="container-xl">
                <!-- Flash Alert Fallback -->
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

                <!-- Card Tabel Kode Arsip -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Daftar Kode Klasifikasi Arsip</h3>
                        <div class="d-flex align-items-center gap-2" x-show="filterKode.trim() || filterNama.trim() || filterJenis || filterStatus" x-cloak>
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
                                    <th class="w-1">
                                        <button type="button" class="table-sort" :class="sortCol === 'kode_arsip' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('kode_arsip')">
                                            Kode Arsip
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'nama_arsip' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('nama_arsip')">
                                            Nama Arsip
                                        </button>
                                    </th>
                                    <th class="w-1">
                                        <button type="button" class="table-sort" :class="sortCol === 'jenis' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('jenis')">
                                            Jenis
                                        </button>
                                    </th>
                                    <th class="w-1">
                                        <button type="button" class="table-sort" :class="sortCol === 'status' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('status')">
                                            Status
                                        </button>
                                    </th>
                                    <th class="w-1 text-end">Aksi</th>
                                </tr>

                                <!-- Baris Filter Per Kolom -->
                                <tr class="bg-body-tertiary">
                                    <th class="py-2">
                                        <input type="text" 
                                               class="form-control form-control-sm" 
                                               placeholder="Filter Kode..." 
                                               x-model.trim="filterKode">
                                    </th>
                                    <th class="py-2">
                                        <input type="text" 
                                               class="form-control form-control-sm" 
                                               placeholder="Filter Nama Arsip..." 
                                               x-model.trim="filterNama">
                                    </th>
                                    <th class="py-2">
                                        <select class="form-select form-select-sm" x-model="filterJenis">
                                            <option value="">Semua Jenis</option>
                                            <option value="Masuk">Masuk</option>
                                            <option value="Keluar">Keluar</option>
                                        </select>
                                    </th>
                                    <th class="py-2">
                                        <select class="form-select form-select-sm" x-model="filterStatus">
                                            <option value="">Semua Status</option>
                                            <option value="Aktif">Aktif</option>
                                            <option value="Nonaktif">Nonaktif</option>
                                        </select>
                                    </th>
                                    <th class="py-2 text-end">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Baris Kode Arsip (Reaktif via Alpine.js) -->
                                <template x-for="item in filteredKodeArsip" :key="item.kode_arsip">
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary-lt font-monospace fs-4 px-2" x-text="item.kode_arsip"></span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark" x-text="item.nama_arsip"></span>
                                        </td>
                                        <td>
                                            <span class="badge" 
                                                  :class="item.jenis === 'Masuk' ? 'bg-cyan-lt' : 'bg-purple-lt'" 
                                                  x-text="item.jenis">
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge" 
                                                  :class="item.status === 'Aktif' ? 'bg-success-lt' : 'bg-secondary-lt'" 
                                                  x-text="item.status">
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-list flex-nowrap justify-content-end">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-secondary" 
                                                        @click="openEdit(item)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                                    Edit
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        @click="confirmDelete(item)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Pesan Ketika Hasil Filter Kosong -->
                                <tr x-show="filteredKodeArsip.length === 0" x-cloak>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        <div class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                        </div>
                                        Tidak ada data kode arsip yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="m-0 text-secondary small">
                            Menampilkan <strong class="text-dark" x-text="filteredKodeArsip.length"></strong> dari <span x-text="kodeArsipList.length"></span> kode arsip
                        </p>
                        <div class="text-secondary small" x-show="sortCol">
                            Diurutkan berdasarkan: <span class="fw-medium text-dark text-capitalize" x-text="sortCol.replace('_', ' ')"></span> 
                            (<span x-text="sortAsc ? 'A-Z' : 'Z-A'"></span>)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH KODE ARSIP -->
        <div class="modal modal-blur fade" id="modal-tambah-kode-arsip" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kode Arsip</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitTambah()" autocomplete="off">
                        <div class="modal-body">
                            <!-- Alert Error di Dalam Modal -->
                            <div class="alert alert-danger" x-show="tambahErrors.length > 0" x-cloak>
                                <div class="d-flex">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4"/><path d="M12 16v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/></svg>
                                    </div>
                                    <div>
                                        <div class="fw-bold mb-1">Periksa Input:</div>
                                        <ul class="mb-0 ps-3">
                                            <template x-for="(err, idx) in tambahErrors" :key="idx">
                                                <li x-text="err"></li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-kode-arsip">Kode Arsip</label>
                                <input type="text" class="form-control font-monospace" id="add-kode-arsip" x-model.trim="newKode" placeholder="Contoh: 005, 420, 800" required>
                                <small class="form-hint">Nomor kode klasifikasi persuratan resmi.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-nama-arsip">Nama Klasifikasi Arsip</label>
                                <input type="text" class="form-control" id="add-nama-arsip" x-model.trim="newNama" placeholder="Contoh: Undangan Rapat Dinas" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required" for="add-jenis">Jenis Surat</label>
                                    <select class="form-select" id="add-jenis" x-model="newJenis" required>
                                        <option value="Masuk">Masuk</option>
                                        <option value="Keluar">Keluar</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required" for="add-status">Status</label>
                                    <select class="form-select" id="add-status" x-model="newStatus" required>
                                        <option value="Aktif">Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2" :disabled="isSaving">
                                <span class="spinner-border spinner-border-sm" x-show="isSaving" x-cloak></span>
                                <span>Simpan Kode Arsip</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT KODE ARSIP -->
        <div class="modal modal-blur fade" id="modal-edit-kode-arsip" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Kode Arsip</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitEdit()" autocomplete="off">
                        <div class="modal-body">
                            <!-- Alert Error di Dalam Modal -->
                            <div class="alert alert-danger" x-show="editErrors.length > 0" x-cloak>
                                <div class="d-flex">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4"/><path d="M12 16v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/></svg>
                                    </div>
                                    <div>
                                        <div class="fw-bold mb-1">Periksa Input:</div>
                                        <ul class="mb-0 ps-3">
                                            <template x-for="(err, idx) in editErrors" :key="idx">
                                                <li x-text="err"></li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="edit-kode-arsip">Kode Arsip</label>
                                <input type="text" class="form-control font-monospace" id="edit-kode-arsip" :value="editKode" readonly>
                                <small class="form-hint">Kode arsip tidak dapat diubah setelah dibuat.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="edit-nama-arsip">Nama Klasifikasi Arsip</label>
                                <input type="text" class="form-control" id="edit-nama-arsip" x-model.trim="editNama" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required" for="edit-jenis">Jenis Surat</label>
                                    <select class="form-select" id="edit-jenis" x-model="editJenis" required>
                                        <option value="Masuk">Masuk</option>
                                        <option value="Keluar">Keluar</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required" for="edit-status">Status</label>
                                    <select class="form-select" id="edit-status" x-model="editStatus" required>
                                        <option value="Aktif">Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2" :disabled="isSaving">
                                <span class="spinner-border spinner-border-sm" x-show="isSaving" x-cloak></span>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Alpine.js Data Definition -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('kodeArsipManager', () => ({
                kodeArsipList: @json($kodeArsipList),
                sortCol: 'kode_arsip',
                sortAsc: true,
                filterKode: '',
                filterNama: '',
                filterJenis: '',
                filterStatus: '',
                isSaving: false,

                // Tambah Form State
                newKode: '',
                newNama: '',
                newJenis: 'Masuk',
                newStatus: 'Aktif',
                tambahErrors: [],

                // Edit Form State
                editKode: '',
                editNama: '',
                editJenis: 'Masuk',
                editStatus: 'Aktif',
                editErrors: [],

                sortBy(col) {
                    if (this.sortCol === col) {
                        this.sortAsc = !this.sortAsc;
                    } else {
                        this.sortCol = col;
                        this.sortAsc = true;
                    }
                },

                resetFilters() {
                    this.filterKode = '';
                    this.filterNama = '';
                    this.filterJenis = '';
                    this.filterStatus = '';
                },

                get filteredKodeArsip() {
                    const qKode = (this.filterKode || '').trim().toLowerCase();
                    const qNama = (this.filterNama || '').trim().toLowerCase();
                    const qJenis = this.filterJenis;
                    const qStatus = this.filterStatus;

                    let result = this.kodeArsipList.filter(item => {
                        const matchKode = !qKode || (item.kode_arsip || '').toLowerCase().includes(qKode);
                        const matchNama = !qNama || (item.nama_arsip || '').toLowerCase().includes(qNama);
                        const matchJenis = !qJenis || item.jenis === qJenis;
                        const matchStatus = !qStatus || item.status === qStatus;
                        return matchKode && matchNama && matchJenis && matchStatus;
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

                openTambah() {
                    this.tambahErrors = [];
                    this.newKode = '';
                    this.newNama = '';
                    this.newJenis = 'Masuk';
                    this.newStatus = 'Aktif';
                    const modalEl = document.getElementById('modal-tambah-kode-arsip');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                closeModal(modalId) {
                    const modalEl = document.getElementById(modalId);
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) {
                            modal.hide();
                        }
                    }
                },

                async submitTambah() {
                    this.tambahErrors = [];

                    if (!this.newKode.trim()) {
                        this.tambahErrors.push('Kode arsip wajib diisi.');
                    }
                    if (!this.newNama.trim()) {
                        this.tambahErrors.push('Nama klasifikasi arsip wajib diisi.');
                    }

                    if (this.tambahErrors.length > 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Format Input Tidak Sesuai',
                            html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                  this.tambahErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                            confirmButtonColor: '#206bc4'
                        });
                        return; // Modal TETAP TERBUKA
                    }

                    this.isSaving = true;

                    try {
                        const response = await fetch('{{ route('kode_arsip.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                kode_arsip: this.newKode.trim(),
                                nama_arsip: this.newNama.trim(),
                                jenis: this.newJenis,
                                status: this.newStatus
                            })
                        });

                        const resData = await response.json();

                        if (!response.ok) {
                            if (response.status === 422 && resData.errors) {
                                this.tambahErrors = Object.values(resData.errors).flat();
                            } else {
                                this.tambahErrors = [resData.message || 'Terjadi kesalahan sistem saat menyimpan.'];
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Menyimpan Kode Arsip',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.tambahErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil simpan
                        this.kodeArsipList.push(resData.data);
                        this.closeModal('modal-tambah-kode-arsip');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: resData.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Jaringan',
                            text: error.message
                        });
                    } finally {
                        this.isSaving = false;
                    }
                },

                openEdit(item) {
                    this.editErrors = [];
                    this.editKode = item.kode_arsip;
                    this.editNama = item.nama_arsip;
                    this.editJenis = item.jenis;
                    this.editStatus = item.status;
                    const modalEl = document.getElementById('modal-edit-kode-arsip');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitEdit() {
                    this.editErrors = [];

                    if (!this.editNama.trim()) {
                        this.editErrors.push('Nama klasifikasi arsip wajib diisi.');
                    }

                    if (this.editErrors.length > 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Format Input Tidak Sesuai',
                            html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                  this.editErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                            confirmButtonColor: '#206bc4'
                        });
                        return; // Modal TETAP TERBUKA
                    }

                    this.isSaving = true;

                    try {
                        const response = await fetch(`{{ url('master/kode-arsip') }}/${this.editKode}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                nama_arsip: this.editNama.trim(),
                                jenis: this.editJenis,
                                status: this.editStatus
                            })
                        });

                        const resData = await response.json();

                        if (!response.ok) {
                            if (response.status === 422 && resData.errors) {
                                this.editErrors = Object.values(resData.errors).flat();
                            } else {
                                this.editErrors = [resData.message || 'Terjadi kesalahan saat memperbarui data.'];
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Memperbarui Kode Arsip',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.editErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil perbarui
                        const idx = this.kodeArsipList.findIndex(k => k.kode_arsip === this.editKode);
                        if (idx !== -1) {
                            this.kodeArsipList[idx] = resData.data;
                        }

                        this.closeModal('modal-edit-kode-arsip');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: resData.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Jaringan',
                            text: error.message
                        });
                    } finally {
                        this.isSaving = false;
                    }
                },

                confirmDelete(item) {
                    Swal.fire({
                        title: 'Hapus Kode Arsip?',
                        html: `Kode arsip <b>${item.kode_arsip} - ${item.nama_arsip}</b> akan dihapus secara permanen dari database.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            try {
                                const response = await fetch(`{{ url('master/kode-arsip') }}/${item.kode_arsip}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                });

                                const resData = await response.json();

                                if (response.ok) {
                                    this.kodeArsipList = this.kodeArsipList.filter(k => k.kode_arsip !== item.kode_arsip);
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil Dihapus!',
                                        text: resData.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal Menghapus',
                                        text: resData.message || 'Terjadi kesalahan sistem.'
                                    });
                                }
                            } catch (error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Kesalahan Jaringan',
                                    text: error.message
                                });
                            }
                        }
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
