/**
 * Funcionalidades del Header
 * Búsqueda, Ayuda, Agregar
 */

// ============================================
// INICIALIZACIÓN
// ============================================
document.addEventListener('DOMContentLoaded', function () {
    initializeSearch();
    initializeAddButton();
    initializeHelpModal();
    initializeClickOutside();
});

// ============================================
// BÚSQUEDA GLOBAL
// ============================================
function initializeSearch() {
    const searchInput = document.getElementById('globalSearch');
    const searchResults = document.getElementById('searchResults');

    if (!searchInput || !searchResults) return;

    let searchTimeout;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            searchResults.classList.remove('active');
            return;
        }

        // Debounce: esperar 300ms después de que el usuario deje de escribir
        searchTimeout = setTimeout(() => {
            performSearch(query);
        }, 300);
    });

    // Cerrar resultados al hacer clic fuera
    searchInput.addEventListener('blur', function () {
        setTimeout(() => {
            searchResults.classList.remove('active');
        }, 200);
    });
}

function performSearch(query) {
    const searchResults = document.getElementById('searchResults');

    // Mostrar loading
    searchResults.innerHTML = '<div style="padding: 20px; text-align: center; color: #6b7280;">Buscando...</div>';
    searchResults.classList.add('active');

    // Realizar búsqueda AJAX
    fetch(`${window.BASE_PATH}api/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data);
        })
        .catch(error => {
            console.error('Error en búsqueda:', error);
            // Mostrar resultados de ejemplo si falla la API
            displaySearchResults(getMockSearchResults(query));
        });
}

function displaySearchResults(results) {
    const searchResults = document.getElementById('searchResults');

    if (!results || results.length === 0) {
        searchResults.innerHTML = `
            <div class="no-results">
                <i data-lucide="search-x"></i>
                <p>No se encontraron resultados</p>
            </div>
        `;
        lucide.createIcons();
        return;
    }

    let html = '';
    results.forEach(result => {
        html += `
            <a href="${result.url}" class="search-result-item">
                <div class="search-result-icon">
                    <i data-lucide="${result.icon}"></i>
                </div>
                <div class="search-result-content">
                    <div class="search-result-title">${result.title}</div>
                    <div class="search-result-subtitle">${result.subtitle}</div>
                </div>
            </a>
        `;
    });

    searchResults.innerHTML = html;
    lucide.createIcons();
}

function getMockSearchResults(query) {
    // Resultados de ejemplo para demostración
    return [
        {
            title: 'Asignación #2024-001',
            subtitle: 'Ficha 2024-01 - Instructor Juan Pérez',
            url: '${window.BASE_PATH}views/asignacion/ver.php?id=1',
            icon: 'calendar'
        },
        {
            title: 'Instructor: María García',
            subtitle: 'Especialidad: Programación',
            url: '${window.BASE_PATH}views/instructor/ver.php?id=1',
            icon: 'user'
        },
        {
            title: 'Ficha 2024-01',
            subtitle: 'Programa: Desarrollo de Software',
            url: '${window.BASE_PATH}views/ficha/ver.php?id=1',
            icon: 'file-text'
        }
    ];
}


// ============================================
// BOTÓN AGREGAR
// ============================================
function initializeAddButton() {
    const addBtn = document.getElementById('addBtn');
    const addDropdown = document.getElementById('addDropdown');

    if (!addBtn || !addDropdown) return;

    addBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        addDropdown.classList.toggle('active');
    });
}

// ============================================
// MODAL DE AYUDA
// ============================================
function initializeHelpModal() {
    const helpBtn = document.getElementById('helpBtn');
    const helpModal = document.getElementById('helpModal');
    const helpModalClose = document.getElementById('helpModalClose');

    if (!helpBtn || !helpModal) return;

    // Abrir modal
    helpBtn.addEventListener('click', function () {
        helpModal.classList.add('active');
        lucide.createIcons();
    });

    // Cerrar modal
    if (helpModalClose) {
        helpModalClose.addEventListener('click', function () {
            helpModal.classList.remove('active');
        });
    }

    // Cerrar al hacer clic fuera del modal
    helpModal.addEventListener('click', function (e) {
        if (e.target === helpModal) {
            helpModal.classList.remove('active');
        }
    });

    // Cerrar con tecla ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && helpModal.classList.contains('active')) {
            helpModal.classList.remove('active');
        }
    });
}

// ============================================
// CERRAR DROPDOWNS AL HACER CLIC FUERA
// ============================================
function initializeClickOutside() {
    document.addEventListener('click', function (e) {
        // Cerrar dropdown de agregar
        const addDropdown = document.getElementById('addDropdown');
        const addBtn = document.getElementById('addBtn');
        if (addDropdown && !addBtn.contains(e.target)) {
            addDropdown.classList.remove('active');
        }
    });
}

// ============================================
// UTILIDADES
// ============================================

// Formatear tiempo relativo
function formatRelativeTime(date) {
    const now = new Date();
    const diff = now - new Date(date);
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (seconds < 60) return 'Hace un momento';
    if (minutes < 60) return `Hace ${minutes} minuto${minutes > 1 ? 's' : ''}`;
    if (hours < 24) return `Hace ${hours} hora${hours > 1 ? 's' : ''}`;
    if (days < 7) return `Hace ${days} día${days > 1 ? 's' : ''}`;
    return new Date(date).toLocaleDateString();
}
