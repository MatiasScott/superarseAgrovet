<?php

require_once __DIR__ . '/../models/HomeModel.php';

class HomeController
{
    private $homeModel;

    public function __construct()
    {
        $this->homeModel = new HomeModel();
    }

    // Método principal para la página de inicio
    public function index()
    {
        // En este punto podemos pasar datos dinámicos si es necesario
        $data = [
            'titulo' => 'Congreso Agrovet Sostenible'
        ];

        // Usamos la función renderView para cargar la vista principal
        $this->renderView('index_view', $data);
    }

    /**
     * Controlador para manejar el envío del formulario de registro/pago.
     * Esta función ahora tiene la lógica para registrar la inscripción inicial.
     * NOTA: Aquí deberías subir el archivo del comprobante.
     */
    public function procesarPago()
    {
        // Solo permitir acceso vía POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/');
            return;
        }

        // 1. Recolección de variables POST (Usando los nombres de campos actualizados: nombre_completo, apellido_completo, email, tipo_entrada)
        $nombre_completo = trim($_POST['nombre_completo'] ?? '');
        $apellido_completo = trim($_POST['apellido_completo'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $tipo_entrada = trim($_POST['tipo_entrada'] ?? '');

        $mensajeError = '';
        $comprobante_url = null;

        // -----------------------------------------------------------
        // 2. Cálculo del Monto (Lógica de Precios Segura)
        // -----------------------------------------------------------
        $monto = 0.00;
        switch ($tipo_entrada) {
            case 'Academico':
                $monto = 35.00;
                break;
            case 'General':
                $monto = 70.00;
                break;
            case 'Stand':
                $monto = 200.00;
                break;
            default:
                $mensajeError = 'Tipo de entrada no válido o precio no definido.';
                // Redirigir si el tipo de entrada es inválido
                header('Location: ' . BASE_URL . '/response/error?msg=' . urlencode($mensajeError));
                return;
        }

        // 3. Validación de datos básicos
        if (empty($nombre_completo) || empty($email) || empty($tipo_entrada) || $monto <= 0) {
            $mensajeError = 'Faltan datos de registro o el monto es inválido.';
            header('Location: ' . BASE_URL . '/response/error?msg=' . urlencode($mensajeError));
            return;
        }


        // -----------------------------------------------------------
        // 4. Lógica de Subida de Archivo (Comprobante)
        // -----------------------------------------------------------

        if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK) {

            $file = $_FILES['comprobante'];
            $targetDir = PUBLIC_PATH . '/uploads/';

            // Validaciones de archivo
            $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($file['type'], $allowedTypes)) {
                $mensajeError = 'Tipo de archivo no permitido. Solo JPG, PNG y PDF.';
            } elseif ($file['size'] > $maxSize) {
                $mensajeError = 'El archivo es demasiado grande (máx. 5MB).';
            } else {
                // Generar nombre único
                $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
                $targetFile = $targetDir . $fileName;

                // Asegurar que el directorio exista
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                // Mover el archivo subido
                if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                    // Éxito: Generar la URL pública
                    $comprobante_url = '/uploads/' . $fileName;
                } else {
                    $mensajeError = 'Error interno al guardar el archivo. Revisa permisos.';
                }
            }
        } else {
            // Capturar errores específicos de subida o archivo faltante
            $mensajeError = 'Debe adjuntar el comprobante de pago o hubo un error en la subida.';
        }

        // Si hubo un error en la subida o validación de archivos, redirigir
        if (!empty($mensajeError)) {
            header('Location: ' . BASE_URL . '/response/error?msg=' . urlencode($mensajeError));
            return;
        }

        // -----------------------------------------------------------
        // 5. Proceso de Registro en Base de Datos (Participante + Transacción)
        // -----------------------------------------------------------
        try {
            // 5.1. Registrar Participante (HomeModel::createParticipant)
            $participanteId = $this->homeModel->createParticipant(
                $nombre_completo,
                $apellido_completo,
                $email,
                $tipo_entrada
            );

            if ($participanteId) {
                // 5.2. Registrar Transacción (HomeModel::createTransaction)
                $transaccionId = $this->homeModel->createTransaction(
                    $participanteId,
                    $monto,
                    $comprobante_url,
                    'PENDIENTE'
                );

                if ($transaccionId) {
                    // Éxito Total
                    $mensaje = "¡Inscripción exitosa! Tu comprobante será verificado pronto. ID Transacción: {$transaccionId}";
                    header('Location: /response/confirmacion?msg=' . urlencode($mensaje));
                    return;
                } else {
                    // Si falla la transacción pero el participante se creó
                    // Aquí deberías tener una lógica para eliminar al participante o marcarlo
                    // Por ahora, solo lanzamos un error general.
                    $mensajeError = 'Error al registrar la transacción de pago.';
                }
            } else {
                $mensajeError = 'Error al registrar al participante en la base de datos.';
            }
        } catch (\PDOException $e) {
            // 23000 es el código típico para la restricción UNIQUE (ej. email duplicado)
            if ($e->getCode() == 23000) {
                $mensajeError = 'El email proporcionado ya ha sido registrado previamente. Por favor, revisa tu bandeja.';
            } else {
                // Error más grave o desconocido
                $mensajeError = 'Error grave en la base de datos. Código: ' . $e->getCode();
            }
        }

        // Si llegamos aquí, hubo un error de DB o transacción fallida
        header('Location: /response/error?msg=' . urlencode($mensajeError));
        return;
    }

    // ===========================================
    // FUNCIÓN DE AYUDA (Renderizado de Vistas)
    // ===========================================

    /**
     * Función helper para cargar una vista.
     * @param string $viewName Nombre del archivo de vista (sin .php).
     * @param array $data Datos a pasar a la vista.
     */
    private function renderView($viewName, $data = [])
    {
        // La variable global ROOT_PATH debe estar definida en index.php
        global $BASE_URL; // Asegurarse de tener acceso a BASE_URL si es necesario

        extract($data);

        // Buscar y requerir la vista.
        $filePath = APP_PATH . '/views/' . $viewName . '.php';

        if (file_exists($filePath)) {
            require_once $filePath;
        } else {
            http_response_code(500);
            echo "Error: Vista no encontrada - " . htmlspecialchars($filePath);
        }
    }
    
    public function payphone()
    {
        if (!isset($_GET['monto'], $_GET['referencia'])) {
            die('Acceso inválido');
        }

        $monto = (float) $_GET['monto'];
        $referencia = $_GET['referencia'];

        $amount = (int) round($monto * 100);

        $tax = 0;
        $amountWithoutTax = $amount;

        $clientTransactionId = uniqid('AGROVET_' . date('Ymd_His') . '_', true);

        $GLOBALS['esPasarelaPayphone'] = true;
        $GLOBALS['clientTransactionId'] = $clientTransactionId;
        $GLOBALS['amount'] = $amount;
        $GLOBALS['amountWithoutTax'] = $amountWithoutTax;
        $GLOBALS['tax'] = $tax;
        $GLOBALS['referencia'] = $referencia;

        require_once '../app/views/partials/pasarela_pagos.php';
    }
    
    public function registrarVentaPayphone()
    {
        // 1. Limpiamos cualquier salida previa para asegurar un JSON válido
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
    
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }
    
        // 2. Recolección de datos enviados por el fetch (FormData)
        $nombre     = trim($_POST['nombre'] ?? '');
        $apellido   = trim($_POST['apellido'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $tipo       = trim($_POST['tipo_entrada'] ?? '');
        $monto      = (float)($_POST['monto'] ?? 0);
        $clientTxId = trim($_POST['clientTransactionId'] ?? '');
        $payphoneId = trim($_POST['transactionId'] ?? ''); // ID que genera Payphone al aprobar
    
        // 3. Validación mínima obligatoria
        if (empty($email) || empty($clientTxId)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Faltan datos esenciales: Email o ClientTransactionId'
            ]);
            exit;
        }
    
        try {
            // 4. Lógica de Participante: Buscar si ya existe o crearlo
            $participanteId = $this->homeModel->getParticipantByEmail($email);
    
            if (!$participanteId) {
                $participanteId = $this->homeModel->createParticipant(
                    $nombre, 
                    $apellido, 
                    $email, 
                    $tipo
                );
            }
    
            if (!$participanteId) {
                throw new Exception("No se pudo crear ni encontrar al participante.");
            }
    
            // 5. Registro de la Transacción en estado PENDIENTE
            // Guardamos el clientTxId en 'comprobante_url' para poder rastrearlo en la respuesta final
            $transaccionCreada = $this->homeModel->createTransaction(
                $participanteId,
                $monto,
                $clientTxId, // Se guarda temporalmente aquí el ID único local
                'PENDIENTE'
            );
    
            if ($transaccionCreada) {
                echo json_encode(['success' => true, 'id' => $transaccionCreada]);
            } else {
                throw new Exception("Error al insertar la transacción en la base de datos.");
            }
    
        } catch (Exception $e) {
            // Log de error para el desarrollador
            error_log("Error en registrarVentaPayphone: " . $e->getMessage());
            
            echo json_encode([
                'success' => false, 
                'message' => 'Error interno: ' . $e->getMessage()
            ]);
        }
        
        // 6. Terminamos la ejecución para evitar que el router cargue más vistas
        exit;
    }
    
    public function payphoneWebhook()
    {
        // Payphone envía JSON
        $raw = file_get_contents('php://input');
        file_put_contents(
            __DIR__ . '/payphone_webhook_log.txt',
            date('Y-m-d H:i:s') . " | " . $raw . PHP_EOL,
            FILE_APPEND
        );
    
        $data = json_decode($raw, true);
    
        if (!$data || !isset($data['transactionId'])) {
            http_response_code(400);
            echo 'Invalid payload';
            return;
        }
    
        $transactionId = $data['transactionId'];
        $clientTransactionId = $data['clientTransactionId'] ?? null;
        $status = $data['status'] ?? '';
    
        if ($status === 'Approved') {
            // 🔐 buscar transacción pendiente por clientTransactionId
            // actualizar estado a APROBADO
        }
    
        http_response_code(200);
        echo 'OK';
    }

    public function payphoneResponse()
    {
        $id = $_GET['id'] ?? null;
        $clientTxId = $_GET['clientTransactionId'] ?? null;
    
        if (!$id || !$clientTxId) {
            die('Respuesta inválida');
        }
    
        // 🔐 Token privado Payphone
        $payphoneToken = "m2SDrmV9eCGlVUtmIo5sAO6tdx-Pu-GoQQenkK-JQ_jHVOCHHWpB8SpW9ZYvj_i6ffpu-EGCE8gTi1OVhSmrAxQP2LengyDxkxAXhHE-itO35ZXLNlw0OGlnznCjTBNymFfAR6eK6syMCb_txjDFlAFvz9wIP4v91oU9bJeWplO-mXPVTM6rLJqAbAiRmlkZv4rwWxOFz0gqmq13AO-TjShk2SPX7QXNBAtbew07efz8btPg-rv_YAvMiHy_lnZUUkHuvzOCeiii-uFIbIn3RacDPcwuZH0p7-l87da1C-VHvPLTVRKkvUDbW18aRLOjP-ccx2VkX_S3Igrew8afxfjf-BQ";
    
        // 📡 Confirmar transacción con Payphone
        $payload = json_encode([
            'id' => (int)$id,
            'clientTxId' => $clientTxId
        ]);
    
        $ch = curl_init("https://pay.payphonetodoesposible.com/api/button/V2/Confirm");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$payphoneToken}",
                "Content-Type: application/json"
            ],
            CURLOPT_RETURNTRANSFER => true
        ]);
    
        $response = curl_exec($ch);
        curl_close($ch);
    
        // 🧪 LOG para debug (importante)
        file_put_contents(
            __DIR__ . '/DEBUG_confirm.txt',
            date('Y-m-d H:i:s') . ' | ' . $response . PHP_EOL,
            FILE_APPEND
        );
    
        $result = json_decode($response, true);
    
        if (!$result || !isset($result['statusCode'])) {
            die('Respuesta Payphone inválida');
        }
    
        // ✅ APROBADO
        if ($result['statusCode'] == 3) {
    
            $this->homeModel->updateTransactionStatus(
                $clientTxId,
                'APROBADO',
                $result['transactionId']
            );
    
            header('Location: ' . BASE_URL . '/response/confirmacion');
            exit;
        }
    
        // ❌ CANCELADO
        $this->homeModel->updateTransactionStatus(
            $clientTxId,
            'CANCELADO',
            null
        );
    
        header('Location: ' . BASE_URL . '/response/error');
        exit;
    }

}
