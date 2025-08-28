<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'connection.php';

$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method){
    case 'GET':
        if(!empty($_GET["id"])){
            $id = intval($_GET["id"]);
            get_item($id);
        } else {
            get_items();
        }
        break;
    case 'POST':
        add_item();
        break;
    case 'PUT':
        $id = intval($_GET["id"]);
        update_item($id);
        break;
    case 'DELETE':
        $id = intval($_GET["id"]);
        delete_item($id);
        break;
    default:
        header("HTTP/1.0 405 Method Not Allowed");
        break;
}

function get_items(){
    global $conn;
    $result = $conn->query("SELECT * FROM items");
    $items = array();
    while($row = $result->fetch_assoc()){
        $items[] = $row;
    }
    echo json_encode($items);
}

function get_item($id){
    global $conn;
    $result = $conn->query("SELECT * FROM items WHERE id=$id");
    $item = $result->fetch_assoc();
    echo json_encode($item);
}

function add_item(){
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $conn->real_escape_string($data["name"]);
    $description = $conn->real_escape_string($data["description"]);
    $query = "INSERT INTO items (name, description) VALUES ('$name','$description')";
    if($conn->query($query)){
        echo json_encode(["status"=>"success","message"=>"Item added successfully"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Failed to add item"]);
    }
}

function update_item($id){
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $conn->real_escape_string($data["name"]);
    $description = $conn->real_escape_string($data["description"]);
    $query = "UPDATE items SET name='$name', description='$description' WHERE id=$id";
    if($conn->query($query)){
        echo json_encode(["status"=>"success","message"=>"Item updated successfully"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Failed to update item"]);
    }
}

function delete_item($id){
    global $conn;
    $query = "DELETE FROM items WHERE id=$id";
    if($conn->query($query)){
        echo json_encode(["status"=>"success","message"=>"Item deleted successfully"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Failed to delete item"]);
    }
}
?>
