<x-layouts.app title="Master Jenis Surat" activeMenu="jenis_surat">
    <div x-data="jenisSuratManager">
        <!-- Page Header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Master Data</div>
                        <h2 class="page-title">Jenis Surat</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" @click="openTambah()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                            <span>Tambah Jenis Surat</span>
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

                <!-- Card Tabel Jenis Surat -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Daftar Jenis Dokumen Surat</h3>
                        <div class="d-flex align-items-center gap-2" x-show="filterKode.trim() || filterJenis.trim()" x-cloak>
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
                                        <button type="button" class="table-sort" :class="sortCol === 'kode_jenis_surat' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('kode_jenis_surat')">
                                            Kode Jenis Surat
                                        </button>
                                    </th>
                                    <th>
                                        <button type="button" class="table-sort" :class="sortCol === 'jenis_surat' ? (sortAsc ? 'asc' : 'desc') : ''" @click="sortBy('jenis_surat')">
                                            Jenis Surat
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
                                               placeholder="Filter Jenis Surat..." 
                                               x-model.trim="filterJenis">
                                    </th>
                                    <th class="py-2 text-end">
                                        <span class="text-secondary small">&nbsp;</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Baris Jenis Surat (Reaktif via Alpine.js) -->
                                <template x-for="item in filteredJenisSurat" :key="item.kode_jenis_surat">
                                    <tr>
                                        <td>
                                            <span class="badge bg-azure-lt font-monospace fs-4 px-2" x-text="item.kode_jenis_surat"></span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark" x-text="item.jenis_surat"></span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-list flex-nowrap justify-content-end">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-secondary" 
                                                        title="Edit Jenis Surat" 
                                                        @click="openEdit(item)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                                    <span>Edit</span>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        title="Hapus Jenis Surat" 
                                                        @click="confirmDelete(item)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Baris Jika Data Kosong / Filter Tidak Cocok -->
                                <tr x-show="filteredJenisSurat.length === 0" x-cloak>
                                    <td colspan="3" class="text-center py-4 text-secondary">
                                        <div class="empty">
                                            <div class="empty-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 14l6 0"/></svg>
                                            </div>
                                            <p class="empty-title">Tidak ada jenis surat yang cocok</p>
                                            <p class="empty-subtitle text-secondary">
                                                Silakan periksa kembali kata kunci pencarian Anda atau reset filter.
                                            </p>
                                            <div class="empty-action" x-show="filterKode || filterJenis">
                                                <button type="button" class="btn btn-secondary" @click="resetFilters()">
                                                    Bersihkan Filter
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Card Footer: Total Data Counter & Info Sort -->
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="m-0 text-secondary small">
                            Menampilkan <strong class="text-dark" x-text="filteredJenisSurat.length"></strong> dari <span x-text="jenisSuratList.length"></span> jenis surat
                        </p>
                        <div class="text-secondary small" x-show="sortCol">
                            Diurutkan berdasarkan: <span class="fw-medium text-dark text-capitalize" x-text="sortCol.replace('_', ' ')"></span> 
                            (<span x-text="sortAsc ? 'A-Z' : 'Z-A'"></span>)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH JENIS SURAT -->
        <div class="modal modal-blur fade" id="modal-tambah-jenis-surat" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Jenis Surat</h5>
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
                                <label class="form-label" for="add-kode-jenis-surat">Kode Jenis Surat</label>
                                <input type="text" class="form-control font-monospace" id="add-kode-jenis-surat" x-model="nextKode" readonly>
                                <small class="form-hint">Kode dibuat secara berurutan otomatis oleh sistem (contoh: KD01, KD02, dst).</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="add-jenis-surat">Nama Jenis Surat</label>
                                <input type="text" class="form-control" id="add-jenis-surat" x-model.trim="newNama" placeholder="Contoh: Permohonan Rekomendasi" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2" :disabled="isSaving">
                                <span class="spinner-border spinner-border-sm" x-show="isSaving" x-cloak></span>
                                <span>Simpan Jenis Surat</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT JENIS SURAT -->
        <div class="modal modal-blur fade" id="modal-edit-jenis-surat" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Jenis Surat</h5>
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
                                <label class="form-label" for="edit-kode-jenis-surat">Kode Jenis Surat</label>
                                <input type="text" class="form-control font-monospace" id="edit-kode-jenis-surat" :value="editKode" readonly>
                                <small class="form-hint">Kode jenis surat tidak dapat diubah setelah dibuat.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required" for="edit-jenis-surat">Nama Jenis Surat</label>
                                <input type="text" class="form-control" id="edit-jenis-surat" x-model.trim="editNama" required>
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
            Alpine.data('jenisSuratManager', () => ({
                jenisSuratList: @json($jenisSuratList),
                nextKode: '{{ $nextKode }}',
                sortCol: 'kode_jenis_surat',
                sortAsc: true,
                filterKode: '',
                filterJenis: '',
                isSaving: false,

                // Tambah Form State
                newNama: '',
                tambahErrors: [],

                // Edit Form State
                editKode: '',
                editNama: '',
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
                    this.filterJenis = '';
                },

                get filteredJenisSurat() {
                    const qKode = (this.filterKode || '').trim().toLowerCase();
                    const qJenis = (this.filterJenis || '').trim().toLowerCase();

                    let result = this.jenisSuratList.filter(item => {
                        const matchKode = !qKode || (item.kode_jenis_surat || '').toLowerCase().includes(qKode);
                        const matchJenis = !qJenis || (item.jenis_surat || '').toLowerCase().includes(qJenis);
                        return matchKode && matchJenis;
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
                    const modalEl = document.getElementById('modal-tambah-jenis-surat');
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
                        this.tambahErrors.push('Nama jenis surat wajib diisi.');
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
                        const response = await fetch('{{ route('jenis_surat.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                kode_jenis_surat: this.nextKode,
                                jenis_surat: this.newNama.trim()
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
                                title: 'Gagal Menyimpan Jenis Surat',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.tambahErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil simpan
                        this.jenisSuratList.push(resData.data);
                        if (resData.nextKode) {
                            this.nextKode = resData.nextKode;
                        }
                        this.closeModal('modal-tambah-jenis-surat');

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
                    this.editKode = item.kode_jenis_surat;
                    this.editNama = item.jenis_surat;
                    const modalEl = document.getElementById('modal-edit-jenis-surat');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitEdit() {
                    this.editErrors = [];

                    if (!this.editNama.trim()) {
                        this.editErrors.push('Nama jenis surat wajib diisi.');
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
                        const response = await fetch(`{{ url('master/jenis-surat') }}/${this.editKode}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                jenis_surat: this.editNama.trim()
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
                                title: 'Gagal Memperbarui Jenis Surat',
                                html: '<ul style="text-align: left; margin: 0; padding-left: 1.2rem;">' + 
                                      this.editErrors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                                confirmButtonColor: '#d63939'
                            });
                            return; // Modal TETAP TERBUKA
                        }

                        // Berhasil perbarui
                        const idx = this.jenisSuratList.findIndex(j => j.kode_jenis_surat === this.editKode);
                        if (idx !== -1) {
                            this.jenisSuratList[idx] = resData.data;
                        }

                        this.closeModal('modal-edit-jenis-surat');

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
                        title: 'Hapus Jenis Surat?',
                        html: `Jenis surat <b>${item.kode_jenis_surat} - ${item.jenis_surat}</b> akan dihapus secara permanen dari database.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            try {
                                const response = await fetch(`{{ url('master/jenis-surat') }}/${item.kode_jenis_surat}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                });

                                const resData = await response.json();

                                if (response.ok) {
                                    this.jenisSuratList = this.jenisSuratList.filter(j => j.kode_jenis_surat !== item.kode_jenis_surat);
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
