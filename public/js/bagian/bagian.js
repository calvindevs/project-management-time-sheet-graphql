let currentPage = 1;
document.addEventListener("DOMContentLoaded", () => loadDataPaginate());

async function loadDataPaginate(page = 1) {
    currentPage = page;
    const perPage = document.getElementById("perPage")?.value || 10;
    const searchValue = document.getElementById("search")?.value.trim() || "";

    const query = `
        query($first: Int, $page: Int, $search: String) {
            allBagianPaginate(first: $first, page: $page, search: $search) {
                data {
                    id
                    nama
                    created_at
                    updated_at
                }

                paginatorInfo {
                    currentPage
                    lastPage
                    total
                    hasMorePage
                }
            }
        }
    `;

    const variables = {
        first: parseInt(perPage),
        page,
        search: searchValue,
    };

    const res = await fetch("/graphql", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
        },
        body: JSON.stringify({ query, variables }),
    });

    const data = await res.json();

    const tbody = document.getElementById("dataBagian");
    tbody.innerHTML = "";

    const result = data.data.allBagianPaginate;
    const items = result.data;
    const pageInfo = result.paginatorInfo;

    if (!items || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan=5 class="border-b border-black p-3 text-center text-gray-500">
                    Tidak Ada Data
                </td>
            </tr>
        `;
        document.getElementById("pageInfo").innerText = "Tidak Ada Data";
        return;
    }

    items.forEach((item, index) => {
        tbody.innerHTML += `
            <tr>
                <td class="border p-2">${index + 1}</td>
                <td class="border p-2">${item.nama}</td>
                <td class="border p-2">${item.created_at}</td>
                <td class="border p-2">${item.updated_at}</td>
                <td class="border p-2 flex items-center justify-center gap-2 text-sm">
                    <button onclick="openEditModal(${item.id}, '${item.nama}')" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</button>
                    <button onclick="hapusBagian(${item.id})" class="bg-red-500 text-white px-2 py-1 rounded">Hapus </button>
                </td>
            </tr>
        `;
    });

    document.getElementById("pageInfo").innerText =
        `Halaman ${pageInfo.currentPage} dari ${pageInfo.lastPage} (Total: ${pageInfo.total})`;

    document.getElementById("prevBtn").disabled = pageInfo.currentPage <= 1;
    document.getElementById("nextBtn").disabled = !pageInfo.hasMorePage;
}

function searchBagian() {
    loadDataPaginate(1);
}

function prevPage() {
    if (currentPage > 1) loadDataPaginate(currentPage - 1);
}

function nextPage() {
    loadDataPaginate(currentPage + 1);
}

async function hapusBagian(id) {
    if (!confirm("Yakin ingin menghapus data ini?")) return;
    const mutation = `
        mutation {
            deleteBagian(id: ${id}) {
                id
            }
        }
    `;

    await fetch("/graphql", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ query: mutation }),
    });
    loadDataPaginate(currentPage);
}
