<div id="modalEdit" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="relative w-full max-w-md">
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
                <div class="space-y-4 py-5">
                    <div>
                        <label for="editProyekKode" class="mb-2 block text-sm font-medium text-slate-700">Kode
                            Proyek</label>
                        <input type="text" name="kode" id="editProyekKode"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            placeholder="Contoh: PRJ-001" required>
                    </div>

                    <div>
                        <label for="editProyekNama" class="mb-2 block text-sm font-medium text-slate-700">Nama
                            Proyek</label>
                        <input type="text" name="nama" id="editProyekNama"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            placeholder="Nama Proyek" required>
                    </div>

                    <div>
                        <label for="editProyekTanggal"
                            class="mb-2 block text-sm font-medium text-slate-700">Tanggal</label>
                        <input type="date" name="tanggal" id="editProyekTanggal"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            required>
                    </div>

                    <div>
                        <label for="editProyekNamaSekolah" class="mb-2 block text-sm font-medium text-slate-700">Nama
                            Sekolah</label>
                        <input type="text" name="nama_sekolah" id="editProyekNamaSekolah"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            placeholder="Nama Sekolah" required>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button" onclick="closeEditProyekModal()"
                        class="cursor-pointer rounded-lg border border-red-500 bg-red-600 text-white px-4 py-2 text-sm font-semibold hover:bg-red-500">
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
