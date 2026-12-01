<x-layouts.app title="Master Lembaga" activeMenu="lembaga">
    <div x-data="lembagaManager">
        <!-- Page Header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Master Data</div>
                        <h2 class="page-title">Lembaga</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" @click="openTambah()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                            <span>Tambah Lembaga</span>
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

                <!-- Card Tabel Lembaga -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Daftar Lembaga / Instansi</h3>
                        <div class="d-flex align-items-center gap-2" x-show="filterId.trim() || filterNama.trim() || filterBidang" x-cloak>
                            <!-- <span class="badge bg-blue-lt">Filter Aktif</span> -->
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
                                        <button type="button" class="table-sort" :class="sortCol === 'id_lembaga' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('id_lembaga')">
                                            ID Lembaga
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'nama_lembaga' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('nama_lembaga')">
                                            Nama Lembaga
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'bidang' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('bidang')">
                                            Bidang
                                        </button>
                                    </th>
                                    <th class="w-1 text-end">Aksi</th>
                                </tr>

                                <!-- Baris Filter Per Kolom -->
                                <tr class="bg-body-tertiary">
                                    <th class="py-2">
                                        <input type="text" 
                                               class="form-control form-control-sm" 
                                               placeholder="Filter ID..." 
                                               x-model.trim="filterId">
                                    </th>
                                    <th class="py-2">
                                        <input type="text" 
                                               class="form-control form-control-sm" 
                                               placeholder="Filter Nama Lembaga..." 
                                               x-model.trim="filterNama">
                                    </th>
                                    <th class="py-2">
                                        <select class="form-select form-select-sm" x-model="filterBidang">
                                            <option value="">Semua Bidang</option>
                                            <template x-for="b in uniqueBidangList" :key="b">
                                                <option :value="b" x-text="b"></option>
                                            </template>
                                        </select>
                                    </th>
                                    <th class="py-2 text-end">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Baris Lembaga (Reaktif via Alpine.js) -->
                                <template x-for="item in filteredLembaga" :key="item.id_lembaga">
                                    <tr>
                                        <td>
                                            <span class="text-secondary font-monospace" x-text="item.id_lembaga"></span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark" x-text="item.nama_lembaga"></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-azure-lt" x-text="item.bidang"></span>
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
                                <tr x-show="filteredLembaga.length === 0" x-cloak>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        <div class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                        </div>
                                        Tidak ada data lembaga yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="m-0 text-secondary small">
                            Menampilkan <strong class="text-dark" x-text="filteredLembaga.length"></strong> dari <span x-text="lembagaList.length"></span> lembaga
                        </p>
                        <div class="text-secondary small" x-show="sortCol">
                            Diurutkan berdasarkan: <span class="fw-medium text-dark text-capitalize" x-text="sortCol.replace('_', ' ')"></span> 
                            (<span x-text="sortAsc ? 'A-Z' : 'Z-A'"></span>)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH LEMBAGA -->
        <div class="modal modal-blur fade" id="modal-tambah-lembaga" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Lembaga</h5>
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
                                <label class="form-label" for="add-id-lembaga">ID Lembaga</label>
                                <input type="text" class="form-control font-monospace" id="add-id-lembaga" x-model="nextId" readonly>
                                <small class="form-hint">ID dibuat otomatis berurutan oleh sistem.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-nama-lembaga">Nama Lembaga</label>
                                <input type="text" class="form-control" id="add-nama-lembaga" x-model.trim="newNama" placeholder="Contoh: Bidang Usaha" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-bidang">Bidang</label>
                                <input type="text" class="form-control" id="add-bidang" x-model.trim="newBidang" list="datalist-bidang-tambah" placeholder="Contoh: Bidang Usaha" required>
                                <datalist id="datalist-bidang-tambah">
                                    <template x-for="b in uniqueBidangList" :key="'add-' + b">
                                        <option :value="b"></option>
                                    </template>
                                </datalist>
                                <small class="form-hint">Pilih dari rekomendasi bidang yang ada atau ketik nama bidang baru.</small>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2" :disabled="isSaving">
                                <span class="spinner-border spinner-border-sm" x-show="isSaving" x-cloak></span>
                                <span>Simpan Lembaga</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT LEMBAGA -->
        <div class="modal modal-blur fade" id="modal-edit-lembaga" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Lembaga</h5>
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
                                <label class="form-label" for="edit-id-lembaga">ID Lembaga</label>
                                <input type="text" class="form-control font-monospace" id="edit-id-lembaga" :value="editId" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="edit-nama-lembaga">Nama Lembaga</label>
                                <input type="text" class="form-control" id="edit-nama-lembaga" x-model.trim="editNama" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="edit-bidang">Bidang</label>
                                <input type="text" class="form-control" id="edit-bidang" x-model.trim="editBidang" list="datalist-bidang-edit" required>
                                <datalist id="datalist-bidang-edit">
                                    <template x-for="b in uniqueBidangList" :key="'edit-' + b">
                                        <option :value="b"></option>
                                    </template>
                                </datalist>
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
            Alpine.data('lembagaManager', () => ({
                lembagaList: @json($lembagaList),
                nextId: '{{ $nextId }}',
                sortCol: 'id_lembaga',
                sortAsc: true,
                filterId: '',
                filterNama: '',
                filterBidang: '',
                isSaving: false,

                // Tambah Form State
                newNama: '',
                newBidang: '',
                tambahErrors: [],

                // Edit Form State
                editId: '',
                editNama: '',
                editBidang: '',
                editErrors: [],

                get uniqueBidangList() {
                    const set = new Set();
                    this.lembagaList.forEach(item => {
                        if (item.bidang && item.bidang.trim()) {
                            set.add(item.bidang.trim());
                        }
                    });
                    return Array.from(set).sort();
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
                    this.filterId = '';
                    this.filterNama = '';
                    this.filterBidang = '';
                },

                get filteredLembaga() {
                    const qId = (this.filterId || '').trim().toLowerCase();
                    const qNama = (this.filterNama || '').trim().toLowerCase();
                    const qBidang = this.filterBidang;

                    let result = this.lembagaList.filter(item => {
                        const matchId = !qId || (item.id_lembaga || '').toLowerCase().includes(qId);
                        const matchNama = !qNama || (item.nama_lembaga || '').toLowerCase().includes(qNama);
                        const matchBidang = !qBidang || item.bidang === qBidang;
                        return matchId && matchNama && matchBidang;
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
                    this.newNama = '';
                    this.newBidang = '';
                    const modalEl = document.getElementById('modal-tambah-lembaga');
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

                    if (!this.newNama.trim()) {
                        this.tambahErrors.push('Nama lembaga wajib diisi.');
                    }
                    if (!this.newBidang.trim()) {
                        this.tambahErrors.push('Bidang lembaga wajib diisi.');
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
                        const response = await fetch('{{ route('lembaga.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id_lembaga: this.nextId,
                                nama_lembaga: this.newNama.trim(),
                                bidang: this.newBidang.trim()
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
                                title: 'Gagal Menyimpan Lembaga',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.tambahErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil simpan
                        this.lembagaList.push(resData.data);
                        this.nextId = resData.nextId;
                        this.closeModal('modal-tambah-lembaga');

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
                    this.editId = item.id_lembaga;
                    this.editNama = item.nama_lembaga;
                    this.editBidang = item.bidang;
                    const modalEl = document.getElementById('modal-edit-lembaga');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitEdit() {
                    this.editErrors = [];

                    if (!this.editNama.trim()) {
                        this.editErrors.push('Nama lembaga wajib diisi.');
                    }
                    if (!this.editBidang.trim()) {
                        this.editErrors.push('Bidang lembaga wajib diisi.');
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
                        const response = await fetch(`{{ url('master/lembaga') }}/${this.editId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                nama_lembaga: this.editNama.trim(),
                                bidang: this.editBidang.trim()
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
                                title: 'Gagal Memperbarui Lembaga',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.editErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil perbarui
                        const idx = this.lembagaList.findIndex(l => l.id_lembaga === this.editId);
                        if (idx !== -1) {
                            this.lembagaList[idx] = resData.data;
                        }

                        this.closeModal('modal-edit-lembaga');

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
                        title: 'Hapus Lembaga?',
                        html: `Lembaga <b>${item.nama_lembaga}</b> (<span class="font-monospace">${item.id_lembaga}</span>) akan dihapus secara permanen dari database.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            try {
                                const response = await fetch(`{{ url('master/lembaga') }}/${item.id_lembaga}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                });

                                const resData = await response.json();

                                if (response.ok) {
                                    this.lembagaList = this.lembagaList.filter(l => l.id_lembaga !== item.id_lembaga);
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
