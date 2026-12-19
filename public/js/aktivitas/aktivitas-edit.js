function openEditAktivitasModal(id, bagian_id, no_wbs, nama) {
    document.getElementById("editId").value = id;
    document.getElementById("editAktivitasBagianId").value = bagian_id;
    document.getElementById("editAktivitasNoWbs").value = no_wbs;
    document.getElementById("editAktivitasNama").value = nama;
    openModal("modalEdit", "editAktivitasBagianId");
}

function closeEditAktivitasModal() {
    closeModal("modalEdit", [
        "editAktivitasBagianId",
        "editAktivitasNoWbs",
        "editAktivitasNama",
    ]);
}

async function updateAktivitas(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const newBagianId = document.getElementById("editAktivitasBagianId").value;
    const newNoWbs = document.getElementById("editAktivitasNoWbs").value.trim();
    const newNama = document.getElementById("editAktivitasNama").value.trim();

    if (!newBagianId || !newNoWbs || !newNama) {
        return alert("Inputan tidak boleh kosong");
    }

    const mutation = `
        mutation {
            updateAktivitas(id: ${id}, input: {bagian_id: ${newBagianId}, no_wbs: "${newNoWbs}", nama: "${newNama}"}) {
                id
                bagian_id
                no_wbs
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeEditAktivitasModal();
    loadAktivitasDataPaginate(currentPage);
}
