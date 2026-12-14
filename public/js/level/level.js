let currentPage = 1;

document.addEventListener("DOMContentLoaded", () => loadLevelDataPaginate(1));

async function loadLevelDataPaginate(page = 1) {
    currentPage = page;

    // pakai Number untuk mengubah teks menjadi angka
    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search = document.getElementById("searchLevel")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allLevelPaginate(first: $first, page: $page, search: $search) {
                data {
                    id
                    nama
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
            allLevelArsip {
                id
                nama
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

    const resultAktif = dataAktif?.allLevelPaginate;
    const levelsAktif = resultAktif?.data || [];
    const levelsArsip = dataArsip?.allLevelArsip || [];

    renderLevelTable(levelsAktif, "dataLevel", true);
    renderLevelTable(levelsArsip, "dataLevelArsip", false);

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

function renderLevelTable(levels, tableId, isActive) {
    const jumlahKolom = isActive ? 5 : 4;

    renderTable(tableId, levels, jumlahKolom, (item, index) => {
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
                    <td class="border-b border-r border-black p-2">${item.nama}</td>
                    <td class="border-b border-r border-black p-2">${formatTanggal(item.created_at ?? "-")}</td>
                    <td class="border-b border-r border-black p-2">${formatTanggal(item.updated_at ?? "-")}</td>
                    <td class="border-b border-black p-2">
                        <div class="flex items-center justify-center gap-2 text-sm">
                            <button onclick="openEditLevelModal(${item.id}, '${item.nama}')" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipLevel(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
                        </div>
                    </td>
                </tr>
            `;
        }

        return `
            <tr>
                <td class="border-b border-r border-black p-2">${nomor}</td>
                <td class="border-b border-r border-black p-2">${item.nama}</td>
                <td class="border-b border-r border-black p-2">${item.deleted_at ?? "-"}</td>
                <td class="border-b border-black p-2">
                    <div class="flex items-center justify-center gap-2 text-sm">
                        <button onclick="restoreLevel(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteLevel(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipLevel(id) {
    aksiById("Yakin ingin mengarsip data ini?", "deleteLevel", id, () =>
        loadLevelDataPaginate(1),
    );
}

function restoreLevel(id) {
    aksiById("Kembalikan data dari arsip?", "restoreLevel", id, () =>
        loadLevelDataPaginate(1),
    );
}

function forceDeleteLevel(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen?",
        "forceDeleteLevel",
        id,
        () => loadLevelDataPaginate(1),
    );
}

function searchLevel() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadLevelDataPaginate(1);
        return;
    }

    cariData(
        "searchLevel",
        "levelArsip",
        "levelArsipByNama",
        "id nama deleted_at",
        () => loadLevelDataPaginate(1),
        (items) => renderLevelTable(items, "dataLevelArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadLevelDataPaginate(currentPage - 1);
}

function nextPage() {
    loadLevelDataPaginate(currentPage + 1);
}
