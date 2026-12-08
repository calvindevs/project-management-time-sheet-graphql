<aside class="flex h-screen w-64 flex-col border-r border-slate-200 bg-slate-900 p-4">
    <h2 class="mb-4 border-b border-slate-700 pb-4 text-xl font-bold text-amber-500">Menu</h2>
    <ul class="space-y-1">
        <li>

            <a href="/dashboard"
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-amber-500 transition {{ request()->is('dashboard*') ? 'bg-slate-700 font-semibold text-amber-500 shadow-sm' : 'text-slate-600 hover:bg-slate-200 hover:text-slate-900' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd"
                        d="M3 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 5.25Zm0 4.5A.75.75 0 0 1 3.75 9h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 9.75Zm0 4.5a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Zm0 4.5a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z"
                        clip-rule="evenodd" />
                </svg>

                <span>Dashboard</span>
            </a>
        </li>
    </ul>
    <form action="/logout" method="post" class="mt-auto border-t border-orange-600 pt-4">
        @csrf
        <button type="submit"
            class="w-full left py-2 bg-red-900 text-white hover:bg-red-500 rounded px-2">Logout</button>
    </form>

</aside>
