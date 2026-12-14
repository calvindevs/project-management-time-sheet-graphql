function openAddLevelModal() {
    console.log("test");
    openModal("modalAdd", "addLevelNama");
}

function closeAddLevelModal() {
    closeModal("modalAdd", ["addLevelNama"]);
}

async function createLevel(event) {
    event.preventDefault();
    const nama = document.getElementById("addLevelNama").value.trim();
    if (!nama) {
        alert("Nama wajib diisi");
        return;
    }

    const mutation = `
        mutation {
            createLevel(input: {nama: "${nama}"}) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeAddLevelModal();
    loadLevelDataPaginate(currentPage);
}
