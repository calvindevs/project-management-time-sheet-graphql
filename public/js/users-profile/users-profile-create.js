function openAddUserProfileModal() {
    openModal("modalAdd", "addUserName");
}

function closeAddUserProfileModal() {
    closeModal("modalAdd", [
        "addUserName",
        "addUserEmail",
        "addUserPassword",
        "addProfileNrp",
        "addProfileNamaLengkap",
        "addProfileBagianId",
        "addProfileLevelId",
        "addProfileStatusId",
        "addProfileFoto",
        "addProfileAlamat",
    ]);
    const preview = document.getElementById("addFotoPreview");
    if (preview) {
        preview.src = "";
        preview.classList.add("hidden");
    }
}

async function createUserProfile(event) {
    event.preventDefault();
    const name = document.getElementById("addUserName").value.trim();
    const email = document.getElementById("addUserEmail").value.trim();
    const password = document.getElementById("addUserPassword").value;
    const nrp = document.getElementById("addProfileNrp").value.trim();
    const nama_lengkap = document
        .getElementById("addProfileNamaLengkap")
        .value.trim();
    const bagian_id = document.getElementById("addProfileBagianId").value;
    const level_id = document.getElementById("addProfileLevelId").value;
    const status_id = document.getElementById("addProfileStatusId").value;
    const fotoFile = document.getElementById("addProfileFoto").files[0] || null;
    const alamat = document.getElementById("addProfileAlamat").value.trim();

    if (
        !name ||
        !email ||
        !password ||
        !nrp ||
        !nama_lengkap ||
        !bagian_id ||
        !level_id ||
        !status_id
    ) {
        alert("Semua field wajib diisi");
        return;
    }

    const mutation = `
        mutation($input: CreateUserWithProfileInput!) {
            createUserWithProfile(input: $input) {
                id
                nama_lengkap
                foto
            }
        }
    `;

    const variables = {
        input: {
            name,
            email,
            password,
            nrp,
            nama_lengkap,
            bagian_id,
            level_id,
            status_id,
            foto: null,
            alamat: alamat || null,
        },
    };

    await fetchGraphQLUpload(
        mutation,
        variables,
        "variables.input.foto",
        fotoFile,
    );

    closeAddUserProfileModal();
    loadUserProfileDataPaginate(currentPage);
}
