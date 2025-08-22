<?php
class userClass
{
    private $db;

    function __construct()
    {
        // Se inicializa la conexión a la base de datos
        $this->db = getDB();
    }

    // Login de usuario
    public function userLogin($nombreUsuario, $password)
    {
        try {
            $db = getDB();
            // La consulta busca por nombre de usuario o correo
            $stmt = $db->prepare("SELECT idUsuario, contrasenaUsuario FROM usuario WHERE nombreUsuario = :nombreUsuario OR correoUsuario = :nombreUsuario");
            $stmt->bindParam(":nombreUsuario", $nombreUsuario, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if ($user && password_verify($password, $user->contrasenaUsuario)) {
                // Si las credenciales son correctas, se guarda el ID en la sesión
                $_SESSION['id'] = $user->idUsuario;
                return $user->idUsuario;
            } else {
                // Credenciales incorrectas
                return false;
            }
        } catch(PDOException $e) {
            error_log("Error en userLogin: " . $e->getMessage());
            return false;
        }
    }

    // Registrar usuario usando la función de la base de datos
    public function userRegistration($nombreUsuario, $correoUsuario,$hash_password)
    {
        try {
            $db = getDB();

            // Se llama a la función de la BD con los 3 parámetros y se captura el ID de retorno
            $stmt = $db->prepare("SELECT insertarUsuario(?, ?, ?)");
            $stmt->bindValue(1, $nombreUsuario, PDO::PARAM_STR);
            $stmt->bindValue(2, $correoUsuario, PDO::PARAM_STR);
            $stmt->bindValue(3, $hash_password, PDO::PARAM_STR);
            $stmt->execute();

            // Se obtiene el resultado de la llamada a la función (el ID del nuevo usuario o 0)
            $id = $stmt->fetchColumn();

            if ($id > 0) {
                // Si la función retorna un ID válido (> 0), el registro fue exitoso
                $_SESSION['id'] = $id;
                return $id;
            } else {
                // Si retorna 0, el usuario o correo ya existían
                return false;
            }
        } catch(PDOException $e) {
            error_log("Error en userRegistration: " . $e->getMessage());
            return false;
        }
    }

    // Obtener detalles del usuario
    public function userDetails($id)
    {
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT correoUsuario, nombreUsuario FROM usuario WHERE idUsuario = :idUsuario");
            $stmt->bindParam(":idUsuario", $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch(PDOException $e) {
            error_log("Error en userDetails: ". $e->getMessage());
        }
    }
}
?>
