let currentPage = 1;

document.addEventListener("DOMContentLoaded", () =>
    loadModeJamKerjaDataPaginate(1),
);

async function loadModeJamKerjaDataPaginate(page = 1) {
    currentPage = page;

    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search =
        document.getElementById("searchModeJamKerja")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allModeJamKerjaPaginate(first: $first, page: $page, search: $search) {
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
            allModeJamKerjaArsip {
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

    const resultAktif = dataAktif?.allModeJamKerjaPaginate;
    const modeJamKerjasAktif = resultAktif?.data || [];
    const modeJamKerjasArsip = dataArsip?.allModeJamKerjaArsip || [];

    renderModeJamKerjaTable(modeJamKerjasAktif, "dataModeJamKerja", true);
    renderModeJamKerjaTable(modeJamKerjasArsip, "dataModeJamKerjaArsip", false);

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

function renderModeJamKerjaTable(modeJamKerjas, tableId, isActive) {
    const jumlahKolom = isActive ? 5 : 4;

    renderTable(tableId, modeJamKerjas, jumlahKolom, (item, index) => {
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
                            <button onclick="openEditModeJamKerjaModal(${item.id}, '${item.nama}')" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipModeJamKerja(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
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
                        <button onclick="restoreModeJamKerja(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteModeJamKerja(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipModeJamKerja(id) {
    aksiById("Yakin ingin mengarsip data ini?", "deleteModeJamKerja", id, () =>
        loadModeJamKerjaDataPaginate(1),
    );
}

function restoreModeJamKerja(id) {
    aksiById("Kembalikan data dari arsip?", "restoreModeJamKerja", id, () =>
        loadModeJamKerjaDataPaginate(1),
    );
}

function forceDeleteModeJamKerja(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen?",
        "forceDeleteModeJamKerja",
        id,
        () => loadModeJamKerjaDataPaginate(1),
    );
}

function searchModeJamKerja() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadModeJamKerjaDataPaginate(1);
        return;
    }

    cariData(
        "searchModeJamKerja",
        "ModeJamKerjaArsip",
        "ModeJamKerjaArsipByNama",
        "id nama deleted_at",
        () => loadModeJamKerjaDataPaginate(1),
        (items) =>
            renderModeJamKerjaTable(items, "dataModeJamKerjaArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadModeJamKerjaDataPaginate(currentPage - 1);
}

function nextPage() {
    loadModeJamKerjaDataPaginate(currentPage + 1);
}
