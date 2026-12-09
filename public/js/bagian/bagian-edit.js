function openEditModal(id, nama) {
    const modal = document.getElementById("modalEdit");
    document.getElementById("editId").value = id;
    document.getElementById("editNama").value = nama;
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.getElementById("editNama").focus();
}

function closeModalEdit() {
    const modal = document.getElementById("modalEdit");

    document.getElementById("editId").value = "";
    document.getElementById("editNama").value = "";
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

async function editBagian(event) {
    event.preventDefault();
    const id = document.getElementById("editId").value;
    const newNama = document.getElementById("editNama").value.trim();
    if (!newNama) return alert("Inputan tidak boleh kosong");

    const mutation = `
        mutation {
            updateBagian(id: ${id}, input: {nama: "${newNama}"}) {
                id
                nama
            }
        }
    `;

    await fetch("/graphql", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ query: mutation }),
    });

    closeModalEdit();
    loadData();
}
