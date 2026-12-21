let currentPage = 1;
let cachedProfiles = [];

document.addEventListener("DOMContentLoaded", () => {
    loadUserProfileDataPaginate(1);
    loadDropdownOptions();
});

async function loadDropdownOptions() {
    const query = `
        query {
            allBagian { id nama }
            allLevel { id nama }
            allStatus { id nama }
        }
    `;

    const data = await fetchGraphQL(query);

    const fillSelect = (addId, editId, items, placeholder) => {
        const html =
            `<option value="">${placeholder}</option>` +
            (items || [])
                .map((i) => `<option value="${i.id}">${i.nama}</option>`)
                .join("");
        const addEl = document.getElementById(addId);
        const editEl = document.getElementById(editId);
        if (addEl) addEl.innerHTML = html;
        if (editEl) editEl.innerHTML = html;
    };

    fillSelect(
        "addProfileBagianId",
        "editProfileBagianId",
        data?.allBagian,
        "-- Pilih Bagian --",
    );
    fillSelect(
        "addProfileLevelId",
        "editProfileLevelId",
        data?.allLevel,
        "-- Pilih Level --",
    );
    fillSelect(
        "addProfileStatusId",
        "editProfileStatusId",
        data?.allStatus,
        "-- Pilih Status --",
    );
}

async function loadUserProfileDataPaginate(page = 1) {
    currentPage = page;

    const perPage = Number(document.getElementById("perPage")?.value || 10);
    const search =
        document.getElementById("searchUserProfile")?.value.trim() || "";

    const queryAktif = `
        query($first: Int, $page: Int, $search: String) {
            allUserProfilePaginate(first: $first, page: $page, search: $search) {
                data {
                    id
                    user_id
                    nama_lengkap
                    nrp
                    alamat
                    foto
                    bagian_id
                    level_id
                    status_id
                    user { id name email }
                    bagian { id nama }
                    level { id nama }
                    status { id nama }
                }
                paginatorInfo {
                    currentPage
                    lastPage
                    perPage
                    total
                    hasMorePage
                }
            }
        }
    `;

    const queryArsip = `
        query {
            allUserProfileArsip {
                id
                nrp
                nama_lengkap
                user { id name email }
                bagian { id nama }
                deleted_at
            }
        }
    `;

    const [dataAktif, dataArsip] = await Promise.all([
        fetchGraphQL(queryAktif, { first: perPage, page, search }),
        fetchGraphQL(queryArsip),
    ]);

    const resultAktif = dataAktif?.allUserProfilePaginate;
    cachedProfiles = resultAktif?.data || [];
    const profilesArsip = dataArsip?.allUserProfileArsip || [];

    renderUserProfileTable(cachedProfiles, "dataUserProfile", true);
    renderUserProfileTable(profilesArsip, "dataUserProfileArsip", false);

    const info = resultAktif?.paginatorInfo;
    const pageInfo = document.getElementById("pageInfo");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    if (!info || info.total === 0) {
        pageInfo.textContent = "Tidak Ada Data";
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        return;
    }

    currentPage = info.currentPage;
    pageInfo.textContent = `Halaman ${info.currentPage} dari ${info.lastPage} (Total: ${info.total})`;
    prevBtn.disabled = info.currentPage <= 1;
    nextBtn.disabled = !info.hasMorePage;
}

