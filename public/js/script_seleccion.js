document.addEventListener('DOMContentLoaded', () => {
    console.log("Sistema Prisma Global Iniciado...");

    const cards = document.querySelectorAll('.custom-card');
    
    cards.forEach((card, index) => {
        // Estado inicial (oculto)
        card.style.opacity = "0";
        card.style.transform = "scale(0.8) translateY(30px)";
        card.style.filter = "blur(10px)";
        
        setTimeout(() => {
            card.style.transition = "all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275)";
            card.style.opacity = "1";
            card.style.transform = "scale(1) translateY(0)";
            card.style.filter = "blur(0)";
        }, index * 200);
    });

    // Efecto sutil de parpadeo al título
    const title = document.querySelector('.main-title');
    setInterval(() => {
        title.style.textShadow = Math.random() > 0.9 ? "0 0 20px rgba(0,212,255,0.5)" : "none";
    }, 100);
});