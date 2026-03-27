const nameInput = document.getElementById('name');
const lastnameInput = document.getElementById('lastname');
const emailInput = document.getElementById('email');
const amountInput = document.getElementById('amount-input');
const ticketTypeInput = document.getElementById('ticket-type-input');

function datosBasicosValidos() {
    return (
        nameInput.value.trim() !== '' &&
        lastnameInput.value.trim() !== '' &&
        emailInput.value.trim() !== '' &&
        ticketTypeInput.value.trim() !== ''
    );
}

// ðŸ§¾ TRANSFERENCIA
function mostrarTransferencia() {
    
    if (!datosBasicosValidos()) {
        alert('Completa nombre, apellido y correo');
        return;
    }

    const seccionComprobante = document.getElementById('comprobante-section');

    // Si la sección no es visible, la mostramos y detenemos el envío
    if (seccionComprobante.style.display === 'none' || seccionComprobante.style.display === '') {
        seccionComprobante.style.display = 'block';
        document.getElementById('comprobante').required = true;

        // Configuramos el action del form
        const form = document.getElementById('registration-form');
        form.action = BASE_URL + "/home/procesarPago";
        form.method = "POST";

        alert('Ahora selecciona el comprobante y vuelve a presionar el botón para finalizar.');

        // Evitamos que el formulario se envíe esta primera vez
        event.preventDefault();
    }
    // Si ya es visible, el "submit" natural del botón enviará el formulario al action configurado.
}


// ðŸ’³ PAYPHONE
function pagarPayphone() {
    if (!datosBasicosValidos()) {
        alert('Completa nombre, apellido, correo y selecciona una entrada');
        return;
    }

    document.getElementById('comprobante-section').style.display = 'none';
    document.getElementById('comprobante').required = false;

    const referencia =
        ticketTypeInput.value + ' | ' +
        nameInput.value + ' ' + lastnameInput.value +
        ' | ' + emailInput.value;

    const url =
        BASE_URL + "/home/payphone" + // <--- Cambia PATH por URL
        "?monto=" + encodeURIComponent(amountInput.value) +
        "&nombre=" + encodeURIComponent(nameInput.value) +
        "&apellido=" + encodeURIComponent(lastnameInput.value) +
        "&email=" + encodeURIComponent(emailInput.value) +
        "&tipo_entrada=" + encodeURIComponent(ticketTypeInput.value) +
        "&referencia=" + encodeURIComponent(referencia);

    window.location.href = url;
}


function ticketType() {
    return document.getElementById('ticket-type-input').value;
}

document.addEventListener('DOMContentLoaded', () => {

    const layout = document.querySelector('.registration-layout');
    const summaryType = document.getElementById('summary-type');
    const summaryAmount = document.getElementById('summary-amount');

    const ticketTypeInput = document.getElementById('ticket-type-input');
    const amountInput = document.getElementById('amount-input');

    document.querySelectorAll('.select-ticket').forEach(button => {
        button.addEventListener('click', () => {

            const tipo = button.dataset.type;
            const precio = button.dataset.price;

            // Setear valores
            ticketTypeInput.value = tipo;
            amountInput.value = precio;

            summaryType.textContent = tipo;
            summaryAmount.textContent = `$${precio} USD`;

            // ðŸ”¥ MOSTRAR FORMULARIO
            layout.style.display = 'flex';

            // Scroll suave al formulario
            layout.scrollIntoView({ behavior: 'smooth' });
        });
    });

});
