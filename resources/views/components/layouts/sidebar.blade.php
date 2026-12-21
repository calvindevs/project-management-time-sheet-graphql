<aside class="flex h-screen w-64 flex-col border-r border-blue-800 bg-blue-600 p-4">
    <h2 class="mb-4 border-b border-blue-700 pb-4 text-xl font-bold text-white">Menu</h2>
    <ul class="space-y-1">
        {{-- Dashboard --}}
        <li>
            <a href="/dashboard"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->is('dashboard*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Dashboard</span>
            </a>
        </li>

        {{-- Bagian --}}
        <li class="mb-2">
            <a href="{{ route('bagian.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('bagian.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Bagian</span>
            </a>
        </li>
        {{-- Level --}}
        <li class="mb-2">
            <a href="{{ route('level.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('level.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Level</span>
            </a>
        </li>
        {{-- Status --}}
        <li class="mb-2">
            <a href="{{ route('status.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('status.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Status</span>
            </a>
        </li>
        {{-- Status --}}
        <li class="mb-2">
            <a href="{{ route('jenis-pesan.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('jenis-pesan.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Jenis Pesan</span>
            </a>
        </li>
        {{-- Mode Jam Kerja --}}
        <li class="mb-2">
            <a href="{{ route('mode-jam-kerja.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('mode-jam-kerja.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>ModeJamKerja</span>
            </a>
        </li>
        {{-- Status Jam Kerja --}}
        <li class="mb-2">
            <a href="{{ route('status-jam-kerja.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('status-jam-kerja.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>StatusJamKerja</span>
            </a>
        </li>
        {{-- Aktivitas --}}
        <li class="mb-2">
            <a href="{{ route('aktivitas.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('aktivitas.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Aktivitas</span>
            </a>
        </li>
        {{-- Proyek --}}
        <li class="mb-2">
            <a href="{{ route('proyek.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('proyek.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Proyek</span>
            </a>
        </li>
        {{-- User Profile --}}
        <li class="mb-2">
            <a href="{{ route('users-profile.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('users-profile.*') ? 'bg-blue-700 font-semibold text-white shadow-sm' : 'text-blue-400 hover:text-white' }}">
                <span>Pengguna</span>
            </a>
        </li>
    </ul>
    <form action="/logout" method="post" class="mt-auto border-t border-blue-700 pt-4">
        @csrf
        <button type="submit"
            class="relative flex w-full cursor-pointer items-center justify-center rounded-lg bg-red-900 px-3 py-2 text-sm font-medium text-white transition hover:bg-red-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="absolute left-3 size-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
            </svg>
            <span>Logout</span>
        </button>
    </form>

</aside>
