document.addEventListener('DOMContentLoaded', () => {
    console.log('Miraculous Reseñas iniciado correctamente.');

    const filterInput = document.getElementById('filter-temporadas');
    const temporadaCards = document.querySelectorAll('.temporada-card');

    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();

            temporadaCards.forEach((card) => {
                const temporadaNombre = card.getAttribute('data-nombre').toLowerCase();
                if (temporadaNombre.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    const deleteForms = document.querySelectorAll('.form-delete');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            const mensaje = form.dataset.confirm || '¿Seguro que deseas eliminar este registro?';
            if (!confirm(mensaje)) {
                e.preventDefault();
            }
        });
    });

    const dataForms = document.querySelectorAll('.form-data');
    dataForms.forEach((form) => {
        form.addEventListener('submit', () => {
            const btnSubmit = form.querySelector('button[type="submit"]');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Procesando...';
        });
    });
});

document.getElementById('module-filter')?.addEventListener('input', (event) => {
  const query = event.target.value.toLocaleLowerCase('es').trim();
  document.querySelectorAll('#module-rows tr').forEach(row => {
    row.hidden = !row.textContent.toLocaleLowerCase('es').includes(query);
  });
});
