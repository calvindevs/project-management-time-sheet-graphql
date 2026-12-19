let currentPage = 1;

document.addEventListener("DOMContentLoaded", () =>
    loadStatusJamKerjaDataPaginate(1),
);

async function loadStatusJamKerjaDataPaginate(page = 1) {
    currentPage = page;

    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search =
        document.getElementById("searchStatusJamKerja")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allStatusJamKerjaPaginate(first: $first, page: $page, search: $search) {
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
            allStatusJamKerjaArsip {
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

    const resultAktif = dataAktif?.allStatusJamKerjaPaginate;
    const statusJamKerjasAktif = resultAktif?.data || [];
    const statusJamKerjasArsip = dataArsip?.allStatusJamKerjaArsip || [];

    renderStatusJamKerjaTable(statusJamKerjasAktif, "dataStatusJamKerja", true);
    renderStatusJamKerjaTable(
        statusJamKerjasArsip,
        "dataStatusJamKerjaArsip",
        false,
    );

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

function renderStatusJamKerjaTable(statusJamKerjas, tableId, isActive) {
    const jumlahKolom = isActive ? 5 : 4;

    renderTable(tableId, statusJamKerjas, jumlahKolom, (item, index) => {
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
                            <button onclick="openEditStatusJamKerjaModal(${item.id}, '${item.nama}')" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipStatusJamKerja(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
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
                        <button onclick="restoreStatusJamKerja(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteStatusJamKerja(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipStatusJamKerja(id) {
    aksiById(
        "Yakin ingin mengarsip data ini?",
        "deleteStatusJamKerja",
        id,
        () => loadStatusJamKerjaDataPaginate(1),
    );
}

function restoreStatusJamKerja(id) {
    aksiById("Kembalikan data dari arsip?", "restoreStatusJamKerja", id, () =>
        loadStatusJamKerjaDataPaginate(1),
    );
}

function forceDeleteStatusJamKerja(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen?",
        "forceDeleteStatusJamKerja",
        id,
        () => loadStatusJamKerjaDataPaginate(1),
    );
}

function searchStatusJamKerja() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadStatusJamKerjaDataPaginate(1);
        return;
    }

    cariData(
        "searchStatusJamKerja",
        "StatusJamKerjaArsip",
        "StatusJamKerjaArsipByNama",
        "id nama deleted_at",
        () => loadStatusJamKerjaDataPaginate(1),
        (items) =>
            renderStatusJamKerjaTable(items, "dataStatusJamKerjaArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadStatusJamKerjaDataPaginate(currentPage - 1);
}

function nextPage() {
    loadStatusJamKerjaDataPaginate(currentPage + 1);
}
