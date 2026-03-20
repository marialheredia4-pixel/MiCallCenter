document.addEventListener('DOMContentLoaded', () => {
    // Lógica para que las estrellas se iluminen
    const starContainers = document.querySelectorAll('.star-rating');
    starContainers.forEach(container => {
        const stars = container.querySelectorAll('i');
        stars.forEach(star => {
            star.addEventListener('click', () => {
                const value = star.getAttribute('data-value');
                stars.forEach(s => s.classList.remove('active', 'bi-star-fill'));
                stars.forEach(s => s.classList.add('bi-star'));
                for (let i = 0; i < value; i++) {
                    stars[i].classList.add('active', 'bi-star-fill');
                    stars[i].classList.remove('bi-star');
                }
            });
        });
    });
});

function finalizar() {
    // 1. Buscamos el botón por su ID
    const boton = document.getElementById('btnFinalizar');
    
    // 2. Le pedimos la URL exacta que Laravel ya calculó
    const urlDestino = boton.getAttribute('data-url');
    
    // 3. Redirigimos sin errores
    if (urlDestino) {
        window.location.href = urlDestino;
    } else {
        // Por si acaso algo falla, una ruta de respaldo
        window.location.href = "/dashboard-cliente";
    }
}