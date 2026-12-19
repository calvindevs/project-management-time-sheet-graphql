let currentPage = 1;

document.addEventListener("DOMContentLoaded", () => loadProyekDataPaginate(1));

async function loadProyekDataPaginate(page = 1) {
    currentPage = page;

    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search = document.getElementById("searchProyek")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allProyekPaginate(first: $first, page: $page, search: $search) {
                data {
                    id
                    kode
                    nama
                    tanggal
                    nama_sekolah
                    created_at
                    updated_at
                }
                paginatorInfo {
                    currentPage
                    lastPage
                    perPage
                    total
                    hasMorePage
                }
            }
        }
    `;

    const queryArsip = `
        query {
            allProyekArsip {
                id
                kode
                nama
                tanggal
                nama_sekolah
                created_at
                updated_at
                deleted_at
            }
        }
    `;

    const [dataAktif, dataArsip] = await Promise.all([
        fetchGraphQL(queryAktif, { first: perPage, page, search }),
        fetchGraphQL(queryArsip),
    ]);

    const resultAktif = dataAktif?.allProyekPaginate;
    const proyeksAktif = resultAktif?.data || [];
    const proyeksArsip = dataArsip?.allProyekArsip || [];

    renderProyekTable(proyeksAktif, "dataProyek", true);
    renderProyekTable(proyeksArsip, "dataProyekArsip", false);

    const info = resultAktif?.paginatorInfo;
    const pageInfo = document.getElementById("pageInfo");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    if (!info || info.total === 0) {
        pageInfo.textContent = "Tidak Ada Data";
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        return;
    }

    currentPage = info.currentPage;
    pageInfo.textContent = `Halaman ${info.currentPage} dari ${info.lastPage} (Total: ${info.total})`;
    prevBtn.disabled = info.currentPage <= 1;
    nextBtn.disabled = !info.hasMorePage;
}

function renderProyekTable(proyeks, tableId, isActive) {
    const jumlahKolom = isActive ? 8 : 7;

    renderTable(tableId, proyeks, jumlahKolom, (item, index) => {
        const nomor = isActive
            ? (currentPage - 1) *
                  Number(document.getElementById("perPage")?.value || 10) +
              index +
              1
            : index + 1;

        if (isActive) {
            return `
                <tr>
                    <td class="border-b border-r border-black p-2">${nomor}</td>
                    <td class="border-b border-r border-black p-2">${item.kode}</td>
                    <td class="border-b border-r border-black p-2">${item.nama}</td>
                    <td class="border-b border-r border-black p-2">${item.tanggal}</td>
                    <td class="border-b border-r border-black p-2">${item.nama_sekolah}</td>
                    <td class="border-b border-r border-black p-2">${formatTanggal(item.created_at ?? "-")}</td>
                    <td class="border-b border-r border-black p-2">${formatTanggal(item.updated_at ?? "-")}</td>
                    <td class="border-b border-black p-2">
                        <div class="flex items-center justify-center gap-2 text-sm">
                            <button onclick="openEditProyekModal(${item.id}, '${item.kode}', '${item.nama}', '${item.tanggal}', '${item.nama_sekolah}')" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipProyek(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
                        </div>
                    </td>
                </tr>
            `;
        }

        return `
            <tr>
                <td class="border-b border-r border-black p-2">${nomor}</td>
                <td class="border-b border-r border-black p-2">${item.kode}</td>
                <td class="border-b border-r border-black p-2">${item.nama}</td>
                <td class="border-b border-r border-black p-2">${item.tanggal}</td>
                <td class="border-b border-r border-black p-2">${item.nama_sekolah}</td>
                <td class="border-b border-r border-black p-2">${item.deleted_at ?? "-"}</td>
                <td class="border-b border-black p-2">
                    <div class="flex items-center justify-center gap-2 text-sm">
                        <button onclick="restoreProyek(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteProyek(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipProyek(id) {
    aksiById("Yakin ingin mengarsip data ini?", "deleteProyek", id, () =>
        loadProyekDataPaginate(1),
    );
}

function restoreProyek(id) {
    aksiById("Kembalikan data dari arsip?", "restoreProyek", id, () =>
        loadProyekDataPaginate(1),
    );
}

function forceDeleteProyek(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen?",
        "forceDeleteProyek",
        id,
        () => loadProyekDataPaginate(1),
    );
}

function searchProyek() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadProyekDataPaginate(1);
        return;
    }

    cariData(
        "searchProyek",
        "ProyekArsip",
        "ProyekArsipByNama",
        "id kode nama tanggal nama_sekolah deleted_at",
        () => loadProyekDataPaginate(1),
        (items) => renderProyekTable(items, "dataProyekArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadProyekDataPaginate(currentPage - 1);
}

function nextPage() {
    loadProyekDataPaginate(currentPage + 1);
}
