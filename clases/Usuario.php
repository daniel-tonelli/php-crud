<?php 
require_once ("clases/DBController.php");
class Usuario
{
    private $db_handle;
    
    function __construct() {
        $this->db_handle = new DBController();
    }
    
    function addUsuario($usuario, $password, $rol) {
        $query = "INSERT INTO usuarios (usuario, password, id_rol) VALUES (?, ?, ?)";
        $paramType = "ssi";
        $paramValue = array(
            $usuario,
            $password,
            $rol
        );
        
        $insertId = $this->db_handle->insert($query, $paramType, $paramValue);
        return $insertId;
    }
    
    function editUsuario($usuario, $password, $rol, $id) {
        $query = "UPDATE usuarios SET usuario  = ?,password  = ?,rol  = ? WHERE id = ?";
        $paramType = "ssii";
        $paramValue = array(
            $usuario,
            $password,
            $rol,
            $id
        );
        
        $this->db_handle->update($query, $paramType, $paramValue);
    }
    
    function deleteUsuario($usuario_id) {
        $query = "DELETE FROM usuarios WHERE id = ?";
        $paramType = "i";
        $paramValue = array(
            $usuario_id
        );
        $this->db_handle->update($query, $paramType, $paramValue);
    }
    
    function getUsuarioById($usuario_id) {
        $query = "SELECT * FROM usuarios WHERE id = ?";
        $paramType = "i";
        $paramValue = array(
            $usuario_id
        );
        
        $result = $this->db_handle->runQuery($query, $paramType, $paramValue);
        return $result;
    }
    
    function getAllUsuario() {
        $sql = "SELECT * FROM usuarios ORDER BY id";
        $result = $this->db_handle->runBaseQuery($sql);
        return $result;
    }
}
?>