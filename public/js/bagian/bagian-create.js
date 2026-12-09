function openAddModal() {
    const modal = document.getElementById("modalAdd");
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.getElementById("addNama").focus();
}

function closeModalAdd() {
    const modal = document.getElementById("modalAdd");
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.getElementById("addNama").value = "";
}

async function createBagian(event) {
    event.preventDefault(); // agar halaman tidak reload sebelum form di submit
    const nama = document.getElementById("addNama").value;
    if (!nama) return alert("Inputan tidak boleh kosong");

    const mutation = `
        mutation {
            createBagian(input: {nama: "${nama}"}){
                id
                nama
            }
        }
    `;

    await fetch("/graphql", {
        method: "POST",
        headers: { 'Content-Type': "application/json" },
        body: JSON.stringify({ query: mutation }),
    });

    closeModalAdd();
    loadData();
}
