<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clinica";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Conexión fallida: " . $conn->connect_error]));
}

$nombre_completo = $_POST['nombre_completo'];
$edad = $_POST['edad'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];
$telefono_familiar = $_POST['telefono_familiar'];
$ips = $_POST['ips'];
$alergias = $_POST['alergias'];
$diabetes = $_POST['diabetes'];
$presion_arterial = $_POST['presion_arterial'];
$otros_antecedentes = $_POST['otros_antecedentes'];

$sql = "INSERT INTO pacientes (nombre_completo, edad, direccion, telefono, email, telefono_familiar, ips, alergias, diabetes, presion_arterial, otros_antecedentes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(["status" => "error", "message" => "Error en la preparación: " . $conn->error]);
    exit;
}

$stmt->bind_param(
    "sisssssssss",
    $nombre_completo,
    $edad,
    $direccion,
    $telefono,
    $email,
    $telefono_familiar,
    $ips,
    $alergias,
    $diabetes,
    $presion_arterial,
    $otros_antecedentes
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
