document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('#searchInput');
    const tableBody = document.querySelector('#students-table tbody');

    const loadEtudiants = async (query = '') => {
        try{
            const response = await fetch(`searchEtudiant.php?search=${encodeURIComponent(query)}`);
            const data = await response.text();

            tableBody.innerHTML = data;
        }
        catch (error) {
            console.error('Erreur:', error);
        }
    }

    loadEtudiants();

    searchInput.addEventListener('input', () => {
        const query = searchInput.value;
        loadEtudiants(query);
    });
})