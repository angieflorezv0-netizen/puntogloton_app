document.getElementById("registroForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let nombre = document.getElementById("nombre").value;
    let correo = document.getElementById("correo").value;

    alert("Registro exitoso para: " + nombre + "\nCorreo: " + correo);
});
