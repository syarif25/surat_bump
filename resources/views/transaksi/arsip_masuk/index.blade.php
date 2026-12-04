<x-layouts.app title="Arsip Surat Masuk" activeMenu="arsip-masuk">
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
    </style>

    <div x-data="arsipSuratMasukApp()" class="container-xl">
        <!-- PAGE HEADER -->
        <div class="page-header d-print-none mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">Persuratan &amp; Transaksi</div>
                    <h2 class="page-title">Arsip Surat Masuk</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <button type="button" class="btn btn-primary" @click="openCreate()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                        Tambah Surat Masuk
                    </button>
                </div>
            </div>
        </div>

        <!-- CARD DAFTAR ARSIP SURAT MASUK -->
        <div class="card shadow-sm">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h3 class="card-title fw-bold mb-0">Daftar Arsip Surat Masuk</h3>
                    <p class="text-secondary small mb-0">Catatan dan arsip berkas surat masuk dari pihak eksternal maupun internal.</p>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm" @click="resetFilters()">
                    Reset Filter
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table table-hover">
                    <thead>
                        <tr>
                            <th class="w-1 text-center">NO</th>
                            <th>PENGIRIM</th>
                            <th>JENIS SURAT</th>
                            <th>PERIHAL</th>
                            <th class="text-center">SIFAT</th>
                            <th class="text-center">FILE</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                        <tr class="bg-light">
                            <th></th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Filter Pengirim..." x-model="filters.pengirim" @input="currentPage = 1">
                            </th>
                            <th class="py-2">
                                <select class="form-select form-select-sm" x-model="filters.jenis" @change="currentPage = 1">
                                    <option value="">Semua Jenis</option>
                                    @foreach($jenisSuratList as $j)
                                        <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Filter Perihal..." x-model="filters.perihal" @input="currentPage = 1">
                            </th>
                            <th class="py-2">
                                <select class="form-select form-select-sm" x-model="filters.sifat" @change="currentPage = 1">
                                    <option value="">Semua Sifat</option>
                                    <option value="Biasa">Biasa</option>
                                    <option value="Rahasia">Rahasia</option>
                                </select>
                            </th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="paginatedList.length === 0">
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    Belum ada data arsip surat masuk.
                                </td>
                            </tr>
                        </template>
                        <template x-for="(item, index) in paginatedList" :key="item.id">
                            <tr>
                                <td class="text-center text-secondary" x-text="(currentPage - 1) * perPage + index + 1"></td>
                                <td class="fw-semibold text-dark" x-text="item.pengirim"></td>
                                <td>
                                    <span class="badge bg-azure-lt" x-text="item.jenis_surat"></span>
                                </td>
                                <td class="text-dark" x-text="item.perihal"></td>
                                <td class="text-center">
                                    <span class="badge fw-bold"
                                          :class="item.sifat === 'Rahasia' ? 'bg-danger-lt text-danger' : 'bg-secondary-lt text-secondary'"
                                          x-text="item.sifat">
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <button type="button" class="btn-action-box" @click="openPreview(item)" title="Lihat File Surat">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/></svg>
                                        <span class="mt-1">FILE</span>
                                    </button>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-outline-warning btn-icon btn-sm" @click="openEdit(item)" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-icon btn-sm" @click="confirmDelete(item)" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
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
                    <span class="text-secondary small">entries &bull; Menampilkan <strong class="text-dark" x-text="paginatedList.length"></strong> dari <span x-text="filteredList.length"></span> data</span>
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

        <!-- MODAL FORM SURAT MASUK (TAMBAH / EDIT) -->
        <div class="modal modal-blur fade" id="modal-form-surat-masuk" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold" x-text="editId ? 'Edit Arsip Surat Masuk' : 'Tambah Arsip Surat Masuk'"></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitForm($event)" autocomplete="off">
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required" for="sm-pengirim">Pengirim</label>
                                    <input type="text" class="form-control" id="sm-pengirim" name="pengirim" x-model="form.pengirim" placeholder="Contoh: Sekretariat Yayasan" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required" for="sm-jenis">Jenis Surat</label>
                                    <select class="form-select" id="sm-jenis" name="jenis_surat" x-model="form.jenis_surat" required>
                                        <option value="">-- Pilih Jenis Surat --</option>
                                        @foreach($jenisSuratList as $j)
                                            <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label required" for="sm-perihal">Perihal</label>
                                    <input type="text" class="form-control" id="sm-perihal" name="perihal" x-model="form.perihal" placeholder="Contoh: Undangan Rapat Koordinasi" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required" for="sm-sifat">Sifat Surat</label>
                                    <select class="form-select" id="sm-sifat" name="sifat" x-model="form.sifat" required>
                                        <option value="Biasa">Biasa</option>
                                        <option value="Rahasia">Rahasia</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" :class="editId ? '' : 'required'" for="sm-file">
                                        File Surat (PDF) <span class="text-secondary small" x-show="editId">(Opsional jika tidak diganti)</span>
                                    </label>
                                    <input type="file" class="form-control" id="sm-file" name="file" accept=".pdf,application/pdf" :required="!editId">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary fw-bold" :disabled="isSubmitting">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL PREVIEW PDF -->
        <div class="modal modal-blur fade" id="modal-preview-surat-masuk" tabindex="-1" role="dialog" aria-hidden="true">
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
        function arsipSuratMasukApp() {
            return {
                items: @json($items),
                filters: { pengirim: '', jenis: '', perihal: '', sifat: '' },
                perPage: 10,
                currentPage: 1,
                editId: null,
                form: { pengirim: '', jenis_surat: '', perihal: '', sifat: 'Biasa' },
                isSubmitting: false,
                previewUrl: '',
                previewFileName: 'Pratinjau Dokumen',

                get filteredList() {
                    return this.items.filter(item => {
                        const matchPengirim = !this.filters.pengirim || (item.pengirim || '').toLowerCase().includes(this.filters.pengirim.toLowerCase());
                        const matchJenis = !this.filters.jenis || item.jenis_surat === this.filters.jenis;
                        const matchPerihal = !this.filters.perihal || (item.perihal || '').toLowerCase().includes(this.filters.perihal.toLowerCase());
                        const matchSifat = !this.filters.sifat || item.sifat === this.filters.sifat;
                        return matchPengirim && matchJenis && matchPerihal && matchSifat;
                    });
                },

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredList.length / this.perPage));
                },

                get paginatedList() {
                    if (this.currentPage > this.totalPages) this.currentPage = this.totalPages;
                    const start = (this.currentPage - 1) * this.perPage;
                    return this.filteredList.slice(start, start + this.perPage);
                },

                resetFilters() {
                    this.filters = { pengirim: '', jenis: '', perihal: '', sifat: '' };
                    this.currentPage = 1;
                },

                openCreate() {
                    this.editId = null;
                    this.form = { pengirim: '', jenis_surat: '', perihal: '', sifat: 'Biasa' };
                    const fileInput = document.getElementById('sm-file');
                    if (fileInput) fileInput.value = '';
                    const modalEl = document.getElementById('modal-form-surat-masuk');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                openEdit(item) {
                    this.editId = item.id;
                    this.form = {
                        pengirim: item.pengirim || '',
                        jenis_surat: item.jenis_surat || '',
                        perihal: item.perihal || '',
                        sifat: item.sifat || 'Biasa',
                    };
                    const fileInput = document.getElementById('sm-file');
                    if (fileInput) fileInput.value = '';
                    const modalEl = document.getElementById('modal-form-surat-masuk');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitForm(e) {
                    const form = e.target;
                    const formData = new FormData(form);
                    const url = this.editId
                        ? `{{ url('transaksi/arsip-surat-masuk') }}/${this.editId}`
                        : `{{ url('transaksi/arsip-surat-masuk') }}`;
                    if (this.editId) {
                        formData.append('_method', 'PUT');
                    }

                    this.isSubmitting = true;
                    try {
                        const response = await fetch(url, {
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

                        if (this.editId) {
                            const idx = this.items.findIndex(i => i.id === this.editId);
                            if (idx !== -1 && resData.data) this.items[idx] = resData.data;
                        } else if (resData.data) {
                            this.items.unshift(resData.data);
                        }

                        const modalEl = document.getElementById('modal-form-surat-masuk');
                        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        }
                        form.reset();

                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: resData.message, timer: 1800, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                async confirmDelete(item) {
                    const result = await Swal.fire({
                        icon: 'warning',
                        title: 'Hapus Arsip Surat Masuk?',
                        text: `Surat dari "${item.pengirim}" (${item.perihal}) akan dihapus permanen.`,
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonText: 'Batal',
                        confirmButtonText: 'Ya, Hapus!'
                    });

                    if (!result.isConfirmed) return;

                    try {
                        const response = await fetch(`{{ url('transaksi/arsip-surat-masuk') }}/${item.id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });

                        const resData = await response.json();
                        if (!response.ok) {
                            Swal.fire({ icon: 'error', title: 'Gagal Menghapus', text: resData.message || 'Terjadi kesalahan.' });
                            return;
                        }

                        this.items = this.items.filter(i => i.id !== item.id);
                        Swal.fire({ icon: 'success', title: 'Terhapus!', text: resData.message, timer: 1800, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    }
                },

                openPreview(item) {
                    this.previewFileName = item.file_name || 'Dokumen.pdf';
                    this.previewUrl = `{{ url('transaksi/arsip-surat-masuk') }}/${item.id}/preview?v=${Date.now()}`;
                    const modalEl = document.getElementById('modal-preview-surat-masuk');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                }
            };
        }
    </script>
</x-layouts.app>
