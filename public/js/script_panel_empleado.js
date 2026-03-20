function editarPerfil() {
    // 1. Preguntar por el nuevo nombre
    const actualNombre = document.getElementById('display-nombre').innerText;
    const nuevoNombre = prompt("Editar Nombre Completo:", actualNombre);
    
    if (nuevoNombre && nuevoNombre.trim() !== "") {
        document.getElementById('display-nombre').innerText = nuevoNombre;
        // Actualizar el header también
        const headerNom = document.getElementById('nombre-agente-header');
        if(headerNom) headerNom.innerText = nuevoNombre;
    }

    // 2. Preguntar por el nuevo email
    const actualEmail = document.getElementById('display-email').innerText;
    const nuevoEmail = prompt("Editar Email Corporativo:", actualEmail);
    
    if (nuevoEmail && nuevoEmail.trim() !== "") {
        document.getElementById('display-email').innerText = nuevoEmail;
    }

    // 3. Preguntar por la nueva extensión
    const actualExt = document.getElementById('display-extension').innerText;
    const nuevaExt = prompt("Editar Extensión:", actualExt);
    
    if (nuevaExt && nuevaExt.trim() !== "") {
        document.getElementById('display-extension').innerText = nuevaExt;
    }
}