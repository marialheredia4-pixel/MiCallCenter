document.addEventListener('DOMContentLoaded', () => {
    // Inicializar la vista
    console.log("Panel Supervisor Iniciado");
});

// Función para cambiar entre pestañas (Control vs Análisis)
function switchTab(tab) {
    const sectionGestion = document.getElementById('section-gestion');
    const sectionAnalisis = document.getElementById('section-analisis');
    const btnG = document.getElementById('btnTabGestion');
    const btnA = document.getElementById('btnTabAnalisis');

    if (tab === 'gestion') {
        sectionGestion.classList.remove('d-none');
        sectionAnalisis.classList.add('d-none');
        // Actualizar estilos de botones
        btnG.className = 'btn btn-sm btn-green-mint';
        btnA.className = 'btn btn-sm btn-outline-green-mint';
    } else {
        sectionGestion.classList.add('d-none');
        sectionAnalisis.classList.remove('d-none');
        // Actualizar estilos de botones
        btnG.className = 'btn btn-sm btn-outline-green-mint';
        btnA.className = 'btn btn-sm btn-green-mint';
        
        // Cargar gráfica al entrar a análisis
        setTimeout(initSupervisorChart, 100);
    }
}

// Configuración de la gráfica (Basada en los datos de Figma)
function initSupervisorChart() {
    const ctx = document.getElementById('chartAnalisis').getContext('2d');
    
    // Destruir instancia previa si existe para evitar errores
    if (window.supervisorChart) {
        window.supervisorChart.destroy();
    }

    window.supervisorChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
            datasets: [{
                label: 'Desempeño Promedio',
                data: [75, 88, 82, 95, 86, 90],
                borderColor: '#00ffaa',
                backgroundColor: 'rgba(0, 255, 170, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#ffffff', font: { size: 12 } } }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: '#ffffff' }
                },
                x: { 
                    grid: { display: false },
                    ticks: { color: '#ffffff' }
                }
            }
        }
    });
}