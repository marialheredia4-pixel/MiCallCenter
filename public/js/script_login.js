document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.querySelector('form');
    const loginBtn = document.querySelector('.btn-login');
    const card = document.querySelector('.login-card');

    // 1. Animación de entrada suave (Mantenemos tu diseño)
    if (card) {
        card.style.opacity = "0";
        card.style.transform = "translateY(30px) scale(0.95)";
        
        setTimeout(() => {
            card.style.transition = "all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275)";
            card.style.opacity = "1";
            card.style.transform = "translateY(0) scale(1)";
        }, 100);
    }

    // 2. Manejo del Submit con efecto Tech
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            
            // VALIDACIÓN: Si el formulario no es válido, detenemos
            if (!this.checkValidity()) {
                return; 
            }

            // Si está lleno, prevenimos el envío y hacemos la animación
            e.preventDefault();

            loginBtn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> ACCEDIENDO...`;
            loginBtn.style.pointerEvents = "none"; 

            // 3. REDIRECCIÓN CORREGIDA (Usando rutas de texto plano)
            setTimeout(() => {
                if (loginBtn.classList.contains('btn-cliente')) {
                    window.location.href = "/dashboard-cliente";
                } else if (loginBtn.classList.contains('btn-empleado')) {
                    window.location.href = "/panel-empleado";
                } else if (loginBtn.classList.contains('btn-supervisor')) {
                    window.location.href = "/panel-supervisor";
                }
            }, 1500);
        });
    }
});