<x-layouts.app title="Manajemen Log" activeMenu="manajemen-log">
    <div x-data="manajemenLogApp()" class="container-xl">
        <!-- PAGE HEADER -->
        <div class="page-header d-print-none mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">Master Data</div>
                    <h2 class="page-title">Manajemen Log</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <button type="button" class="btn btn-primary" @click="openCreate()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                        Tambah Log
                    </button>
                </div>
            </div>
        </div>

        <!-- CARD DAFTAR LOG -->
        <div class="card shadow-sm">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <h3 class="card-title fw-bold mb-0">Daftar Log Riwayat Pengajuan (Administrator)</h3>
                <div class="d-flex gap-2 align-items-center">
                    <input type="text" class="form-control form-control-sm" style="min-width: 260px;" placeholder="Cari ID Pengajuan / Posisi / Catatan..." x-model="search">
                    <button type="button" class="btn btn-outline-secondary btn-sm" @click="search = ''">Reset</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table table-hover">
                    <thead>
                        <tr>
                            <th class="w-1 text-center">NO</th>
                            <th>ID PENGAJUAN</th>
                            <th>PERIHAL</th>
                            <th>TANGGAL</th>
                            <th>POSISI</th>
                            <th>JABATAN</th>
                            <th>CATATAN</th>
                            <th>STATUS</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredList.length === 0">
                            <tr>
                                <td colspan="9" class="text-center py-5 text-secondary">
                                    Tidak ada data log ditemukan.
                                </td>
                            </tr>
                        </template>
                        <template x-for="(log, index) in filteredList" :key="log.uid">
                            <tr>
                                <td class="text-center text-secondary" x-text="index + 1"></td>
                                <td class="fw-bold font-monospace small text-dark" x-text="log.no_pengajuan"></td>
                                <td class="small fw-semibold text-dark" x-text="log.perihal"></td>
                                <td class="small text-secondary text-nowrap" x-text="log.waktu"></td>
                                <td class="small" x-text="log.tahap"></td>
                                <td class="small text-secondary" x-text="log.petugas"></td>
                                <td class="small" x-text="log.keterangan || '-'"></td>
                                <td class="small font-monospace" x-text="log.status || '-'"></td>
                                <td class="text-center text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-outline-warning btn-icon btn-sm" @click="openEdit(log)" title="Edit Log">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-icon btn-sm" @click="confirmDelete(log)" title="Hapus Log">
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
                    Menampilkan <strong x-text="filteredList.length"></strong> dari <strong x-text="logList.length"></strong> entri log
                </span>
            </div>
        </div>

        <!-- MODAL TAMBAH / EDIT LOG -->
        <div class="modal modal-blur fade" id="modal-form-log" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold" x-text="editLogId ? 'Edit Log Riwayat' : 'Tambah Log Riwayat'"></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitForm()" autocomplete="off">
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-12" x-show="!editLogId">
                                    <label class="form-label required" for="log-pengajuan">Pengajuan</label>
                                    <select class="form-select" id="log-pengajuan" x-model="form.pengajuan_id" :required="!editLogId">
                                        <option value="">-- Pilih Pengajuan --</option>
                                        @foreach($pengajuanOptions as $pgj)
                                            <option value="{{ $pgj->id }}">{{ $pgj->no_pengajuan }} — {{ $pgj->perihal }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required" for="log-posisi">Posisi</label>
                                    <input type="text" class="form-control" id="log-posisi" x-model="form.posisi" placeholder="Contoh: Sekretariat / Bendahara / BPK2M" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="log-jabatan">Jabatan</label>
                                    <input type="text" class="form-control" id="log-jabatan" x-model="form.jabatan" placeholder="Contoh: Administrator / Pengasuh">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required" for="log-tanggal">Tanggal Posisi</label>
                                    <input type="datetime-local" class="form-control" id="log-tanggal" x-model="form.tanggal_posisi" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="log-status">Status</label>
                                    <select class="form-select" id="log-status" x-model="form.status">
                                        <option value="">Berada di (kosong)</option>
                                        <option value="t">t (Diterima)</option>
                                        <option value="k">k (Dilanjutkan)</option>
                                        <option value="KMB">KMB (Dikembalikan / Revisi)</option>
                                        <option value="FN">FN (Finish / ACC)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="log-catatan">Catatan</label>
                                    <textarea class="form-control" id="log-catatan" x-model="form.catatan" rows="2" placeholder="Opsional..."></textarea>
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
    </div>

    <script>
        function manajemenLogApp() {
            return {
                logList: @json($logList),
                search: '',
                editLogId: null,
                isSubmitting: false,
                form: {
                    pengajuan_id: '',
                    posisi: '',
                    jabatan: '',
                    tanggal_posisi: '',
                    status: '',
                    catatan: '',
                },

                get filteredList() {
                    if (!this.search) return this.logList;
                    const q = this.search.toLowerCase();
                    return this.logList.filter(l =>
                        (l.no_pengajuan || '').toLowerCase().includes(q) ||
                        (l.perihal || '').toLowerCase().includes(q) ||
                        (l.tahap || '').toLowerCase().includes(q) ||
                        (l.petugas || '').toLowerCase().includes(q) ||
                        (l.keterangan || '').toLowerCase().includes(q)
                    );
                },

                openCreate() {
                    this.editLogId = null;
                    const now = new Date();
                    const localIso = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                    this.form = {
                        pengajuan_id: '',
                        posisi: '',
                        jabatan: 'Administrator',
                        tanggal_posisi: localIso,
                        status: '',
                        catatan: '',
                    };
                    const modalEl = document.getElementById('modal-form-log');
                    if (modalEl && window.bootstrap?.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                openEdit(log) {
                    this.editLogId = log.log_id;
                    this.form = {
                        pengajuan_id: log.pengajuan_id,
                        posisi: log.tahap || '',
                        jabatan: log.petugas || '',
                        tanggal_posisi: log.tanggal_raw || '',
                        status: log.status || '',
                        catatan: log.keterangan === '-' ? '' : (log.keterangan || ''),
                    };
                    const modalEl = document.getElementById('modal-form-log');
                    if (modalEl && window.bootstrap?.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                },

                async submitForm() {
                    this.isSubmitting = true;
                    const isEdit = Boolean(this.editLogId);
                    const url = isEdit
                        ? `{{ url('transaksi/manajemen-log') }}/${this.editLogId}`
                        : `{{ url('transaksi/manajemen-log') }}`;

                    try {
                        const response = await fetch(url, {
                            method: isEdit ? 'PUT' : 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(this.form)
                        });

                        const resData = await response.json();
                        if (!response.ok) {
                            Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', text: resData.message || 'Periksa kembali isian Anda.' });
                            return;
                        }

                        if (isEdit) {
                            const idx = this.logList.findIndex(l => l.log_id === this.editLogId);
                            if (idx !== -1 && resData.data) this.logList[idx] = resData.data;
                        } else if (resData.data) {
                            this.logList.unshift(resData.data);
                        }

                        const modalEl = document.getElementById('modal-form-log');
                        if (modalEl && window.bootstrap?.Modal) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        }

                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: resData.message, timer: 1800, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                async confirmDelete(log) {
                    const result = await Swal.fire({
                        icon: 'warning',
                        title: 'Hapus Log Riwayat?',
                        text: `Log [${log.no_pengajuan}] - "${log.tahap}" akan dihapus.`,
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonText: 'Batal',
                        confirmButtonText: 'Ya, Hapus!'
                    });

                    if (!result.isConfirmed) return;

                    try {
                        const response = await fetch(`{{ url('transaksi/manajemen-log') }}/${log.pengajuan_id}/${log.log_index}`, {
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

                        this.logList = this.logList.filter(l => l.uid !== log.uid);
                        Swal.fire({ icon: 'success', title: 'Terhapus!', text: resData.message || 'Log berhasil dihapus.', timer: 2000, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: err.message });
                    }
                }
            };
        }
    </script>
</x-layouts.app>
