<?php
require_once 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decode = json_decode(file_get_contents('php://input'), true);

    $sql = "INSERT INTO supplier (name, phone, email, birth_date) VALUES (?, ?, ?, ?)";

    $name = $decode['name'] ?? '';
    $phone = $decode['phone'] ?? '';
    $email = $decode['email'] ?? '';
    $birth_date = $decode['birth_date'] ?? null;


    $stmt1 = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt1 , 'ssss',
    $name, 
    $phone, 
    $email,
    $birth_date
    );
    mysqli_stmt_execute($stmt1);

    echo json_encode ([
        "message" => "Supplier added successfully",
        "supplier_id" => mysqli_insert_id($conn)
    ]);
    exit;
}



if ($_SERVER['REQUEST_METHOD'] === 'PUT'){
    
    $decode = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($decode['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid Supplier ID']);
        exit;
    }

    if ($id) {
        $sql = "UPDATE supplier SET name = ?, phone = ?, email = ?, birth_date = ? WHERE id = ?";
        $stmt2 = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt2, 'ssssi',
            $decode['name'],
            $decode['phone'],
            $decode['email'],
            $decode['birth_date'],
            $id
        );
        mysqli_stmt_execute($stmt2);

        echo json_encode([
            "message" => "Supplier updated successfully",
            "supplier_id" => $id
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Supplier ID is required for update']);
    }

}

if($_SERVER['REQUEST_METHOD'] === 'DELETE'){
    $decode = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($decode['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid Product ID']);
        exit;
    }

    $sql = "DELETE FROM supplier WHERE id = ?";
    $stmt3 = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt3, 'i', $id);
    mysqli_stmt_execute($stmt3);

    if (mysqli_stmt_affected_rows($stmt3) > 0) {
        echo json_encode(['message' => 'Supplier deleted successfully']);
    } else {
        http_response_code(404);
        echo json_encode([
            'error' => 'Supplier not found',
            'supplier_id' => $id
        ]);
    }
    exit;
}

$sql = "SELECT * FROM supplier";
$result = mysqli_query($conn, $sql);

echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC));

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
$id = $_GET['id'] ?? null;
if ($id) {
    $sql = "SELECT * FROM supplier WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $supplier = mysqli_fetch_assoc($result);
   if ($supplier) {
        echo json_encode($supplier);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Supplier not found']);
    }
} else {
    echo json_encode(['error' => 'Supplier ID is required']);
}
}


