let currentPage = 1;

document.addEventListener("DOMContentLoaded", () => loadStatusDataPaginate(1));

async function loadStatusDataPaginate(page = 1) {
    currentPage = page;

    // pakai Number untuk mengubah teks menjadi angka
    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search = document.getElementById("searchStatus")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allStatusPaginate(first: $first, page: $page, search: $search) {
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
            allStatusArsip {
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

    const resultAktif = dataAktif?.allStatusPaginate;
    const StatussAktif = resultAktif?.data || [];
    const StatussArsip = dataArsip?.allStatusArsip || [];

    renderStatusTable(StatussAktif, "dataStatus", true);
    renderStatusTable(StatussArsip, "dataStatusArsip", false);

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

function renderStatusTable(Statuss, tableId, isActive) {
    const jumlahKolom = isActive ? 5 : 4;

    renderTable(tableId, Statuss, jumlahKolom, (item, index) => {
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
                            <button onclick="openEditStatusModal(${item.id}, '${item.nama}')" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipStatus(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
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
                        <button onclick="restoreStatus(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteStatus(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipStatus(id) {
    aksiById("Yakin ingin mengarsip data ini?", "deleteStatus", id, () =>
        loadStatusDataPaginate(1),
    );
}

function restoreStatus(id) {
    aksiById("Kembalikan data dari arsip?", "restoreStatus", id, () =>
        loadStatusDataPaginate(1),
    );
}

function forceDeleteStatus(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen?",
        "forceDeleteStatus",
        id,
        () => loadStatusDataPaginate(1),
    );
}

function searchStatus() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadStatusDataPaginate(1);
        return;
    }

    cariData(
        "searchStatus",
        "StatusArsip",
        "StatusArsipByNama",
        "id nama deleted_at",
        () => loadStatusDataPaginate(1),
        (items) => renderStatusTable(items, "dataStatusArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadStatusDataPaginate(currentPage - 1);
}

function nextPage() {
    loadStatusDataPaginate(currentPage + 1);
}
