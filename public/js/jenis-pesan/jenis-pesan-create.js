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
        mutation($input: CreateJenisPesanInput!) {
            createJenisPesan(input: $input) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation, {
        input: { nama },
    });

    closeAddJenisPesanModal();
    loadJenisPesanDataPaginate(currentPage);
}
