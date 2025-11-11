<?php
class ClienteDAO {
    private $id;
    private $nombre;
    private $apellido;
    private $fechaNacimiento;
    private $correo;
    private $clave;
    private $estado;

    public function __construct($id=0, $nombre="", $apellido="", $fechaNacimiento="", $correo="", $clave="", $estado=0){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->correo = $correo;
        $this->clave = $clave;
        $this->estado = $estado;
    }
    
    public function registrar(){
        return "INSERT INTO Cliente(nombre, apellido, fechaNacimiento, correo, clave)
                VALUES ('{$this->nombre}', '{$this->apellido}', '{$this->fechaNacimiento}', '{$this->correo}', md5('{$this->clave}'))";
    }

    public function consultar(){
        return "SELECT idCliente, nombre, apellido, fechaNacimiento, correo, estado
                FROM Cliente";
    }

    public function consultarPorID(){
        return "SELECT nombre, apellido, fechaNacimiento, correo, estado
                FROM Cliente
                WHERE idCliente = {$this->id}";
    }

    public function autenticar(){
        return "SELECT idCliente
                FROM Cliente
                WHERE correo = '{$this->correo}' AND clave = md5('{$this->clave}')";
    }

    // 👇 NUEVO método necesario para AJAX
    public function cambiarEstado() {
        return "UPDATE Cliente SET estado = {$this->estado} WHERE idCliente = {$this->id}";
    }
}
?>
