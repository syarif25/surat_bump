<x-layouts.app title="Manajemen Pengajuan" activeMenu="manajemen-pengajuan">
    <div x-data="manajemenPengajuanApp()" class="container-xl">
        <!-- PAGE HEADER -->
        <div class="page-header d-print-none mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">Master Data</div>
                    <h2 class="page-title">Manajemen Pengajuan</h2>
                </div>
            </div>
        </div>

        <!-- CARD DAFTAR PENGAJUAN (ADMINISTRATOR) -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title fw-bold mb-0">Daftar Pengajuan (Administrator)</h3>
                <button type="button" class="btn btn-outline-secondary btn-sm" @click="resetFilters()">
                    Reset Filter
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table table-hover">
                    <thead>
                        <tr>
                            <th class="w-1 text-center">NO</th>
                            <th>ID PENGAJUAN</th>
                            <th>TGL UPLOAD</th>
                            <th>PENGIRIM</th>
                            <th>NOMOR SURAT</th>
                            <th>JENIS SURAT</th>
                            <th>PERIHAL</th>
                            <th>TUJUAN</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                        <tr class="bg-light">
                            <th></th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Cari ID..." x-model="filters.id">
                            </th>
                            <th></th>
                            <th></th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Cari Nomor..." x-model="filters.nomor">
                            </th>
                            <th class="py-2">
                                <select class="form-select form-select-sm" x-model="filters.jenis">
                                    <option value="">Semua Jenis</option>
                                    @foreach($jenisSuratList as $j)
                                        <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th class="py-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Cari Perihal..." x-model="filters.perihal">
                            </th>
                            <th class="py-2">
                                <select class="form-select form-select-sm" x-model="filters.tujuan">
                                    <option value="">Semua Tujuan</option>
                                    @foreach($tujuanOptions as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredList.length === 0">
                            <tr>
                                <td colspan="9" class="text-center py-5 text-secondary">
                                    Tidak ada data pengajuan ditemukan.
                                </td>
                            </tr>
                        </template>
                        <template x-for="(item, index) in filteredList" :key="item.id">
                            <tr>
                                <td class="text-center text-secondary" x-text="index + 1"></td>
                                <td class="fw-bold font-monospace small text-dark" x-text="item.no_pengajuan || '-'"></td>
                                <td class="text-secondary small text-nowrap" x-text="item.tgl_kirim || '-'"></td>
                                <td class="small" x-text="item.pengirim || 'BUMP'"></td>
                                <td class="font-monospace small" x-text="item.nomor_surat || '-'"></td>
                                <td class="small" x-text="item.jenis_surat || '-'"></td>
                                <td class="fw-semibold text-dark" x-text="item.perihal || '-'"></td>
                                <td class="small" x-text="item.tujuan || '-'"></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-outline-warning btn-icon btn-sm" @click="openEdit(item)" title="Edit Pengajuan">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-icon btn-sm" @click="confirmDelete(item)" title="Hapus Pengajuan">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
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
                    Menampilkan <strong x-text="filteredList.length"></strong> dari <strong x-text="pengajuanList.length"></strong> data pengajuan
                </span>
            </div>
        </div>

        <!-- MODAL EDIT PENGAJUAN -->
        <div class="modal modal-blur fade" id="modal-manajemen-edit" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Edit Pengajuan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitEdit($event)" autocomplete="off">
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required" for="manaj-nomor-surat">Nomor Surat</label>
                                    <input type="text" class="form-control" id="manaj-nomor-surat" name="nomor_surat" x-model="editForm.nomor_surat" placeholder="Contoh: 123/UN..." required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required" for="manaj-jenis-surat">Jenis Surat</label>
                                    <select class="form-select" id="manaj-jenis-surat" name="jenis_surat" x-model="editForm.jenis_surat" required>
                                        <option value="">-- Pilih Jenis Surat --</option>
                                        @foreach($jenisSuratList as $j)
                                            <option value="{{ $j->jenis_surat }}">{{ $j->jenis_surat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label required" for="manaj-tujuan">Tujuan</label>
                                    <select class="form-select" id="manaj-tujuan" name="tujuan" x-model="editForm.tujuan" required>
                                        <option value="">-- Pilih Tujuan --</option>
                                        @foreach($tujuanOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label required" for="manaj-perihal">Perihal</label>
                                    <textarea class="form-control" id="manaj-perihal" name="perihal" x-model="editForm.perihal" rows="3" placeholder="Detail perihal..." required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary fw-bold" :disabled="isSubmitting">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function manajemenPengajuanApp() {
            return {
                pengajuanList: @json($pengajuanList),
                filters: {
                    id: '',
                    nomor: '',
                    jenis: '',
                    perihal: '',
                    tujuan: '',
                },
                editId: null,
                editForm: {
                    nomor_surat: '',
                    jenis_surat: '',
                    tujuan: '',
                    perihal: '',
                },
                isSubmitting: false,

                get filteredList() {
                    return this.pengajuanList.filter(item => {
                        const matchId = !this.filters.id || (item.no_pengajuan || '').toLowerCase().includes(this.filters.id.toLowerCase());
                        const matchNomor = !this.filters.nomor || (item.nomor_surat || '').toLowerCase().includes(this.filters.nomor.toLowerCase());
                        const matchJenis = !this.filters.jenis || item.jenis_surat === this.filters.jenis;
                        const matchPerihal = !this.filters.perihal || (item.perihal || '').toLowerCase().includes(this.filters.perihal.toLowerCase());
                        const matchTujuan = !this.filters.tujuan || item.tujuan === this.filters.tujuan;
                        return matchId && matchNomor && matchJenis && matchPerihal && matchTujuan;
                    });
                },

                resetFilters() {
                    this.filters = { id: '', nomor: '', jenis: '', perihal: '', tujuan: '' };
                },

                openEdit(item) {
                    this.editId = item.id;
                    this.editForm = {
                        nomor_surat: item.nomor_surat || '',
                        jenis_surat: item.jenis_surat || '',
                        tujuan: item.tujuan || '',
                        perihal: item.perihal || '',
                    };
                    const modalEl = document.getElementById('modal-manajemen-edit');
                    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitEdit(e) {
                    const form = e.target;
                    const formData = new FormData(form);
                    formData.append('_method', 'PUT');
                    this.isSubmitting = true;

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

                        const modalEl = document.getElementById('modal-manajemen-edit');
                        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        }
                        form.reset();

                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: resData.message || 'Perubahan disimpan.', timer: 2000, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                async confirmDelete(item) {
                    const result = await Swal.fire({
                        icon: 'warning',
                        title: 'Hapus Pengajuan?',
                        text: `Data [${item.no_pengajuan}] (${item.perihal}) akan dihapus permanen.`,
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonText: 'Batal',
                        confirmButtonText: 'Ya, Hapus!'
                    });

                    if (!result.isConfirmed) return;

                    try {
                        const response = await fetch(`{{ url('transaksi/pengajuan') }}/${item.id}`, {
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

                        this.pengajuanList = this.pengajuanList.filter(p => p.id !== item.id);
                        Swal.fire({ icon: 'success', title: 'Terhapus!', text: resData.message || 'Pengajuan berhasil dihapus.', timer: 2000, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    }
                }
            };
        }
    </script>
</x-layouts.app>
