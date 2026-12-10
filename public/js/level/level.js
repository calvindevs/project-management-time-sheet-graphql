document.addEventListener("DOMContentLoaded", () => loadLevelData());
async function loadLevelData() {
    const dataAktif = await fetchGraphQL(
        `
        query {
            allLevel {
                id
                nama
                created_at
                updated_at
            }
        }
    `,
    );

    const dataArsip = await fetchGraphQL(
        `
        query {
            allLevelArsip {
                id
                nama
                created_at
                updated_at
                deleted_at
            }
        }
    `,
    );

    renderLevelTable(dataAktif?.allLevel || [], "dataLevel", true);
    renderLevelTable(dataArsip?.allLevelArsip || [], "dataLevelArsip", false);
}

function renderLevelTable(levels, tableId, isActive) {
    const jumlahKolom = isActive ? 5 : 4;
    renderTable(tableId, levels, 5, (item, index) => {
        if (isActive) {
            return `
                <tr>
                    <td class="border-b border-r border-black p-2">${index + 1}</td>
                    <td class="border-b border-r border-black p-2">${item.nama}</td>
                    <td class="border-b border-r border-black p-2">${item.created_at ?? "-"}</td>
                    <td class="border-b border-r border-black p-2">${item.updated_at ?? "-"}</td>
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
                <td class="border-b border-r border-black p-2">${index + 1}</td>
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
    aksiById(
        "Yakin ingin mengarsip data ini ?",
        "deleteLevel",
        id,
        loadLevelData,
    );
}

function restoreLevel(id) {
    aksiById("kembalikan dari arsip ?", "restoreLevel", id, loadLevelData);
}

function forceDeleteLevel(id) {
    aksiById(
        "Yakin ingin menghapus data secara permanen ?",
        "forceDeleteLevel",
        id,
        loadLevelData,
    );
}

function searchLevel() {
    const isArsip = !document
        .getElementById("tableArsip")
        .classList.contains("hidden");

    if (isArsip) {
        cariData(
            "searchLevel",
            "levelArsip",
            "levelArsipByNama",
            "id nama deleted_at",
            loadLevelData,
            (items) => renderLevelTable(items, "dataLevelArsip", false),
        );
    } else {
        cariData(
            "searchLevel",
            "level",
            "levelByNama",
            "id nama created_at updated_at",
            loadLevelData,
            (items) => renderLevelTable(items, "dataLevel", true),
        );
    }
}
