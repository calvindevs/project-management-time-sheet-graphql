function openAddStatusJamKerjaModal() {
    console.log("test");
    openModal("modalAdd", "addStatusJamKerjaNama");
}

function closeAddStatusJamKerjaModal() {
    closeModal("modalAdd", ["addStatusJamKerjaNama"]);
}

async function createStatusJamKerja(event) {
    event.preventDefault();
    const nama = document.getElementById("addStatusJamKerjaNama").value.trim();
    if (!nama) {
        alert("Nama wajib diisi");
        return;
    }

    const mutation = `
        mutation {
            createStatusJamKerja(input: {nama: "${nama}"}) {
                id
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeAddStatusJamKerjaModal();
    loadStatusJamKerjaDataPaginate(currentPage);
}
