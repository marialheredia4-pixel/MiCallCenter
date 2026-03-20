document.addEventListener('DOMContentLoaded', () => {
    // FUNCIÓN DEL RELOJ EN TIEMPO REAL
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const clockElement = document.getElementById('realtime-clock');
        if(clockElement) {
            clockElement.textContent = `${hours}:${minutes}:${seconds}`;
        }
    }

    // Actualizar cada segundo
    setInterval(updateClock, 1000);
    updateClock(); // Carga inicial

    console.log("PRISMA Ecosistema - Acceso Principal Activo");
});