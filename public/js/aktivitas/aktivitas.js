let currentPage = 1;

document.addEventListener("DOMContentLoaded", () => {
    loadAktivitasDataPaginate(1);
    loadBagianOptions();
});

async function loadBagianOptions() {
    const query = `
        query {
            allBagian {
                id
                nama
            }
        }
    `;

    const data = await fetchGraphQL(query);
    const bagians = data?.allBagian || [];

    const addSelect = document.getElementById("addAktivitasBagianId");
    const editSelect = document.getElementById("editAktivitasBagianId");

    const optionsHtml =
        `<option value="">-- Pilih Bagian --</option>` +
        bagians.map((b) => `<option value="${b.id}">${b.nama}</option>`).join("");

    if (addSelect) addSelect.innerHTML = optionsHtml;
    if (editSelect) editSelect.innerHTML = optionsHtml;
}

async function loadAktivitasDataPaginate(page = 1) {
    currentPage = page;

    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search = document.getElementById("searchAktivitas")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allAktivitasPaginate(first: $first, page: $page, search: $search) {
                data {
                    id
                    bagian_id
                    no_wbs
                    nama
                    bagian {
                        id
                        nama
                    }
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
            allAktivitasArsip {
                id
                bagian_id
                no_wbs
                nama
                bagian {
                    id
                    nama
                }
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

    const resultAktif = dataAktif?.allAktivitasPaginate;
    const aktivitassAktif = resultAktif?.data || [];
    const aktivitassArsip = dataArsip?.allAktivitasArsip || [];

    renderAktivitasTable(aktivitassAktif, "dataAktivitas", true);
    renderAktivitasTable(aktivitassArsip, "dataAktivitasArsip", false);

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

function renderAktivitasTable(aktivitass, tableId, isActive) {
    const jumlahKolom = isActive ? 7 : 6;

    renderTable(tableId, aktivitass, jumlahKolom, (item, index) => {
        const nomor = isActive
            ? (currentPage - 1) *
                  Number(document.getElementById("perPage")?.value || 10) +
              index +
              1
            : index + 1;

        const namaBagian = item.bagian?.nama ?? "-";

        if (isActive) {
            return `
                <tr>
                    <td class="border-b border-r border-black p-2">${nomor}</td>
                    <td class="border-b border-r border-black p-2">${namaBagian}</td>
                    <td class="border-b border-r border-black p-2">${item.no_wbs}</td>
                    <td class="border-b border-r border-black p-2">${item.nama}</td>
                    <td class="border-b border-r border-black p-2">${formatTanggal(item.created_at ?? "-")}</td>
                    <td class="border-b border-r border-black p-2">${formatTanggal(item.updated_at ?? "-")}</td>
                    <td class="border-b border-black p-2">
                        <div class="flex items-center justify-center gap-2 text-sm">
                            <button onclick="openEditAktivitasModal(${item.id}, '${item.bagian_id}', '${item.no_wbs}', '${item.nama}')" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipAktivitas(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
                        </div>
                    </td>
                </tr>
            `;
        }

        return `
            <tr>
                <td class="border-b border-r border-black p-2">${nomor}</td>
                <td class="border-b border-r border-black p-2">${namaBagian}</td>
                <td class="border-b border-r border-black p-2">${item.no_wbs}</td>
                <td class="border-b border-r border-black p-2">${item.nama}</td>
                <td class="border-b border-r border-black p-2">${item.deleted_at ?? "-"}</td>
                <td class="border-b border-black p-2">
                    <div class="flex items-center justify-center gap-2 text-sm">
                        <button onclick="restoreAktivitas(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteAktivitas(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipAktivitas(id) {
    aksiById("Yakin ingin mengarsip data ini?", "deleteAktivitas", id, () =>
        loadAktivitasDataPaginate(1),
    );
}

function restoreAktivitas(id) {
    aksiById("Kembalikan data dari arsip?", "restoreAktivitas", id, () =>
        loadAktivitasDataPaginate(1),
    );
}

function forceDeleteAktivitas(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen?",
        "forceDeleteAktivitas",
        id,
        () => loadAktivitasDataPaginate(1),
    );
}

function searchAktivitas() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadAktivitasDataPaginate(1);
        return;
    }

    cariData(
        "searchAktivitas",
        "AktivitasArsip",
        "AktivitasArsipByNama",
        "id bagian_id no_wbs nama bagian { id nama } deleted_at",
        () => loadAktivitasDataPaginate(1),
        (items) => renderAktivitasTable(items, "dataAktivitasArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadAktivitasDataPaginate(currentPage - 1);
}

function nextPage() {
    loadAktivitasDataPaginate(currentPage + 1);
}
