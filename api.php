<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "test_api";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {

    case 'GET':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = $conn->query("SELECT * FROM users WHERE id = $id");
            $data = $result->fetch_assoc();
        } else {
            $result = $conn->query("SELECT * FROM users");
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        echo json_encode($data);
        break;

    case 'POST':
        $name = $input['name'];
        $email = $input['email'];
        $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(["message" => "New user created successfully"]);
        } else {
            echo json_encode(["error" => "Error: " . $conn->error]);
        }
        break;

    case 'PUT':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $name = $input['name'];
            $email = $input['email'];
            $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(["message" => "User updated successfully"]);
            } else {
                echo json_encode(["error" => "Error updating record: " . $conn->error]);
            }
        }
        break;

    case 'DELETE':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "DELETE FROM users WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(["message" => "User deleted successfully"]);
            } else {
                echo json_encode(["error" => "Error deleting record: " . $conn->error]);
            }
        }
        break;

    default:
        echo json_encode("Enter valid request..!");
}

$conn->close();
