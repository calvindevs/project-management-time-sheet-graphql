function openAddStatusModal() {
    console.log("test");
    openModal("modalAdd", "addStatusNama");
}

function closeAddStatusModal() {
    closeModal("modalAdd", ["addStatusNama"]);
}

async function createStatus(event) {
    event.preventDefault();
    const nama = document.getElementById("addStatusNama").value.trim();
    if (!nama) {
        alert("Nama wajib diisi");
        return;
    }

    const mutation = `
        mutation {
            createStatus(input: {nama: "${nama}"}) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeAddStatusModal();
    loadStatusDataPaginate(currentPage);
}
