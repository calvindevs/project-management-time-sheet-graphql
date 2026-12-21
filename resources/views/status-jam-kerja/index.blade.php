@extends('main')
@section('title', 'Status Jam Kerja')
@section('content')
    <div class="bg-white p-4 rounded shadow w-full">
        <h2 class="text-2xl font-bold mb-4">Data Status Jam Kerja</h2>

        {{-- search input dan add button --}}
        <div class="flex justify-between mb-4">
            <input type="text" id="searchStatusJamKerja" placeholder="Cari Id atau Nama..."
                class="border p-2 w-96 rounded-lg" oninput="searchStatusJamKerja()">
            <button onclick="openAddStatusJamKerjaModal()"
                class="bg-blue-600 text-white border border-2 px-4 py-3 rounded-xl font-semibold">
                + Add Status Jam Kerja
            </button>
        </div>

        {{-- tab aktif dan arsip --}}
        <div class="mb-4">
            <button onclick="showTab('aktif')" id="tabAktif"
                class="px-4 py-2 bg-blue-600 text-white text-sm rounded-t">Data
                Aktif</button>
            <button onclick="showTab('arsip')" id="tabArsip"
                class="px-4 py-2 bg-slate-600 text-white text-sm rounded-t">Data
                Arsip</button>
        </div>

        {{-- table --}}
        <div class="overflow-hidden rounded-lg border border-black" id="tableAktif">
            <table class="w-full border-separate border-spacing-0">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-black p-2">#</th>
                        <th class="border border-black p-2">Nama</th>
                        <th class="border border-black p-2">Dibuat</th>
                        <th class="border border-black p-2">Diupdate</th>
                        <th class="border border-black p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataStatusJamKerja"></tbody>
            </table>
        </div>

        <div class="overflow-hidden rounded-lg border border-black hidden" id="tableArsip">
            <table class="w-full border-separate border-spacing-0">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-black p-2">#</th>
                        <th class="border border-black p-2">Nama</th>
                        <th class="border border-black p-2">Deleted At</th>
                        <th class="border border-black p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataStatusJamKerjaArsip"></tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-4 mb-4">
            <div id="pageInfo" class="text-sm text-gray-600"></div>

            <div class="flex items-center gap-4">
                <select id="perPage" class="border p-2 rounded" onchange="loadStatusJamKerjaDataPaginate(1, event)">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>

                <div class="flex gap-2">
                    <button id="prevBtn" onclick="prevPage()"
                        class="bg-gray-400 px-3 py-2 cursor-pointer rounded disabled:opacity-50 disabled:cursor-not-allowed">Back</button>
                    <button id="nextBtn" onclick="nextPage()"
                        class="bg-gray-400 px-3 py-2 cursor-pointer rounded disabled:opacity-50 disabled:cursor-not-allowed">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@include('components.status-jam-kerja.status-jam-kerja-create-modal')
@include('components.status-jam-kerja.status-jam-kerja-edit-modal')

@push('scripts')
    <script src="{{ asset('js/status-jam-kerja/status-jam-kerja.js') }}"></script>
    <script src="{{ asset('js/status-jam-kerja/status-jam-kerja-create.js') }}"></script>
    <script src="{{ asset('js/status-jam-kerja/status-jam-kerja-edit.js') }}"></script>
@endpush

<script>
    function showTab(tab) {
        const tabAktif = document.getElementById("tabAktif");
        const tabArsip = document.getElementById("tabArsip");
        const tableAktif = document.getElementById("tableAktif")
        const tableArsip = document.getElementById("tableArsip")

        if (tab === 'aktif') {
            tabAktif.classList.replace('bg-slate-600', 'bg-blue-600');
            tabArsip.classList.replace('bg-blue-600', 'bg-slate-600');
            tableAktif.classList.remove('hidden');
            tableArsip.classList.add('hidden');
        } else {
            tabArsip.classList.replace('bg-slate-600', 'bg-blue-600');
            tabAktif.classList.replace('bg-blue-600', 'bg-slate-600');
            tableArsip.classList.remove('hidden');
            tableAktif.classList.add('hidden');
        }
    }
</script>
