async function openAddProyekModal() {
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
    ]);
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

    const mutation = `
        mutation {
            createProyek(input: {kode: "${kode}", nama: "${nama}", tanggal: "${tanggal}", nama_sekolah: "${nama_sekolah}"}) {
                id
                kode
                nama
                tanggal
                nama_sekolah
            }
        }
    `;

    await fetchGraphQL(mutation);

    closeAddProyekModal();
    loadProyekDataPaginate(currentPage);
}
