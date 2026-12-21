<div id="modalAdd" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="relative w-full max-w-2xl">
        <div class="relative rounded-xl border border-slate-200 bg-white p-5 shadow-xl">

            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <h3 class="text-lg font-semibold text-slate-900">
                    Tambah User & Profile Baru
                </h3>
                <button type="button" onclick="closeAddUserProfileModal()"
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18 17.94 6M18 18 6.06 6" />
                    </svg>
                </button>
            </div>

            <form onsubmit="createUserProfile(event)">
                <div class="space-y-4 py-4">
                    {{-- Bagian 1: Informasi Akun Login --}}
                    <div class="rounded-lg bg-slate-50 p-3 border border-slate-200">
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Informasi Akun Login
                        </p>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div>
                                <label for="addUserName"
                                    class="mb-1 block text-xs font-medium text-slate-700">Username</label>
                                <input type="text" id="addUserName"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                                    placeholder="Username" required>
                            </div>
                            <div>
                                <label for="addUserEmail"
                                    class="mb-1 block text-xs font-medium text-slate-700">Email</label>
                                <input type="email" id="addUserEmail"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                                    placeholder="email@contoh.com" required>
                            </div>
                            <div>
                                <label for="addUserPassword"
                                    class="mb-1 block text-xs font-medium text-slate-700">Password</label>
                                <input type="password" id="addUserPassword"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                                    placeholder="Min. 6 karakter" required>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Informasi Profil Karyawan --}}
                    <div>
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Data Profil</p>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div>
                                <label for="addProfileNrp"
                                    class="mb-1 block text-xs font-medium text-slate-700">NRP</label>
                                <input type="text" id="addProfileNrp"
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm"
                                    placeholder="Contoh: NRP001" required>
                            </div>
                            <div>
                                <label for="addProfileNamaLengkap"
                                    class="mb-1 block text-xs font-medium text-slate-700">Nama Lengkap</label>
                                <input type="text" id="addProfileNamaLengkap"
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm"
                                    placeholder="Nama Lengkap" required>
                            </div>
                            <div>
                                <label for="addProfileBagianId"
                                    class="mb-1 block text-xs font-medium text-slate-700">Bagian</label>
                                <select id="addProfileBagianId"
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm"
                                    required>
                                    <option value="">-- Pilih Bagian --</option>
                                </select>
                            </div>
                            <div>
                                <label for="addProfileLevelId"
                                    class="mb-1 block text-xs font-medium text-slate-700">Level</label>
                                <select id="addProfileLevelId"
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm"
                                    required>
                                    <option value="">-- Pilih Level --</option>
                                </select>
                            </div>
                            <div>
                                <label for="addProfileStatusId"
                                    class="mb-1 block text-xs font-medium text-slate-700">Status</label>
                                <select id="addProfileStatusId"
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm"
                                    required>
                                    <option value="">-- Pilih Status --</option>
                                </select>
                            </div>
                            <div>
                                <label for="addProfileAlamat"
                                    class="mb-1 block text-xs font-medium text-slate-700">Alamat</label>
                                <input type="text" id="addProfileAlamat"
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm"
                                    placeholder="Alamat lengkap">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1.5 block text-xs font-medium text-slate-700">Foto Profil
                                    (Opsional)</label>
                                <div
                                    class="flex items-center gap-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-3.5 transition hover:border-blue-400 hover:bg-blue-50/30">
                                    {{-- Avatar Preview / Placeholder --}}
                                    <div class="relative h-16 w-16 shrink-0">
                                        <div id="addFotoPlaceholder"
                                            class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-200 text-slate-400 ring-2 ring-white shadow-xs">
                                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                            </svg>
                                        </div>
                                        <img id="addFotoPreview" src="" alt="Preview"
                                            class="hidden absolute inset-0 h-16 w-16 rounded-full object-cover ring-2 ring-blue-500 shadow-xs">

                                    </div>

                                    {{-- Tombol & Keterangan File --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <label for="addProfileFoto"
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-blue-700">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                                </svg>
                                                Pilih Foto
                                            </label>
                                            <button type="button" id="addFotoClearBtn"
                                                onclick="clearFotoInput('addProfileFoto', 'addFotoPreview', 'addFotoPlaceholder', 'addFotoFileName', 'addFotoClearBtn')"
                                                class="hidden cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-red-50 hover:text-red-600 hover:border-red-200">
                                                Hapus
                                            </button>
                                        </div>
                                        <p id="addFotoFileName" class="mt-1.5 truncate text-xs text-slate-500">
                                            Belum ada file dipilih (JPG, PNG, WEBP • Maks. 2MB)
                                        </p>
                                        <input type="file" id="addProfileFoto" accept="image/*" class="hidden"
                                            onchange="previewFoto(this, 'addFotoPreview', 'addFotoPlaceholder', 'addFotoFileName', 'addFotoClearBtn')">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button" onclick="closeAddUserProfileModal()"
                        class="cursor-pointer rounded-lg border border-red-500 bg-red-600 text-white px-4 py-2 text-sm font-semibold hover:bg-red-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="inline-flex cursor-pointer items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-green-700">
                        + Simpan User
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
