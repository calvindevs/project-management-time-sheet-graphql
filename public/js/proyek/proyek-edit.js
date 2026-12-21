function openEditProyekModal(id) {
    const item = cachedProyek.find((p) => Number(p.id) === Number(id));
    if (!item) return;

    document.getElementById("editId").value = item.id;
    document.getElementById("editProyekKode").value = item.kode || "";
    document.getElementById("editProyekNama").value = item.nama || "";
    document.getElementById("editProyekTanggal").value = item.tanggal || "";
    document.getElementById("editProyekNamaSekolah").value =
        item.nama_sekolah || "";

    const selectedUserIds = (item.proyekUser || []).map(
        (pu) => pu.user_profile_id,
    );
    renderTeamChecklist("editTeamList", "editTeamCheckbox", selectedUserIds);

    const ketContainer = document.getElementById("editKeteranganContainer");
    if (ketContainer) {
        ketContainer.innerHTML = "";
        (item.keterangan || []).forEach((k) => {
            addKeteranganRow("editKeteranganContainer", k.bagian_id, k.tanggal);
        });
    }

    openModal("modalEdit", "editProyekKode");
}

function closeEditProyekModal() {
    closeModal("modalEdit", [
        "editProyekKode",
        "editProyekNama",
        "editProyekTanggal",
        "editProyekNamaSekolah",
        "filterEditTeam",
    ]);
    const ketContainer = document.getElementById("editKeteranganContainer");
    if (ketContainer) ketContainer.innerHTML = "";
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

    const user_profile_ids = Array.from(
        document.querySelectorAll('input[name="editTeamCheckbox"]:checked'),
    ).map((el) => el.value);

    const keterangans = collectKeteranganRows("editKeteranganContainer");

    const mutation = `
        mutation($id: ID!, $input: UpdateProyekInput!) {
            updateProyek(id: $id, input: $input) {
                id
                kode
                nama
                tanggal
                nama_sekolah
            }
        }
    `;

    await fetchGraphQL(mutation, {
        id,
        input: {
            kode: newKode,
            nama: newNama,
            tanggal: newTanggal,
            nama_sekolah: newNamaSekolah,
            user_profile_ids,
            keterangans,
        },
    });

    closeEditProyekModal();
    loadProyekDataPaginate(currentPage);
}
