function openEditModeJamKerjaModal(id, nama) {
    document.getElementById("editId").value = id;
    document.getElementById("editModeJamKerjaNama").value = nama;
    openModal("modalEdit", "editModeJamKerjaNama");
}

function closeEditModeJamKerjaModal() {
    closeModal("modalEdit", ["editModeJamKerjaNama"]);
}

async function updateModeJamKerja(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const newNama = document.getElementById("editModeJamKerjaNama").value.trim();
    if (!newNama) return alert("Inputan tidak boleh kosong");

    const mutation = `
        mutation {
            updateModeJamKerja(id: ${id}, input: {nama: "${newNama}"}){
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeEditModeJamKerjaModal();
    loadModeJamKerjaDataPaginate(currentPage);
}
