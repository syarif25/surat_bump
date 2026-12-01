<x-layouts.app title="Master Pengguna" activeMenu="pengguna">
    <div x-data="penggunaManager">
        <!-- Page Header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Master Data</div>
                        <h2 class="page-title">Pengguna</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" @click="openTambah()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                            <span>Tambah Pengguna</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Body -->
        <div class="page-body">
            <div class="container-xl">
                <!-- Flash Alert Fallback (for non-AJAX requests) -->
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

                <!-- Card Tabel Pengguna -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Daftar Pengguna Sistem</h3>
                        <div class="d-flex align-items-center gap-2" x-show="filterId.trim() || filterUsername.trim() || filterLevel" x-cloak>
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
                                        <button type="button" class="table-sort" :class="sortCol === 'id_pengguna' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('id_pengguna')">
                                            ID Pengguna
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'username' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('username')">
                                            Username
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'level' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('level')">
                                            Jabatan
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
                                               placeholder="Filter Username..." 
                                               x-model.trim="filterUsername">
                                    </th>
                                    <th class="py-2">
                                        <select class="form-select form-select-sm" x-model="filterLevel">
                                            <option value="">Semua Jabatan</option>
                                            <template x-for="j in jabatanList" :key="'filter-' + j.id_jabatan">
                                                <option :value="j.nama_jabatan" x-text="j.nama_jabatan"></option>
                                            </template>
                                        </select>
                                    </th>
                                    <th class="py-2 text-end">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Baris Pengguna (Reaktif via Alpine.js) -->
                                <template x-for="user in filteredUsers" :key="user.id_pengguna">
                                    <tr>
                                        <td>
                                            <span class="text-secondary font-monospace" x-text="user.id_pengguna"></span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark" x-text="user.username"></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-blue-lt" x-text="user.level"></span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-list flex-nowrap justify-content-end">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-secondary" 
                                                        @click="openEdit(user)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                                    Edit
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        @click="confirmDelete(user)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Pesan Ketika Hasil Filter Kosong -->
                                <tr x-show="filteredUsers.length === 0" x-cloak>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        <div class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                        </div>
                                        Tidak ada data pengguna yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="m-0 text-secondary small">
                            Menampilkan <strong class="text-dark" x-text="filteredUsers.length"></strong> dari <span x-text="users.length"></span> pengguna
                        </p>
                        <div class="text-secondary small" x-show="sortCol">
                            Diurutkan berdasarkan: <span class="fw-medium text-dark text-capitalize" x-text="sortCol.replace('_', ' ')"></span> 
                            (<span x-text="sortAsc ? 'A-Z' : 'Z-A'"></span>)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH PENGGUNA -->
        <div class="modal modal-blur fade" id="modal-tambah-pengguna" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pengguna Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitTambah()" autocomplete="off">
                        <div class="modal-body" x-data="{ showNewPass: false }">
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
                                <label class="form-label" for="add-id-pengguna">ID Pengguna</label>
                                <input type="text" class="form-control font-monospace" id="add-id-pengguna" x-model="nextId" readonly>
                                <small class="form-hint">ID dibuat secara berurutan otomatis oleh sistem.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-username">Username</label>
                                <input type="text" class="form-control" id="add-username" x-model.trim="newUsername" placeholder="Contoh: staf_keuangan" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-password">Password</label>
                                <div class="input-group input-group-flat">
                                    <input :type="showNewPass ? 'text' : 'password'" class="form-control" id="add-password" x-model="newPassword" placeholder="Minimal 4 karakter" required>
                                    <span class="input-group-text">
                                        <a href="javascript:void(0)" class="link-secondary" @click="showNewPass = !showNewPass" title="Lihat password">
                                            <svg x-show="!showNewPass" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                                            <svg x-show="showNewPass" x-cloak xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>
                                        </a>
                                    </span>
                                </div>
                                <small class="form-hint">Gunakan minimal 4 karakter kombinasi huruf atau angka.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-level">Jabatan</label>
                                <select class="form-select" id="add-level" x-model="newIdJabatan" required>
                                    <option value="" disabled>-- Pilih Jabatan --</option>
                                    <template x-for="j in jabatanList" :key="'add-' + j.id_jabatan">
                                        <option :value="j.id_jabatan" x-text="j.nama_jabatan"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2" :disabled="isSaving">
                                <span class="spinner-border spinner-border-sm" x-show="isSaving" x-cloak></span>
                                <span>Simpan Pengguna</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT PENGGUNA -->
        <div class="modal modal-blur fade" id="modal-edit-pengguna" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Data Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitEdit()" autocomplete="off">
                        <div class="modal-body" x-data="{ showEditPass: false }">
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
                                <label class="form-label" for="edit-id-pengguna">ID Pengguna</label>
                                <input type="text" class="form-control font-monospace" id="edit-id-pengguna" :value="editId" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="edit-username">Username</label>
                                <input type="text" class="form-control" id="edit-username" x-model.trim="editUsername" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="edit-password">Password Baru</label>
                                <div class="input-group input-group-flat">
                                    <input :type="showEditPass ? 'text' : 'password'" class="form-control" id="edit-password" x-model="editPassword" placeholder="Kosongkan jika tidak ingin mengubah password">
                                    <span class="input-group-text">
                                        <a href="javascript:void(0)" class="link-secondary" @click="showEditPass = !showEditPass" title="Lihat password">
                                            <svg x-show="!showEditPass" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                                            <svg x-show="showEditPass" x-cloak xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>
                                        </a>
                                    </span>
                                </div>
                                <small class="form-hint">Biarkan kosong jika tidak ingin mengubah password lama.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="edit-level">Jabatan</label>
                                <select class="form-select" id="edit-level" x-model="editIdJabatan" required>
                                    <option value="" disabled>-- Pilih Jabatan --</option>
                                    <template x-for="j in jabatanList" :key="'edit-' + j.id_jabatan">
                                        <option :value="j.id_jabatan" x-text="j.nama_jabatan"></option>
                                    </template>
                                </select>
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
            Alpine.data('penggunaManager', () => ({
                users: @json($users ?? $penggunaList ?? []),
                jabatanList: @json($jabatanList ?? []),
                nextId: '{{ $nextId }}',
                sortCol: 'id_pengguna',
                sortAsc: true,
                filterId: '',
                filterUsername: '',
                filterLevel: '',
                isSaving: false,

                // Form Tambah State
                newUsername: '',
                newPassword: '',
                newIdJabatan: '',
                tambahErrors: [],

                // Form Edit State
                editId: '',
                editUsername: '',
                editPassword: '',
                editIdJabatan: '',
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
                    this.filterId = '';
                    this.filterUsername = '';
                    this.filterLevel = '';
                },

                get filteredUsers() {
                    const qId = (this.filterId || '').trim().toLowerCase();
                    const qUser = (this.filterUsername || '').trim().toLowerCase();
                    const qLevel = this.filterLevel;

                    let result = this.users.filter(u => {
                        const matchId = !qId || (u.id_pengguna || '').toLowerCase().includes(qId);
                        const matchUser = !qUser || (u.username || '').toLowerCase().includes(qUser);
                        const matchLevel = !qLevel || u.level === qLevel;
                        return matchId && matchUser && matchLevel;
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
                    this.newUsername = '';
                    this.newPassword = '';
                    this.newIdJabatan = this.jabatanList.length > 0 ? this.jabatanList[0].id_jabatan : '';
                    const modalEl = document.getElementById('modal-tambah-pengguna');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                openEdit(user) {
                    this.editErrors = [];
                    this.editId = user.id_pengguna;
                    this.editUsername = user.username;
                    this.editPassword = ''; // Kosongkan agar opsional jika tidak ingin mengganti password lama
                    this.editIdJabatan = user.id_jabatan || (this.jabatanList.find(j => j.nama_jabatan === user.level)?.id_jabatan || '');
                    const modalEl = document.getElementById('modal-edit-pengguna');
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

                    // Client-Side Pre-Validation
                    if (!this.newUsername.trim()) {
                        this.tambahErrors.push('Username wajib diisi.');
                    }
                    if (!this.newPassword || this.newPassword.length < 4) {
                        this.tambahErrors.push('Password minimal terdiri dari 4 karakter.');
                    }
                    if (!this.newIdJabatan) {
                        this.tambahErrors.push('Jabatan wajib dipilih.');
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
                        const response = await fetch('{{ route('pengguna.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id_pengguna: this.nextId,
                                username: this.newUsername.trim(),
                                password: this.newPassword,
                                id_jabatan: this.newIdJabatan
                            })
                        });

                        const resData = await response.json();

                        if (!response.ok) {
                            // Validation Error dari Laravel FormRequest (422)
                            if (response.status === 422 && resData.errors) {
                                this.tambahErrors = Object.values(resData.errors).flat();
                            } else {
                                this.tambahErrors = [resData.message || 'Terjadi kesalahan sistem.'];
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Menyimpan Data',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.tambahErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil simpan
                        this.users.push(resData.data);
                        this.nextId = resData.nextId;
                        
                        this.closeModal('modal-tambah-pengguna');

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

                async submitEdit() {
                    this.editErrors = [];

                    // Client-Side Pre-Validation
                    if (!this.editUsername.trim()) {
                        this.editErrors.push('Username wajib diisi.');
                    }
                    if (this.editPassword && this.editPassword.length < 4) {
                        this.editErrors.push('Password minimal terdiri dari 4 karakter.');
                    }
                    if (!this.editIdJabatan) {
                        this.editErrors.push('Jabatan wajib dipilih.');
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
                        const response = await fetch(`{{ url('master/pengguna') }}/${this.editId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                username: this.editUsername.trim(),
                                password: this.editPassword || null,
                                id_jabatan: this.editIdJabatan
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
                                title: 'Gagal Memperbarui Data',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.editErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil perbarui
                        const idx = this.users.findIndex(u => u.id_pengguna === this.editId);
                        if (idx !== -1) {
                            this.users[idx] = resData.data;
                        }

                        this.closeModal('modal-edit-pengguna');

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

                confirmDelete(user) {
                    Swal.fire({
                        title: 'Hapus Pengguna?',
                        html: `Pengguna <b>${user.username}</b> (<span class="font-monospace">${user.id_pengguna}</span>) akan dihapus secara permanen dari database.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            try {
                                const response = await fetch(`{{ url('master/pengguna') }}/${user.id_pengguna}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                });

                                const resData = await response.json();

                                if (response.ok) {
                                    this.users = this.users.filter(u => u.id_pengguna !== user.id_pengguna);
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
