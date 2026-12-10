    function openEditLevelModal(id, nama) {
        document.getElementById('editId').value = id;
        document.getElementById('editLevelNama').value = nama;
        openModal("modalEdit", "editLevelNama");
    }

    function closeEditLevelModal() {
        closeModal("modalEdit", ["editLevelNama"]);
    }

    async function updateLevel(event) {
        event.preventDefault();
        const id = document.getElementById("editId").value;
        const newNama = document.getElementById("editLevelNama").value.trim();
        if (!newNama) return alert("Inputan tidak boleh kosong");

        const mutation = `
            mutation {
                updateLevel(id: ${id}, input: {nama: "${newNama}"}){
                    id
                    nama
                }
            }
        `;

        await fetchGraphQL(mutation);

        closeEditLevelModal();
        loadLevelData();
    }
