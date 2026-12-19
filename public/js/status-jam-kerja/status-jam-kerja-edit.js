function openEditStatusJamKerjaModal(id, nama) {
    document.getElementById("editId").value = id;
    document.getElementById("editStatusJamKerjaNama").value = nama;
    openModal("modalEdit", "editStatusJamKerjaNama");
}

function closeEditStatusJamKerjaModal() {
    closeModal("modalEdit", ["editStatusJamKerjaNama"]);
}

async function updateStatusJamKerja(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const newNama = document
        .getElementById("editStatusJamKerjaNama")
        .value.trim();
    if (!newNama) return alert("Inputan tidak boleh kosong");

    const mutation = `
        mutation {
            updateStatusJamKerja(id: ${id}, input: {nama: "${newNama}"}){
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeEditStatusJamKerjaModal();
    loadStatusJamKerjaDataPaginate(currentPage);
}
