document.addEventListener("DOMContentLoaded", function () {

    document.getElementById("btnCalcular").addEventListener("click", function () {

        let libros = parseFloat(document.getElementById("libros").value);
        let dias = parseFloat(document.getElementById("dias").value);
        let mismoDia = document.getElementById("mismoDia").checked;

        let multa = libros * 5;
        let recargo = libros * (dias * 2);
        let total = multa + recargo;
        let descuento = 0;

        if (mismoDia) {
            descuento = total * 0.20;
            total = total - descuento;
        }

        let html = `
            <h4 class='text-center fw-bold mb-3'>Datos de la multa</h4>
            ${mismoDia ? `<p class='text-center'>Tienes un descuento de: <strong>$${descuento.toFixed(2)}</strong></p>` : ""}
            <p class='text-center'>Tienes un recargo de: <strong>$${recargo.toFixed(2)}</strong> porque tienes ${dias} día(s) de retraso</p>
            <p class='text-center fw-bold'>El total a pagar es: $${total.toFixed(2)}</p>
        `;

        let contenedor = document.getElementById("resultado");
        contenedor.innerHTML = html;
        contenedor.classList.remove("d-none");
    });

});
