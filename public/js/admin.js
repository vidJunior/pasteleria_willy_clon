/**
 * Lógica del Panel de Administración - Pastelería Willy
 */
document.addEventListener('DOMContentLoaded', () => {
    // Intercepta formularios de eliminación para solicitar confirmación
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm('¿Está seguro de que desea eliminar este registro? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });

    // Menú colapsable lateral en versión móvil
    const sidebarToggle = document.getElementById('admin-sidebar-toggle');
    const adminSidebar = document.getElementById('admin-sidebar');
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('-translate-x-full');
        });
    }

    // Inicializador del Gráfico de Ventas/Pedidos Mensuales si existe el elemento
    const ventasChartEl = document.getElementById('ventasChart');
    if (ventasChartEl && typeof Chart !== 'undefined') {
        const labels = JSON.parse(ventasChartEl.dataset.labels || '[]');
        const values = JSON.parse(ventasChartEl.dataset.values || '[]');
        
        new Chart(ventasChartEl, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ventas Mensuales (S/)',
                    data: values,
                    borderColor: '#D62828',
                    backgroundColor: 'rgba(214, 40, 40, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return 'S/ ' + value; }
                        }
                    }
                }
            }
        });
    }

    // Inicializador del Gráfico de Pedidos por Estado
    const estadosChartEl = document.getElementById('estadosChart');
    if (estadosChartEl && typeof Chart !== 'undefined') {
        const labels = JSON.parse(estadosChartEl.dataset.labels || '[]');
        const values = JSON.parse(estadosChartEl.dataset.values || '[]');
        
        new Chart(estadosChartEl, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [
                        '#FCD34D', // Pendiente - Amarillo
                        '#60A5FA', // Confirmado - Azul
                        '#F59E0B', // En Producción - Naranja
                        '#34D399', // Listo - Verde Claro
                        '#10B981', // Entregado - Verde Oscuro
                        '#EF4444'  // Cancelado - Rojo
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12 }
                    }
                }
            }
        });
    }
});
