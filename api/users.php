<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../config/database.php";

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $db->query("SELECT * FROM users");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($data);
        break;

   
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!empty($input['username']) && !empty($input['email']) && !empty($input['password'])) {
            $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$input['username'], $input['email'], $input['password']]);
            echo json_encode(["message" => "User created successfully"]);
        } else {
            echo json_encode(["message" => "Invalid input"]);
        }
        break;

   
    case 'PUT':
        parse_str($_SERVER['QUERY_STRING'], $params);
        $id = $params['id'] ?? null;
        $input = json_decode(file_get_contents("php://input"), true);
        if ($id && !empty($input)) {
            $stmt = $db->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
            $stmt->execute([$input['username'], $input['email'], $input['password'], $id]);
            echo json_encode(["message" => "User updated successfully"]);
        } else {
            echo json_encode(["message" => "Invalid input or missing ID"]);
        }
        break;

   
    case 'DELETE':
        parse_str($_SERVER['QUERY_STRING'], $params);
        $id = $params['id'] ?? null;
        if ($id) {
            $stmt = $db->prepare("DELETE FROM users WHERE id=?");
            $stmt->execute([$id]);
            echo json_encode(["message" => "User deleted successfully"]);
        } else {
            echo json_encode(["message" => "Missing ID"]);
        }
        break;

    default:
        echo json_encode(["message" => "Method not allowed"]);
        break;
}
?>
