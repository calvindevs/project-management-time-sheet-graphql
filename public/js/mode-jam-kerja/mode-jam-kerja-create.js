function openAddModeJamKerjaModal() {
    console.log("test");
    openModal("modalAdd", "addModeJamKerjaNama");
}

function closeAddModeJamKerjaModal() {
    closeModal("modalAdd", ["addModeJamKerjaNama"]);
}

async function createModeJamKerja(event) {
    event.preventDefault();
    const nama = document.getElementById("addModeJamKerjaNama").value.trim();
    if (!nama) {
        alert("Nama wajib diisi");
        return;
    }

    const mutation = `
        mutation {
            createModeJamKerja(input: {nama: "${nama}"}) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeAddModeJamKerjaModal();
    loadModeJamKerjaDataPaginate(currentPage);
}
