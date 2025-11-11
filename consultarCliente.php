<?php
require_once ("logica/Persona.php");
require_once ("logica/Cliente.php");

$cliente = new Cliente();
$clientes = $cliente->consultar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cocina Etílica</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body>
<div class="container">
    <div class="row mt-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3>Consultar Cliente</h3>
                </div>
                <div class="card-body">
                    <?php
                    if (count($clientes) == 0) {
                        echo "<div class='alert alert-warning' role='alert'>No hay registros</div>";
                    } else {
                    ?>
                    <table class="table table-striped table-hover text-center align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Fecha de Nacimiento</th>
                                <th>Correo</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        foreach ($clientes as $c) {
                            $estado = $c->getEstado(); // usa tu getter
                            $icono = $estado == 1 
                                ? "<i class='fa-solid fa-check text-success fs-5'></i>" 
                                : "<i class='fa-solid fa-xmark text-danger fs-5'></i>";
                            $accion = $estado == 1 ? "Deshabilitar" : "Habilitar";
                            $colorBtn = $estado == 1 ? "btn-danger" : "btn-success";
                            $iconoBtn = $estado == 1 ? "fa-xmark" : "fa-check";

                            echo "<tr id='fila_" . $c->getId() . "'>";
                            echo "<td>" . $c->getNombre() . "</td>";
                            echo "<td>" . $c->getApellido() . "</td>";
                            echo "<td>" . $c->getFechaNacimiento() . "</td>";
                            echo "<td>" . $c->getCorreo() . "</td>";
                            echo "<td id='estado_" . $c->getId() . "'>$icono</td>";
                            echo "<td>
                                    <button class='btn $colorBtn btn-sm cambiarEstado' 
                                            data-id='" . $c->getId() . "' 
                                            data-estado='$estado'>
                                            <i class='fa-solid $iconoBtn'></i> $accion
                                    </button>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $(".cambiarEstado").click(function(){
        let boton = $(this);
        let id = boton.data("id");
        let estado = boton.data("estado");

        $.ajax({
            url: "cambiarEstadoCliente.php",
            type: "POST",
            data: { id: id, estado: estado },
            dataType: "json",
            success: function(respuesta){
                if(respuesta.success){
                    let nuevoEstado = respuesta.nuevoEstado;
                    boton.data("estado", nuevoEstado);

                    if(nuevoEstado == 1){
                        boton.removeClass("btn-success").addClass("btn-danger");
                        boton.html("<i class='fa-solid fa-xmark'></i> Deshabilitar");
                        $("#estado_" + id).html("<i class='fa-solid fa-check text-success fs-5'></i>");
                    } else {
                        boton.removeClass("btn-danger").addClass("btn-success");
                        boton.html("<i class='fa-solid fa-check'></i> Habilitar");
                        $("#estado_" + id).html("<i class='fa-solid fa-xmark text-danger fs-5'></i>");
                    }
                }
            },
            error: function(){
                alert("Error al cambiar el estado del cliente");
            }
        });
    });
});
</script>
</body>
</html>
