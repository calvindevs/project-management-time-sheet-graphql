let currentPage = 1;
let cachedProyek = [];
let allUsersOptions = [];
let allBagianOptions = [];

document.addEventListener("DOMContentLoaded", () => {
    loadProyekDataPaginate(1);
    loadProyekFormOptions();
});

async function loadProyekFormOptions() {
    const query = `
        query {
            allUserProfiles {
                id
                nrp
                nama_lengkap
                bagian { nama }
            }
            allBagian {
                id
                nama
            }
        }
    `;

    const data = await fetchGraphQL(query);
    allUsersOptions = data?.allUserProfiles || [];
    allBagianOptions = data?.allBagian || [];

    renderTeamChecklist("addTeamList", "addTeamCheckbox", []);
    renderTeamChecklist("editTeamList", "editTeamCheckbox", []);
}

function renderTeamChecklist(containerId, checkboxName, selectedIds = []) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const selectedSet = new Set(selectedIds.map((id) => String(id)));

    if (allUsersOptions.length === 0) {
        container.innerHTML = `<p class="text-xs text-slate-400 col-span-2">Belum ada data pengguna.</p>`;
        return;
    }

    container.innerHTML = allUsersOptions
        .map((u) => {
            const checked = selectedSet.has(String(u.id)) ? "checked" : "";
            const labelText = `${u.nama_lengkap} (${u.nrp})${u.bagian?.nama ? " - " + u.bagian.nama : ""}`;
            return `
                <label data-search="${labelText.toLowerCase()}"
                    class="flex items-center gap-2 rounded border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs cursor-pointer hover:bg-blue-50">
                    <input type="checkbox" name="${checkboxName}" value="${u.id}" ${checked} class="rounded text-blue-600">
                    <span class="truncate">${labelText}</span>
                </label>
            `;
        })
        .join("");
}

function filterTeamChecklist(inputId, containerId) {
    const keyword =
        document.getElementById(inputId)?.value.toLowerCase().trim() || "";
    const labels = document.querySelectorAll(`#${containerId} label`);
    labels.forEach((lbl) => {
        const text = lbl.getAttribute("data-search") || "";
        lbl.classList.toggle("hidden", !text.includes(keyword));
    });
}

function addKeteranganRow(containerId, selectedBagianId = "", tanggal = "") {
    const container = document.getElementById(containerId);
    if (!container) return;

    const optionsHtml =
        `<option value="">-- Pilih Bagian --</option>` +
        allBagianOptions
            .map(
                (b) =>
                    `<option value="${b.id}" ${String(b.id) === String(selectedBagianId) ? "selected" : ""}>${b.nama}</option>`,
            )
            .join("");

    const row = document.createElement("div");
    row.className = "keterangan-row flex items-center gap-2";
    row.innerHTML = `
        <select class="ket-bagian block w-1/2 rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs" required>
            ${optionsHtml}
        </select>
        <input type="date" value="${tanggal || ""}"
            class="ket-tanggal block w-1/2 rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs" required>
        <button type="button" onclick="this.parentElement.remove()"
            class="cursor-pointer rounded bg-red-100 px-2 py-1 text-xs font-bold text-red-600 hover:bg-red-200">
            ✕
        </button>
    `;
    container.appendChild(row);
}

function collectKeteranganRows(containerId) {
    const rows = document.querySelectorAll(`#${containerId} .keterangan-row`);
    const result = [];
    rows.forEach((row) => {
        const bagian_id = row.querySelector(".ket-bagian")?.value;
        const tanggal = row.querySelector(".ket-tanggal")?.value;
        if (bagian_id && tanggal) {
            result.push({ bagian_id, tanggal });
        }
    });
    return result;
}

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
                    proyekUser {
                        id
                        user_profile_id
                        userProfile { id nama_lengkap nrp }
                    }
                    keterangan {
                        id
                        bagian_id
                        tanggal
                        bagian { id nama }
                    }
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
    cachedProyek = resultAktif?.data || [];
    const proyeksArsip = dataArsip?.allProyekArsip || [];

    renderProyekTable(cachedProyek, "dataProyek", true);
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
    const jumlahKolom = isActive ? 10 : 7;

    renderTable(tableId, proyeks, jumlahKolom, (item, index) => {
        const nomor = isActive
            ? (currentPage - 1) *
                  Number(document.getElementById("perPage")?.value || 10) +
              index +
              1
            : index + 1;

        if (isActive) {
            const timList = (item.proyekUser || [])
                .map((pu) => pu.userProfile?.nama_lengkap)
                .filter(Boolean);
            const timHtml =
                timList.length > 0
                    ? timList
                          .map(
                              (n) =>
                                  `<span class="inline-block rounded bg-blue-100 text-blue-800 text-xs px-1.5 py-0.5 mr-1 mb-1">${n}</span>`,
                          )
                          .join("")
                    : `<span class="text-xs text-slate-400">-</span>`;

            const ketList = (item.keterangan || [])
                .map((k) => `${k.bagian?.nama ?? "-"} (${k.tanggal})`)
                .join(", ");

            return `
                <tr>
                    <td class="border-b border-r border-black p-2">${nomor}</td>
                    <td class="border-b border-r border-black p-2">${item.kode}</td>
                    <td class="border-b border-r border-black p-2">${item.nama}</td>
                    <td class="border-b border-r border-black p-2">${item.tanggal}</td>
                    <td class="border-b border-r border-black p-2">${item.nama_sekolah}</td>
                    <td class="border-b border-r border-black p-2">${timHtml}</td>
                    <td class="border-b border-r border-black p-2 text-xs">${ketList || "-"}</td>
                    <td class="border-b border-black p-2">
                        <div class="flex items-center justify-center gap-2 text-sm">
                            <button onclick="openEditProyekModal(${item.id})" class="rounded bg-yellow-500 px-2 py-1 text-white cursor-pointer">Edit</button>
                            <button onclick="arsipProyek(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white cursor-pointer">Arsipkan</button>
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
                        <button onclick="restoreProyek(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white cursor-pointer">Restore</button>
                        <button onclick="forceDeleteProyek(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white cursor-pointer">Hapus Permanen</button>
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
