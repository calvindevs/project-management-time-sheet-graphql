@extends('main')
@section('title', 'Level')
@section('content')
    <div class="bg-white p-4 rounded shadow w-full">
        <h2 class="text-2xl font-bold mb-4">Data Level</h2>

        <div class="flex justify-between mb-4">
            <input type="text" id="search" placeholder="Cari Id atau Nama..." class="border p-2 w-96 rounded-lg"
                oninput="searchLevel()">
            <button onclick="openAddModal()"
                class="bg-blue-600 text-white border border-2 px-4 py-3 rounded-xl font-semibold">
                + Add Level
            </button>
        </div>

        <div class="overflow-hidden rounded-lg border border-black">
            <table class="w-full border-separate border-spacing-0">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-black p-2">#</th>
                        <th class="border border-black p-2">Nama</th>
                        <th class="border border-black p-2">Created At</th>
                        <th class="border border-black p-2">Updated At</th>
                        <th class="border border-black p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataLevel"></tbody>
            </table>
        </div>
    </div>
@endsection
