function openEditStatusModal(id, nama) {
    document.getElementById("editId").value = id;
    document.getElementById("editStatusNama").value = nama;
    openModal("modalEdit", "editStatusNama");
}

function closeEditStatusModal() {
    closeModal("modalEdit", ["editStatusNama"]);
}

async function updateStatus(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const newNama = document.getElementById("editStatusNama").value.trim();
    if (!newNama) return alert("Inputan tidak boleh kosong");

    const mutation = `
        mutation {
            updateStatus(id: ${id}, input: {nama: "${newNama}"}){
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeEditStatusModal();
    loadStatusDataPaginate(currentPage);
}
