<?php

// Permitir solicitudes de origen cruzado (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

// Manejar solicitudes OPTIONS (preflight requests)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/utils/Router.php';
require_once __DIR__ . '/models/User.php'; // Incluye el modelo de usuario actualizado
require_once __DIR__ . '/utils/JWT.php';

$router = new Router();

// Definir rutas de la API
$router->post('/auth/register', function() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validación básica de campos
    if (empty($data['username']) || empty($data['lastname']) || empty($data['email']) || empty($data['password']) || empty($data['celphone']) || empty($data['role'])) {
        echo json_encode(['error' => 'Todos los campos son obligatorios.']);
        http_response_code(400); // Bad Request
        return;
    }

    $user = new User(); // Instancia el modelo de usuario
    $result = $user->register($data['username'], $data['lastname'], $data['email'], $data['password'], $data['celphone'], $data['role']);

    if ($result['success']) {
        // Generar un token JWT válido por 1 hora
        $token = JWT::encode(['sub' => $data['email'], 'exp' => time() + (60 * 60)]); 
        echo json_encode(['token' => $token]);
    } else {
        echo json_encode(['error' => $result['message']]);
        http_response_code(409); // Conflict (ej. usuario ya existe)
    }
});

$router->post('/auth/login', function() {
    $data = json_decode(file_get_contents('php://input'), true);

    // Validación básica de campos
    if (empty($data['email']) || empty($data['password'])) {
        echo json_encode(['error' => 'El correo electrónico y la contraseña son obligatorios.']);
        http_response_code(400); // Bad Request
        return;
    }

    $user = new User(); // Instancia el modelo de usuario
    $loggedInUser = $user->login($data['email'], $data['password']);

    if ($loggedInUser) {
        // Generar un token JWT válido por 1 hora
        $token = JWT::encode(['sub' => $loggedInUser['email'], 'exp' => time() + (60 * 60)]); 
        echo json_encode(['token' => $token]);
    } else {
        echo json_encode(['error' => 'Credenciales inválidas.']);
        http_response_code(401); // Unauthorized
    }
});

$router->post('/auth/logout', function() {
    // Para la autenticación basada en tokens, el "logout" en el servidor
    // significa principalmente invalidar el token del lado del cliente.
    // Si tuvieras sesiones en el servidor, las destruirías aquí.
    // Para este ejemplo, simplemente devolvemos éxito.
    echo json_encode(['message' => 'Sesión cerrada exitosamente.']);
});

// Despachar la solicitud
$router->dispatch();

?>