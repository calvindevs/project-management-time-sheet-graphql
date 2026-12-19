function openEditProyekModal(id, kode, nama, tanggal, nama_sekolah) {
    document.getElementById("editId").value = id;
    document.getElementById("editProyekKode").value = kode;
    document.getElementById("editProyekNama").value = nama;
    document.getElementById("editProyekTanggal").value = tanggal;
    document.getElementById("editProyekNamaSekolah").value = nama_sekolah;
    openModal("modalEdit", "editProyekKode");
}

function closeEditProyekModal() {
    closeModal("modalEdit", [
        "editProyekKode",
        "editProyekNama",
        "editProyekTanggal",
        "editProyekNamaSekolah",
    ]);
}

async function updateProyek(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const newKode = document.getElementById("editProyekKode").value.trim();
    const newNama = document.getElementById("editProyekNama").value.trim();
    const newTanggal = document.getElementById("editProyekTanggal").value;
    const newNamaSekolah = document
        .getElementById("editProyekNamaSekolah")
        .value.trim();

    if (!newKode || !newNama || !newTanggal || !newNamaSekolah) {
        return alert("Inputan tidak boleh kosong");
    }

    const mutation = `
        mutation {
            updateProyek(id: ${id}, input: {kode: "${newKode}", nama: "${newNama}", tanggal: "${newTanggal}", nama_sekolah: "${newNamaSekolah}"}) {
                id
                kode
                nama
                tanggal
                nama_sekolah
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeEditProyekModal();
    loadProyekDataPaginate(currentPage);
}
