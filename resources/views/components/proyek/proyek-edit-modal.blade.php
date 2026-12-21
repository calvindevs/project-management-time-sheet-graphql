<div id="modalEdit" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="relative w-full max-w-3xl">
        <div class="relative rounded-xl border border-slate-200 bg-white p-5 shadow-xl">

            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <h3 class="text-lg font-semibold text-slate-900">
                    Edit Proyek
                </h3>
                <button type="button" onclick="closeEditProyekModal()"
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18 17.94 6M18 18 6.06 6" />
                    </svg>
                </button>
            </div>

            <form onsubmit="updateProyek(event)">
                <input type="hidden" id="editId">
                <div class="max-h-[75vh] space-y-4 overflow-y-auto py-5 pr-1">
                    {{-- Bagian 1: Data Utama Proyek --}}
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3.5">
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Informasi Proyek</p>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div>
                                <label for="editProyekKode" class="mb-1.5 block text-xs font-medium text-slate-700">Kode
                                    Proyek</label>
                                <input type="text" name="kode" id="editProyekKode"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                                    placeholder="Contoh: PRJ-001" required>
                            </div>

                            <div>
                                <label for="editProyekTanggal"
                                    class="mb-1.5 block text-xs font-medium text-slate-700">Tanggal</label>
                                <input type="date" name="tanggal" id="editProyekTanggal"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                                    required>
                            </div>

                            <div>
                                <label for="editProyekNama" class="mb-1.5 block text-xs font-medium text-slate-700">Nama
                                    Proyek</label>
                                <input type="text" name="nama" id="editProyekNama"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                                    placeholder="Nama Proyek" required>
                            </div>

                            <div>
                                <label for="editProyekNamaSekolah"
                                    class="mb-1.5 block text-xs font-medium text-slate-700">Nama Sekolah</label>
                                <input type="text" name="nama_sekolah" id="editProyekNamaSekolah"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                                    placeholder="Nama Sekolah" required>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Tim Proyek (proyek_user) --}}
                    <div class="rounded-lg border border-slate-200 p-3.5">
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Ditugaskan Ke</p>
                            <input type="text" id="filterEditTeam"
                                oninput="filterTeamChecklist('filterEditTeam', 'editTeamList')"
                                placeholder="Cari nama / NRP..."
                                class="w-48 rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-1 text-xs focus:bg-white focus:outline-none">
                        </div>
                        <div id="editTeamList"
                            class="grid max-h-40 grid-cols-1 gap-2 overflow-y-auto p-0.5 sm:grid-cols-2">
                            {{-- Diisi via JS --}}
                        </div>
                    </div>

                    {{-- Bagian 3: Keterangan Bagian & Tanggal (keterangan) --}}
                    <div class="rounded-lg border border-slate-200 p-3.5">
                        <div class="mb-2.5 flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan Bagian &
                                Tanggal</p>
                            <button type="button" onclick="addKeteranganRow('editKeteranganContainer')"
                                class="cursor-pointer rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                + Tambah Baris
                            </button>
                        </div>
                        <div id="editKeteranganContainer" class="space-y-2">
                            {{-- Baris dinamis bagian + tanggal --}}
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button" onclick="closeEditProyekModal()"
                        class="cursor-pointer rounded-lg border border-red-500 bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="inline-flex cursor-pointer items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-green-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
