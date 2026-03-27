<section id="tickets" class="tickets-section">
    <div class="container">
        <h2>Elige tu Entrada</h2>

        <div class="pricing-grid">

            <div class="ticket-card student">
                <h3>Asistentes Académicos (Estudiantes)</h3>
                <p class="price">$35 USD</p>
                <ul>
                    <li>Acceso a todas las conferencias</li>
                    <li>Kit</li>
                    <li>Certificado</li>
                </ul>
                <button class="btn btn-primary select-ticket" data-type="Academico" data-price="35">Seleccionar</button>
            </div>

            <div class="ticket-card basic">
                <h3>Asistentes Generales</h3>
                <p class="price">$70 USD</p>
                <ul>
                    <li>Acceso a todas las conferencias</li>
                    <li>Kit</li>
                    <li>Credenciales</li>
                    <li>Certificado de Asistencia Digital</li>
                </ul>
                <button class="btn btn-primary select-ticket" data-type="General" data-price="70">Seleccionar</button>
            </div>

            <div class="ticket-card premium">
                <h3>Stand</h3>
                <p class="price">$200 USD</p>
                <ul>
                    <li>Stand (Dos Expositores)</li>
                    <li>Acceso a Expoferia</li>
                    <li>Credenciales</li>
                    <li>Certificado de Asistencia Digital</li>
                </ul>
                <button class="btn btn-primary select-ticket" data-type="Stand" data-price="200">Seleccionar</button>
            </div>
        </div>

        <div class="payment-instructions-container">
            <h3>Instrucciones para Pago por Transferencia</h3>
            <p>Por favor, realiza el depósito o transferencia del monto total a la siguiente cuenta bancaria y luego adjunta el comprobante en el formulario de registro a continuación.</p>

            <div class="bank-details-card">
                <ul>
                    <li><strong>Razón Social:</strong> INSTITUTO DE INVESTIGACIÓN E INNOVACIÓN SUPERARSE</li>
                    <li><strong>Tipo de Cuenta:</strong> Cuenta Corriente</li>
                    <li><strong>Banco:</strong> Banco Pichincha</li>
                    <li><strong>Número de Cuenta:</strong> 2100122603</li>
                    <li><strong>RUC:</strong> 1792660432001</li>
                    <li><strong>Correo de Contacto:</strong> israel.proano@nexodigitalmark.com</li>
                </ul>
            </div>

            <p class="verification-note">La inscripción será validada una vez que el equipo de Superarse confirme la recepción del comprobante de pago.</p>
        </div>

        <div class="registration-layout">

            <!-- Video tutorial (70%) -->
            <div class="video-container">
                <video controls autoplay>
                    <source src="video/TutorialPagosAgrovet.mp4" type="video/mp4">
                    Tu navegador no soporta videos.
                </video>
            </div>

            <!-- Formulario (30%) -->
            <div class="registration-form-container">
                <h3>Finalizar Registro</h3>

                <form id="registration-form" enctype="multipart/form-data">

                    <!-- Datos obligatorios SIEMPRE -->
                    <label>Nombre:</label>
                    <input type="text" id="name" name="nombre_completo" required>

                    <label>Apellido:</label>
                    <input type="text" id="lastname" name="apellido_completo" required>

                    <label>Correo Electrónico:</label>
                    <input type="email" id="email" name="email" required>

                    <input type="hidden" id="ticket-type-input" name="tipo_entrada">
                    <input type="hidden" id="amount-input" name="monto">

                    <div id="comprobante-section" style="display:none">
                        <label>Comprobante de pago:</label>
                        <input type="file" id="comprobante" name="comprobante" accept=".jpg,.jpeg,.png,.pdf">
                    </div>

                    <p class="summary">
                        Entrada: <span id="summary-type">Ninguna</span>
                    </p>
                    <p class="summary">
                        Monto: <strong id="summary-amount">$0 USD</strong>
                    </p>

                    <!-- BOTONES -->
                    <button type="submit"
                        class="btn btn-cta btn-large"
                        onclick="mostrarTransferencia()">
                        Registrar y Enviar Comprobante
                    </button>

                    <button type="button"
                        class="btn btn-success btn-large"
                        onclick="pagarPayphone()">
                        Pago Con Tarjeta
                    </button>

                </form>
            </div>
        </div>
    </div>
</section>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>

<script src="/js/formularioPago.js"></script>