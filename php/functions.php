<?php

// --- CONFIGURACIÓN DE LA BASE DE DATOS ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bauhausanti";


// --- FUNCIONES ---

/**
 * Conecta a la base de datos y devuelve el objeto de conexión.
 */
function db_connect() {
    global $servername, $username, $password, $dbname;
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

/**
 * Crea las tablas 'users' y 'contact_messages'.
 */
function setup_tables() {
    $conn = db_connect();
    $status_messages = [];

    $sql_users = "CREATE TABLE IF NOT EXISTS users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        email VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";

    if ($conn->query($sql_users) === TRUE) {
        $status_messages[] = "Tabla 'users' creada exitosamente o ya existente.";
    } else {
        $status_messages[] = "Error creando la tabla 'users': " . $conn->error;
    }

    $sql_messages = "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        email VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        sent_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if ($conn->query($sql_messages) === TRUE) {
        $status_messages[] = "Tabla 'contact_messages' creada exitosamente o ya existente.";
    } else {
        $status_messages[] = "Error creando la tabla 'contact_messages': " . $conn->error;
    }

    $conn->close();
    return $status_messages;
}

/**
 * Registra un nuevo usuario.
 */
function register_user() {
    $conn = db_connect();
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("Las contraseñas no coinciden.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        header("Location: ../login.html?status=reg_success");
    } else {
        header("Location: ../login.html?status=reg_error");
    }

    $stmt->close();
    $conn->close();
    exit();
}

/**
 * Guarda un mensaje de contacto.
 */
function save_contact_message() {
    $conn = db_connect();
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        header("Location: ../contacto.html?status=msg_success");
    } else {
        header("Location: ../contacto.html?status=msg_error");
    }

    $stmt->close();
    $conn->close();
    exit();
}


// --- MANEJADOR DE ACCIONES ---

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'setup') {
        $messages = setup_tables();
        // Mostrar mensajes de configuración
        echo "<h1>Resultado de la Configuración</h1>";
        foreach ($messages as $message) {
            echo "<div>" . htmlspecialchars($message) . "</div>";
        }
        echo "<p>Puedes eliminar el parámetro '?action=setup' de la URL.</p>";
    }
}

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'register') {
        register_user();
    } elseif ($action === 'contact') {
        save_contact_message();
    }
}

?>