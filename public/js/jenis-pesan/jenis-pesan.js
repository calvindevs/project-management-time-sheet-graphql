let currentPage = 1;
let cachedJenisPesan = [];

document.addEventListener("DOMContentLoaded", () => {
    loadJenisPesanDataPaginate(1);
});

async function loadJenisPesanDataPaginate(page = 1) {
    currentPage = page;

    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search =
        document.getElementById("searchJenisPesan")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allJenisPesanPaginate(first: $first, page: $page, search: $search) {
                data {
                    id
                    nama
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
            allJenisPesanArsip {
                id
                nama
                deleted_at
            }
        }
    `;

    const [dataAktif, dataArsip] = await Promise.all([
        fetchGraphQL(queryAktif, { first: perPage, page, search }),
        fetchGraphQL(queryArsip),
    ]);

    const resultAktif = dataAktif?.allJenisPesanPaginate;
    cachedJenisPesan = resultAktif?.data || [];
    const arsipItems = dataArsip?.allJenisPesanArsip || [];

    renderJenisPesanTable(cachedJenisPesan, "dataJenisPesan", true);
    renderJenisPesanTable(arsipItems, "dataJenisPesanArsip", false);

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

function renderJenisPesanTable(items, tableId, isActive) {
    const jumlahKolom = isActive ? 3 : 4;

    renderTable(tableId, items, jumlahKolom, (item, index) => {
        const nomor = isActive
            ? (currentPage - 1) *
                  Number(document.getElementById("perPage")?.value || 10) +
              index +
              1
            : index + 1;

        if (isActive) {
            return `
                <tr>
                    <td class="border-b border-r border-black p-2 text-center">${nomor}</td>
                    <td class="border-b border-r border-black p-2">${item.nama}</td>
                    <td class="border-b border-black p-2">
                        <div class="flex items-center justify-center gap-2 text-sm">
                            <button onclick="openEditJenisPesanModal(${item.id})" class="rounded bg-yellow-500 px-2 py-1 text-white cursor-pointer">Edit</button>
                            <button onclick="arsipJenisPesan(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white cursor-pointer">Arsipkan</button>
                        </div>
                    </td>
                </tr>
            `;
        }

        return `
            <tr>
                <td class="border-b border-r border-black p-2 text-center">${nomor}</td>
                <td class="border-b border-r border-black p-2">${item.nama}</td>
                <td class="border-b border-r border-black p-2 text-center">${item.deleted_at ?? "-"}</td>
                <td class="border-b border-black p-2">
                    <div class="flex items-center justify-center gap-2 text-sm">
                        <button onclick="restoreJenisPesan(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white cursor-pointer">Restore</button>
                        <button onclick="forceDeleteJenisPesan(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white cursor-pointer">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipJenisPesan(id) {
    aksiById(
        "Yakin ingin mengarsipkan jenis pesan ini?",
        "deleteJenisPesan",
        id,
        () => loadJenisPesanDataPaginate(1),
    );
}

function restoreJenisPesan(id) {
    aksiById(
        "Kembalikan jenis pesan dari arsip?",
        "restoreJenisPesan",
        id,
        () => loadJenisPesanDataPaginate(1),
    );
}

function forceDeleteJenisPesan(id) {
    aksiById(
        "Yakin ingin menghapus jenis pesan secara permanen?",
        "forceDeleteJenisPesan",
        id,
        () => loadJenisPesanDataPaginate(1),
    );
}

function searchJenisPesan() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadJenisPesanDataPaginate(1);
        return;
    }

    cariData(
        "searchJenisPesan",
        "JenisPesanArsip",
        "JenisPesanArsipByNama",
        "id nama deleted_at",
        () => loadJenisPesanDataPaginate(1),
        (items) => renderJenisPesanTable(items, "dataJenisPesanArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadJenisPesanDataPaginate(currentPage - 1);
}

function nextPage() {
    loadJenisPesanDataPaginate(currentPage + 1);
}
