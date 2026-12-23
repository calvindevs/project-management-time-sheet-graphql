function openEditJenisPesanModal(id) {
    const item = cachedJenisPesan.find((j) => Number(j.id) === Number(id));
    if (!item) return;

    document.getElementById("editId").value = item.id;
    document.getElementById("editJenisPesanNama").value = item.nama || "";

    openModal("modalEdit", "editJenisPesanNama");
}

function closeEditJenisPesanModal() {
    closeModal("modalEdit", ["editJenisPesanNama"]);
}

async function updateJenisPesan(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const nama = document.getElementById("editJenisPesanNama").value.trim();

    if (!nama) {
        alert("Nama jenis pesan tidak boleh kosong");
        return;
    }

    const mutation = `
        mutation($id: ID!, $input: UpdateJenisPesanInput!) {
            updateJenisPesan(id: $id, input: $input) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation, { id, input: {nama} });

    closeEditJenisPesanModal();
    loadJenisPesanDataPaginate(currentPage);
}
