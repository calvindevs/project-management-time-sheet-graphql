function openEditUserProfileModal(id) {
    const item = cachedProfiles.find((p) => Number(p.id) === Number(id));
    if (!item) return;

    document.getElementById("editId").value = item.id;
    document.getElementById("editUserName").value = item.user?.name || "";
    document.getElementById("editUserEmail").value = item.user?.email || "";
    document.getElementById("editUserPassword").value = "";
    document.getElementById("editProfileNrp").value = item.nrp || "";
    document.getElementById("editProfileNamaLengkap").value =
        item.nama_lengkap || "";
    document.getElementById("editProfileBagianId").value = item.bagian_id || "";
    document.getElementById("editProfileLevelId").value = item.level_id || "";
    document.getElementById("editProfileStatusId").value = item.status_id || "";
    document.getElementById("editProfileAlamat").value = item.alamat || "";
    document.getElementById("editProfileFoto").value = "";

    const preview = document.getElementById("editFotoPreview");
    const placeholder = document.getElementById("editFotoPlaceholder");
    const fileNameEl = document.getElementById("editFotoFileName");
    const clearBtn = document.getElementById("editFotoClearBtn");

    if (clearBtn) clearBtn.classList.add("hidden");
    if (fileNameEl) {
        fileNameEl.textContent =
            "Biarkan kosong jika tidak ingin mengganti foto";
        fileNameEl.classList.remove("text-slate-700", "font-medium");
        fileNameEl.classList.add("text-slate-500");
    }

    if (item.foto) {
        if (preview) {
            preview.src = item.foto;
            preview.classList.remove("hidden");
        }
        if (placeholder) {
            placeholder.classList.add("hidden");
        }
    } else {
        if (preview) {
            preview.src = "";
            preview.classList.add("hidden");
        }
        if (placeholder) {
            placeholder.classList.remove("hidden");
        }
    }

    openModal("modalEdit", "editUserName");
}

function closeEditUserProfileModal() {
    closeModal("modalEdit", [
        "editUserName",
        "editUserEmail",
        "editUserPassword",
        "editProfileNrp",
        "editProfileNamaLengkap",
        "editProfileBagianId",
        "editProfileLevelId",
        "editProfileStatusId",
        "editProfileFoto",
        "editProfileAlamat",
    ]);
    const preview = document.getElementById("editFotoPreview");
    if (preview) {
        preview.src = "";
        preview.classList.add("hidden");
    }
}

async function updateUserProfile(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const name = document.getElementById("editUserName").value.trim();
    const email = document.getElementById("editUserEmail").value.trim();
    const password = document.getElementById("editUserPassword").value;
    const nrp = document.getElementById("editProfileNrp").value.trim();
    const nama_lengkap = document
        .getElementById("editProfileNamaLengkap")
        .value.trim();
    const bagian_id = document.getElementById("editProfileBagianId").value;
    const level_id = document.getElementById("editProfileLevelId").value;
    const status_id = document.getElementById("editProfileStatusId").value;
    const fotoFile =
        document.getElementById("editProfileFoto").files[0] || null;
    const alamat = document.getElementById("editProfileAlamat").value.trim();

    if (
        !name ||
        !email ||
        !nrp ||
        !nama_lengkap ||
        !bagian_id ||
        !level_id ||
        !status_id
    ) {
        return alert("Inputan wajib tidak boleh kosong");
    }

    const mutation = `
        mutation($id: ID!, $input: UpdateUserWithProfileInput!) {
            updateUserWithProfile(id: $id, input: $input) {
                id
                nama_lengkap
                foto
            }
        }
    `;

    const variables = {
        id,
        input: {
            name,
            email,
            password: password || null,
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

    closeEditUserProfileModal();
    loadUserProfileDataPaginate(currentPage);
}
