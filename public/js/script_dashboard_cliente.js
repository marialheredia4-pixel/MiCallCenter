document.addEventListener('DOMContentLoaded', () => {
    const btnEnviar = document.getElementById('btnEnviar');
    const btnSimular = document.getElementById('btnSimular');
    const statusEvaluar = document.getElementById('statusEvaluar');
    const btnEvaluarContainer = document.getElementById('btnEvaluarContainer');
    const motivoLlamada = document.getElementById('motivoLlamada');

    // Acción de enviar
    btnEnviar.addEventListener('click', () => {
        if(motivoLlamada.value.trim() === "") {
            alert("Por favor, describe el motivo de tu consulta.");
            return;
        }
        btnEnviar.classList.add('d-none'); 
        btnSimular.classList.remove('d-none'); 
        motivoLlamada.disabled = true;
    });

    // Acción de simular llamada terminada
    btnSimular.addEventListener('click', () => {
        statusEvaluar.classList.add('d-none');
        btnEvaluarContainer.classList.remove('d-none'); 
        btnSimular.disabled = true;
        btnSimular.innerHTML = `<i class="bi bi-check-all me-2"></i>LLAMADA COMPLETADA`;
    });
});