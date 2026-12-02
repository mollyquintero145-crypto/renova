// Mensaje de bienvenida
console.log("Bienvenido a ReNova");
// Funcion para buscar materiales
function buscarMaterial() {
    let buscador = document.getElementById("buscador");
    let texto = buscador.value.toLowerCase();
    let tarjetas = document.querySelectorAll(".tarjeta");
    tarjetas.forEach(function(tarjeta) {
        let nombre = tarjeta.querySelector("h3")
                             .textContent.toLowerCase();
        if (nombre.includes(texto)) {
            tarjeta.style.display = "block";
        } else {
            tarjeta.style.display = "none";
        }
    });
}