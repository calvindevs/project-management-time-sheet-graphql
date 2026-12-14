// function untuk mengirim request ke backend
async function fetchGraphQL(query, variables = {}) {
    const res = await fetch("/graphql", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ query, variables }),
    });
    const hasil = await res.json();
    if (!res.ok || hasil.errors?.length) {
        const message = hasil.errors?.map((error) => error.message).join("\n");
        throw new Error(message || `Request gagal (${res.status})`);
    }
    return hasil.data;
}

// untuk membuka modal
function openModal(idModal, idInputFokus = null) {
    const modal = document.getElementById(idModal);
    if (!modal) return;

    modal.classList.remove("hidden");
    modal.classList.add("flex");

    // agar langsung nembak ke kolom
    if (idInputFokus) {
        document.getElementById(idInputFokus)?.focus();
    }
}

function closeModal(idModal, listIdReset = []) {
    const modal = document.getElementById(idModal);
    if (!modal) return;

    modal.classList.add("hidden");
    modal.classList.remove("flex");

    // buat ngerbersihin cache ketika modal ditutup
    listIdReset.forEach((id) => {
        const input = document.getElementById(id);
        if (input) input.value = "";
    });
}

function renderTable(tbodyId, items, jumlahKolom, buatBarisHTML) {
    const tbody = document.getElementById(tbodyId);
    tbody.innerHTML = "";

    // jika data kosong
    if (!items || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="${jumlahKolom}" class="border-b border-black p-3 text-center text-gray-500">
                    Tidak Ada Data
                </td>
            </tr>
        `;
        return;
    }

    items.forEach((item, index) => {
        if (!item) return;
        tbody.innerHTML += buatBarisHTML(item, index);
    });
}

// function untuk aksi restore, arsip, dan forcedelete
async function aksiById(pesanKonfirmasi, namaMutation, id, fungsiReload) {
    if (!confirm(pesanKonfirmasi)) return;

    await fetchGraphQL(`
        mutation {
            ${namaMutation}(id: ${id}) {
                id
            }
        }
    `);

    if (fungsiReload) fungsiReload();
}

// function helper untuk mencari data
async function cariData(
    inputId,
    queryById,
    queryByNama,
    fields,
    fungsiReload,
    fungsiRender,
) {
    const keyword = document.getElementById(inputId)?.value.trim();

    if (!keyword) {
        if (fungsiReload) fungsiReload();
        return;
    }

    let items = [];

    if (!isNaN(keyword)) {
        // Cari berdasarkan ID
        const data = await fetchGraphQL(
            `query { ${queryById}(id: ${keyword}) { ${fields} } }`,
        );
        const hasil = data?.[queryById];
        items = hasil ? [hasil] : [];
    } else {
        // Cari berdasarkan Nama
        const data = await fetchGraphQL(
            `query { ${queryByNama}(nama: "%${keyword}%") { ${fields} } }`,
        );
        items = data?.[queryByNama] || [];
    }

    fungsiRender(items);
}

// function untuk mengubah format tanggal angka 
function formatTanggal(dateString) {
    if (!dateString) return "-";
    
    const date = new Date(dateString);
    // Cek jika tanggal tidak valid
    if (isNaN(date.getTime())) return dateString; 

    return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
}