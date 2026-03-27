<?php

require_once __DIR__ . '/../models/AdminModel.php';

class AdminController
{
    private $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /* =====================================================
       AUTENTICACI脫N
    ===================================================== */

    private function checkAuth()
    {
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: ' . BASE_PATH . '/admin/login');
            exit;
        }
    }

    public function login()
    {
        if (!empty($_SESSION['admin_logged_in'])) {
            header('Location: ' . BASE_PATH . '/admin/dashboard');
            exit;
        }
        $this->renderView('admin/admin_login_view');
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_PATH . '/admin/login');
            exit;
        }

        $usuario  = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->adminModel->verifyUser($usuario, $password)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $usuario;

            header('Location: ' . BASE_PATH . '/admin/dashboard');
            exit;
        }

        $this->renderView('admin/admin_login_view', [
            'error' => 'Usuario o contraseña incorrectos'
        ]);
    }

    public function logout()
    {
        session_destroy();
        header('Location: ' . BASE_PATH . '/admin/login');
        exit;
    }

    /* =====================================================
       DASHBOARD
    ===================================================== */

    /**
     * Ruta:
     *  /admin/dashboard
     *  /admin/dashboard/APROBADO
     *  /admin/dashboard/PENDIENTE
     *  /admin/dashboard/RECHAZADO
     */
    public function dashboard($estado = null)
    {
        $this->checkAuth();

        // Validar estado permitido
        $estadosValidos = ['APROBADO', 'PENDIENTE', 'RECHAZADO'];

        if ($estado && !in_array($estado, $estadosValidos)) {
            $estado = null;
        }

        // Datos
        $counts = $this->adminModel->getDashboardCounts();
        $countsEntrada = $this->adminModel->getDashboardEntradaCounts();

        if ($estado) {
            $participantes = $this->adminModel->getParticipantsByStatus($estado);
        } else {
            $participantes = $this->adminModel->getAllParticipantsWithTransactions();
        }

        $data = [
            'participantes' => $participantes,
            'counts' => $counts,
            'countsEntrada' => $countsEntrada,
            'estadoActual' => $estado,
            'entradaActual' => null,
            'mensaje' => $_GET['mensaje'] ?? null
        ];

        $this->renderView('admin/admin_dashboard_view', $data);
    }

    /* =====================================================
       DASHBOARD ENTRADA
    ===================================================== */

    /**
     * Ruta:
     *  /admin/dashboardEntrada
     *  /admin/dashboardEntrada/Academico
     *  /admin/dashboardEntrada/General
     *  /admin/dashboardEntrada/Stand
     */
    public function dashboardEntrada($entrada = null)
    {
        $this->checkAuth();

        // Validar entrada permitida
        $entradasValidas = ['Academico', 'General', 'Stand'];

        if ($entrada && !in_array($entrada, $entradasValidas)) {
            $entrada = null;
        }

        // Datos
        $counts = $this->adminModel->getDashboardCounts();
        $countsEntrada = $this->adminModel->getDashboardEntradaCounts();

        if ($entrada) {
            $participantes = $this->adminModel->getParticipantsByEntrada($entrada);
        } else {
            $participantes = $this->adminModel->getAllParticipantsWithTransactions();
        }

        $data = [
            'participantes' => $participantes,
            'counts' => $counts,
            'countsEntrada' => $countsEntrada,
            'estadoActual' => null, // Separado
            'entradaActual' => $entrada,
            'mensaje' => $_GET['mensaje'] ?? null
        ];

        $this->renderView('admin/admin_dashboard_view', $data);
    }

    /* =====================================================
       EDITAR ESTADO
    ===================================================== */

    public function editarEstado($participanteId)
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $transaccion = $this->adminModel->getTransactionByParticipantId($participanteId);
            $this->renderView('admin/admin_edit_status_view', compact('transaccion'));
            return;
        }

        $transaccionId = (int)($_POST['transaccion_id'] ?? 0);
        $nuevoEstado   = $_POST['estado'] ?? 'PENDIENTE';

        if ($this->adminModel->updateTransactionState($transaccionId, $nuevoEstado)) {
            $mensaje = "Estado actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar estado.";
        }

        header('Location: ' . BASE_PATH . '/admin/dashboard?mensaje=' . urlencode($mensaje));
        exit;
    }

    /* =====================================================
       ELIMINAR
    ===================================================== */

    public function eliminarTransaccion($transaccionId)
    {
        $this->checkAuth();

        if ($this->adminModel->deleteTransaction($transaccionId)) {
            $mensaje = "Transacci贸n eliminada correctamente.";
        } else {
            $mensaje = "Error al eliminar la transacci贸n.";
        }

        header('Location: ' . BASE_PATH . '/admin/dashboard?mensaje=' . urlencode($mensaje));
        exit;
    }

    /* =====================================================
       EXPORTAR APROBADOS
    ===================================================== */

    public function exportarAprobados()
    {
        $this->checkAuth();

        $aprobados = $this->adminModel->getApprovedParticipantsData();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=aprobados_' . date('Ymd') . '.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Nombre', 'Apellido', 'Email', 'Entrada', 'Monto'], ';');

        foreach ($aprobados as $p) {
            fputcsv($output, [
                $p['nombre_completo'],
                $p['apellido_completo'],
                $p['email'],
                $p['tipo_entrada'],
                $p['monto']
            ], ';');
        }

        fclose($output);
        exit;
    }

    /* =====================================================
       RENDER
    ===================================================== */

    private function renderView($viewName, $data = [])
    {
        extract($data);
        $path = APP_PATH . '/views/' . $viewName . '.php';

        if (!file_exists($path)) {
            http_response_code(500);
            die("Vista no encontrada: {$path}");
        }

        require $path;
    }
}
