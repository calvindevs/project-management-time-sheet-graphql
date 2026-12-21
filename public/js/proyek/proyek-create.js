async function openAddProyekModal() {
    renderTeamChecklist("addTeamList", "addTeamCheckbox", []);
    const ketContainer = document.getElementById("addKeteranganContainer");
    if (ketContainer) ketContainer.innerHTML = "";

    openModal("modalAdd", "addProyekKode");
    const kodeInput = document.getElementById("addProyekKode");
    if (kodeInput) kodeInput.value = "Memuat...";

    const query = `
        query {
            generateKodeProyek
        }
    `;

    const data = await fetchGraphQL(query);
    if (kodeInput && data?.generateKodeProyek) {
        kodeInput.value = data.generateKodeProyek;
    }
}

function closeAddProyekModal() {
    closeModal("modalAdd", [
        "addProyekKode",
        "addProyekNama",
        "addProyekTanggal",
        "addProyekNamaSekolah",
        "filterAddTeam",
    ]);
    const ketContainer = document.getElementById("addKeteranganContainer");
    if (ketContainer) ketContainer.innerHTML = "";
}

async function createProyek(event) {
    event.preventDefault();
    const kode = document.getElementById("addProyekKode").value.trim();
    const nama = document.getElementById("addProyekNama").value.trim();
    const tanggal = document.getElementById("addProyekTanggal").value;
    const nama_sekolah = document
        .getElementById("addProyekNamaSekolah")
        .value.trim();

    if (!kode || !nama || !tanggal || !nama_sekolah) {
        alert("Semua field wajib diisi");
        return;
    }

    const user_profile_ids = Array.from(
        document.querySelectorAll('input[name="addTeamCheckbox"]:checked'),
    ).map((el) => el.value);

    const keterangans = collectKeteranganRows("addKeteranganContainer");

    const mutation = `
        mutation($input: CreateProyekInput!) {
            createProyek(input: $input) {
                id
                kode
                nama
                tanggal
                nama_sekolah
            }
        }
    `;

    await fetchGraphQL(mutation, {
        input: {
            kode,
            nama,
            tanggal,
            nama_sekolah,
            user_profile_ids,
            keterangans,
        },
    });

    closeAddProyekModal();
    loadProyekDataPaginate(currentPage);
}
