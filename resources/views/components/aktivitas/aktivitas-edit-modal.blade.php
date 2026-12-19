<div id="modalEdit" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="relative w-full max-w-md">
        <div class="relative rounded-xl border border-slate-200 bg-white p-5 shadow-xl">

            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <h3 class="text-lg font-semibold text-slate-900">
                    Edit Aktivitas
                </h3>
                <button type="button" onclick="closeEditAktivitasModal()"
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18 17.94 6M18 18 6.06 6" />
                    </svg>
                </button>
            </div>

            <form onsubmit="updateAktivitas(event)">
                <input type="hidden" id="editId">
                <div class="space-y-4 py-5">
                    <div>
                        <label for="editAktivitasBagianId"
                            class="mb-2 block text-sm font-medium text-slate-700">Bagian</label>
                        <select name="bagian_id" id="editAktivitasBagianId"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            required>
                            <option value="">-- Pilih Bagian --</option>
                        </select>
                    </div>

                    <div>
                        <label for="editAktivitasNoWbs" class="mb-2 block text-sm font-medium text-slate-700">No
                            WBS</label>
                        <input type="text" name="no_wbs" id="editAktivitasNoWbs"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            placeholder="Contoh: WBS-001" required>
                    </div>

                    <div>
                        <label for="editAktivitasNama" class="mb-2 block text-sm font-medium text-slate-700">Nama
                            Aktivitas</label>
                        <input type="text" name="nama" id="editAktivitasNama"
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                            placeholder="Nama Aktivitas" required>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button" onclick="closeEditAktivitasModal()"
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
