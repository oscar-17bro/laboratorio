<?php
file_put_contents("debug_ajax.txt", "Llamada AJAX recibida\n", FILE_APPEND);

require_once("logica/Cliente.php");
header('Content-Type: application/json');

if (isset($_POST["id"]) && isset($_POST["estado"])) {
    $id = $_POST["id"];
    $estado = $_POST["estado"];
    $nuevoEstado = ($estado == 1) ? 0 : 1;

    try {
        $cliente = new Cliente($id);
        $cliente->cambiarEstado($nuevoEstado);

        echo json_encode([
            "success" => true,
            "nuevoEstado" => $nuevoEstado
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "error" => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "error" => "Datos incompletos"
    ]);
}
?>
