<?php

require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table_name = "users"; // Nombre de tu tabla de usuarios

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function register($username, $lastname, $email, $password, $celphone, $role) {
        // Verificar si el correo electrónico ya existe
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1 OFFSET 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Ya existe un usuario con este correo electrónico.'];
        }

        // Insertar nuevo usuario
        // La columna en la DB se llama 'password'
        $query = "INSERT INTO " . $this->table_name . " (username, lastname, email, password, celphone, role) VALUES (:username, :lastname, :email, :password, :celphone, :role)";
        
        $stmt = $this->conn->prepare($query);

        // Hashear la contraseña antes de guardarla
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // <-- CORRECCIÓN: Usar password_hash y guardar en $hashed_password 

        // Limpiar datos y vincular parámetros
        $username = htmlspecialchars(strip_tags($username));
        $lastname = htmlspecialchars(strip_tags($lastname));
        $email = htmlspecialchars(strip_tags($email));
        $celphone = htmlspecialchars(strip_tags($celphone));
        $role = htmlspecialchars(strip_tags($role));

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":lastname", $lastname);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password); // <-- Vincula la variable hasheada al placeholder :password 
        $stmt->bindParam(":celphone", $celphone);
        $stmt->bindParam(":role", $role);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Usuario registrado exitosamente.'];
        }

        return ['success' => false, 'message' => 'Error al registrar el usuario.'];
    }

    public function login($email, $password) {
        // Seleccionar la columna 'password' que contiene el hash
        $query = "SELECT id, username, lastname, email, password, celphone, role FROM " . $this->table_name . " WHERE email = :email LIMIT 1 OFFSET 0";
        
        $stmt = $this->conn->prepare($query);
        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $hashedPasswordFromDB = $row['password']; // <-- Obtener el hash almacenado en la columna 'password' 

            // Verificar la contraseña
            if (password_verify($password, $hashedPasswordFromDB)) { // <-- Comparar input con hash de la DB 
                // Devolver los datos del usuario (sin el hash de la contraseña)
                unset($row['password']); // <-- Eliminar la columna 'password' del array antes de devolver 
                return $row;
            }
        }
        return false; // Credenciales inválidas
    }

    public function findByEmail($email) {
        // No se selecciona la contraseña aquí, lo cual es correcto
        $query = "SELECT id, username, lastname, email, celphone, role FROM " . $this->table_name . " WHERE email = :email LIMIT 1 OFFSET 0";
        $stmt = $this->conn->prepare($query);
        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }
}

?>