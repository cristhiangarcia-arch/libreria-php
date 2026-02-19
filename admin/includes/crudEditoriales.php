<?php
require_once("database.php");

class Editoriales {
    public function showEditoriales() {
        try {
            $sqlConnection = new Connection();
            $mySQL = $sqlConnection->getConnection();

            $sql = "SELECT * FROM editoriales";
            $result = $mySQL->query($sql);

            $sqlConnection->closeConnection($mySQL);

            return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        } catch (Exception $e) {
            return [];
        }
    }

    public function getById($id) {
        $db = new Connection();
        $conn = $db->getConnection();

        $sql = "SELECT * FROM editoriales WHERE id_editorial = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $db->closeConnection($conn);
        return $result ? $result->fetch_assoc() : null;
    }

    public function insertarEditorial($editorial, $telefono, $direccion) {
        $db = new Connection();
        $conn = $db->getConnection();

        $sql = "INSERT INTO editoriales (editorial, telefono, direccion) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sis", $editorial, $telefono, $direccion);
        $stmt->execute();

        $db->closeConnection($conn);
    }

    public function actualizarEditorial($id, $editorial, $telefono, $direccion) {
        $db = new Connection();
        $conn = $db->getConnection();

        $sql = "UPDATE editoriales SET editorial = ?, telefono = ?, direccion = ? WHERE id_editorial = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisi", $editorial, $telefono, $direccion, $id);
        $stmt->execute();

        $db->closeConnection($conn);
    }

    public function eliminarEditorial($id) {
        $db = new Connection();
        $conn = $db->getConnection();

        $sql = "DELETE FROM editoriales WHERE id_editorial = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $db->closeConnection($conn);
    }
}
?>
