<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$phone = $data['phone'];
$location = $data['location'];
$emergencyType = $data['emergencyType'];
$message = $data['message'];

$sql = "INSERT INTO emergencies (name, phone, location, emergencyType, message)
        VALUES ('$name', '$phone', '$location', '$emergencyType', '$message')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Emergency saved successfully"]);
} else {
    echo json_encode(["error" => "Failed to save data"]);
}
?>