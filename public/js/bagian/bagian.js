document.addEventListener("DOMContentLoaded", () => loadData());

async function loadData(queryType = "all") {
    let query;
    const searchValue = document.getElementById("search").value.trim();

    if (queryType === "search" && searchValue) {
        if (!isNaN(searchValue)) {
            query = `
                query {
                    bagian(id: ${searchValue}){
                        id
                        nama    
                        created_at
                        updated_at
                    }
                }
            `;
        } else {
            query = `
                query {
                    bagianByNama(nama: "%${searchValue}%"){
                        id
                        nama
                        created_at
                        updated_at
                    }
                }
            `;
        }
    } else {
        query = `
            query {
                allBagian {
                    id
                    nama
                    created_at
                    updated_at
                }
            }
        `;
    }

    const res = await fetch("/graphql", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ query }),
    });

    const data = await res.json();
    const tbody = document.getElementById("dataBagian");
    tbody.innerHTML = "";

    let items = [];
    if (data.data.allBagian) items = data.data.allBagian;
    if (data.data.bagianByNama) items = data.data.bagianByNama;
    if (data.data.bagian) items = data.data.bagian;

    if (items.length === 0) {
        tbody.innerHTML = `<tr>
            <td colspan="5" class="text-center p-2">
                Data Tidak Ditemukan
            </td>
        </tr>`;
        return;
    }

    items.forEach((item, index) => {
        if (!item) return;

        tbody.innerHTML += `
            <tr class="text-slate-700">
                <td class="border p-2">${index + 1}</td>
                <td class="border p-2">${item.nama}</td>
                <td class="border p-2">${item.created_at}</td>
                <td class="border p-2">${item.updated_at}</td>
                <td class="border p-2">
                    <div class="flex items-center justify-center gap-2 text-sm">
                        <button onclick="openEditModal(${item.id}, '${item.nama}')" class="bg-yellow-500 text-slate-200 font-semibold px-3 py-1 rounded">Edit</button>
                        <button onclick="hapusBagian(${item.id})" class="bg-red-500 text-slate-200 font-semibold px-3 py-1 rounded">Hapus</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function searchBagian() {
    loadData("search");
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
    loadData();
}
