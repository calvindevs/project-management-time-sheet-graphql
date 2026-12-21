function openAddJenisPesanModal() {
    openModal("modalAdd", "addJenisPesanNama");
}

function closeAddJenisPesanModal() {
    closeModal("modalAdd", ["addJenisPesanNama"]);
}

async function createJenisPesan(event) {
    event.preventDefault();
    const nama = document.getElementById("addJenisPesanNama").value.trim();

    if (!nama) {
        alert("Nama jenis pesan wajib diisi");
        return;
    }

    const mutation = `
        mutation($nama: String!) {
            createJenisPesan(nama: $nama) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation, { nama });

    closeAddJenisPesanModal();
    loadJenisPesanDataPaginate(currentPage);
}
