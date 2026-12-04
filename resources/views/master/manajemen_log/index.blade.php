<x-layouts.app title="Manajemen Log" activeMenu="manajemen-log">
    <div x-data="manajemenLogApp()" class="container-xl">
        <!-- PAGE HEADER -->
        <div class="page-header d-print-none mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">Master Data</div>
                    <h2 class="page-title">Manajemen Log</h2>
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
                            <th>POSISI / TAHAP</th>
                            <th>PETUGAS</th>
                            <th>CATATAN</th>
                            <th>DURASI</th>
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
                                <td class="small text-nowrap" x-text="log.durasi"></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-icon btn-sm" @click="confirmDelete(log)" title="Hapus Log">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                    </button>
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
    </div>

    <script>
        function manajemenLogApp() {
            return {
                logList: @json($logList),
                search: '',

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
