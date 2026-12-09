<aside
    class="flex h-screen w-64 flex-col border-r border-slate-800 bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 p-4">
    <h2 class="mb-4 border-b border-slate-700 pb-4 text-xl font-bold text-orange-500">Menu</h2>
    <ul class="space-y-1">
        {{-- Dashboard --}}
        <li>
            <a href="/dashboard"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-orange-500 transition {{ request()->is('dashboard*') ? 'bg-slate-700 font-semibold text-orange-500 shadow-sm' : 'text-slate-400 hover:text-orange-500' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd"
                        d="M3 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 5.25Zm0 4.5A.75.75 0 0 1 3.75 9h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 9.75Zm0 4.5a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Zm0 4.5a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z"
                        clip-rule="evenodd" />
                </svg>

                <span>Dashboard</span>
            </a>
        </li>
        {{-- Bagian --}}
        <li class="mb-2">
            <a href="{{ route('bagian.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->is('bagian*') ? 'bg-slate-700 font-semibold text-orange-500 shadow-sm' : 'text-slate-400 hover:text-orange-500' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                </svg>
                <span>Bagian</span>
            </a>
        </li>
        {{-- Level --}}
        <li class="mb-2">
            <a href="{{ route('level.index') }}"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->is('level*') ? 'bg-slate-700 font-semibold text-orange-500 shadow-sm' : 'text-slate-400 hover:text-orange-500' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 0 1-1.125-1.125v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-2.25Z" />
                </svg>

                <span>Level</span>
            </a>
        </li>
    </ul>
    <form action="/logout" method="post" class="mt-auto border-t border-slate-700 pt-4">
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