function renderUserProfileTable(profiles, tableId, isActive) {
    const jumlahKolom = isActive ? 10 : 7;

    renderTable(tableId, profiles, jumlahKolom, (item, index) => {
        const nomor = isActive
            ? (currentPage - 1) *
                  Number(document.getElementById("perPage")?.value || 10) +
              index +
              1
            : index + 1;

        if (isActive) {
            const fotoHtml = item.foto
                ? `<img src="${item.foto}" alt="${item.nama_lengkap}" class="h-10 w-10 rounded-lg object-cover mx-auto border border-slate-300">`
                : `<div class="h-10 w-10 rounded-lg bg-slate-200 text-slate-600 flex items-center justify-center mx-auto text-xs font-bold">-</div>`;

            return `
                <tr>
                    <td class="border-b border-r border-black p-2 text-center">${nomor}</td>
                    <td class="border-b border-r border-black p-2 text-center">${fotoHtml}</td>
                    <td class="border-b border-r border-black p-2 font-semibold">${item.nrp}</td>
                    <td class="border-b border-r border-black p-2">${item.nama_lengkap}</td>
                    <td class="border-b border-r border-black p-2">
                        <div class="font-medium">${item.user?.name ?? "-"}</div>
                        <div class="text-xs text-slate-500">${item.user?.email ?? "-"}</div>
                    </td>
                    <td class="border-b border-r border-black p-2">${item.bagian?.nama ?? "-"}</td>
                    <td class="border-b border-r border-black p-2">${item.level?.nama ?? "-"}</td>
                    <td class="border-b border-r border-black p-2">${item.status?.nama ?? "-"}</td>
                    <td class="border-b border-r border-black p-2 max-w-xs truncate" title="${item.alamat ?? ""}">${item.alamat ?? "-"}</td>
                    <td class="border-b border-black p-2">
                        <div class="flex items-center justify-center gap-2 text-sm">
                            <button onclick="openEditUserProfileModal(${item.id})" class="rounded bg-yellow-500 px-2 py-1 text-white">Edit</button>
                            <button onclick="arsipUserProfile(${item.id})" class="rounded bg-red-500 px-2 py-1 text-white">Arsipkan</button>
                        </div>
                    </td>
                </tr>
            `;
        }

        return `
            <tr>
                <td class="border-b border-r border-black p-2">${nomor}</td>
                <td class="border-b border-r border-black p-2">${item.nrp}</td>
                <td class="border-b border-r border-black p-2">${item.nama_lengkap}</td>
                <td class="border-b border-r border-black p-2">${item.user?.email ?? "-"}</td>
                <td class="border-b border-r border-black p-2">${item.bagian?.nama ?? "-"}</td>
                <td class="border-b border-r border-black p-2">${item.deleted_at ?? "-"}</td>
                <td class="border-b border-black p-2">
                    <div class="flex items-center justify-center gap-2 text-sm">
                        <button onclick="restoreUserProfile(${item.id})" class="rounded bg-green-500 px-2 py-1 text-white">Restore</button>
                        <button onclick="forceDeleteUserProfile(${item.id})" class="rounded bg-red-700 px-2 py-1 text-white">Hapus Permanen</button>
                    </div>
                </td>
            </tr>
        `;
    });
}

function arsipUserProfile(id) {
    aksiById("Yakin ingin mengarsip user ini?", "deleteUserProfile", id, () =>
        loadUserProfileDataPaginate(1),
    );
}

function restoreUserProfile(id) {
    aksiById("Kembalikan user dari arsip?", "restoreUserProfile", id, () =>
        loadUserProfileDataPaginate(1),
    );
}

function forceDeleteUserProfile(id) {
    aksiById(
        "Yakin ingin menghapus user secara permanen?",
        "forceDeleteUserProfile",
        id,
        () => loadUserProfileDataPaginate(1),
    );
}

function searchUserProfile() {
    const tableArsip = document.getElementById("tableArsip");
    const isArsip = tableArsip && !tableArsip.classList.contains("hidden");

    if (!isArsip) {
        loadUserProfileDataPaginate(1);
        return;
    }

    cariData(
        "searchUserProfile",
        "UserProfileArsip",
        "UserProfileArsipByNama",
        "id nrp nama_lengkap user { email } bagian { nama } deleted_at",
        () => loadUserProfileDataPaginate(1),
        (items) => renderUserProfileTable(items, "dataUserProfileArsip", false),
    );
}

function prevPage() {
    if (currentPage > 1) loadUserProfileDataPaginate(currentPage - 1);
}

function nextPage() {
    loadUserProfileDataPaginate(currentPage + 1);
}

function previewFoto(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.classList.remove("hidden");
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = "";
        preview.classList.add("hidden");
    }
}

async function fetchGraphQLUpload(query, variables, fileVariablePath, file) {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");
    const formData = new FormData();

    formData.append("operations", JSON.stringify({ query, variables }));

    if (file) {
        formData.append("map", JSON.stringify({ 0: [fileVariablePath] }));
        formData.append("0", file);
    } else {
        formData.append("map", JSON.stringify({}));
    }

    const res = await fetch("/graphql", {
        method: "POST",
        headers: {
            Accept: "application/json",
            ...(csrfToken ? { "X-CSRF-TOKEN": csrfToken } : {}),
        },
        body: formData,
    });

    const json = await res.json();
    if (json.errors) {
        console.error("GraphQL Errors:", json.errors);
        const msg = json.errors[0]?.extensions?.validation
            ? Object.values(json.errors[0].extensions.validation)
                  .flat()
                  .join("\n")
            : json.errors[0]?.message || "Terjadi kesalahan pada server";
        alert(msg);
        throw new Error(msg);
    }

    return json.data;
}
