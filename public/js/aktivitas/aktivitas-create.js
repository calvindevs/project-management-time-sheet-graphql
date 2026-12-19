function openAddAktivitasModal() {
    openModal("modalAdd", "addAktivitasBagianId");
    const noWbsInput = document.getElementById("addAktivitasNoWbs");
    if (noWbsInput) noWbsInput.value = "";
}

async function generateNoWbsByBagian() {
    const bagianId = document.getElementById("addAktivitasBagianId")?.value;
    const noWbsInput = document.getElementById("addAktivitasNoWbs");

    if (!noWbsInput) return;

    if (!bagianId) {
        noWbsInput.value = "";
        return;
    }

    noWbsInput.value = "Memuat...";

    const query = `
        query($bagian_id: ID!) {
            generateNoWbs(bagian_id: $bagian_id)
        }
    `;

    const data = await fetchGraphQL(query, { bagian_id: bagianId });
    noWbsInput.value = data?.generateNoWbs || "";
}

function closeAddAktivitasModal() {
    closeModal("modalAdd", [
        "addAktivitasBagianId",
        "addAktivitasNoWbs",
        "addAktivitasNama",
    ]);
}

async function createAktivitas(event) {
    event.preventDefault();
    const bagian_id = document.getElementById("addAktivitasBagianId").value;
    const no_wbs = document.getElementById("addAktivitasNoWbs").value.trim();
    const nama = document.getElementById("addAktivitasNama").value.trim();

    if (!bagian_id || !no_wbs || !nama) {
        alert("Semua field wajib diisi");
        return;
    }

    const mutation = `
        mutation {
            createAktivitas(input: {bagian_id: ${bagian_id}, no_wbs: "${no_wbs}", nama: "${nama}"}) {
                id
                bagian_id
                no_wbs
                nama
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeAddAktivitasModal();
    loadAktivitasDataPaginate(currentPage);
}
