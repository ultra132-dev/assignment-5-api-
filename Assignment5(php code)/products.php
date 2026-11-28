<?php
require_once 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decode = json_decode(file_get_contents('php://input'), true);

    $sql = "INSERT INTO products (name, code, description, price, supplier_id, image) VALUES (?, ?, ?, ?, ?, ?)";

    $name = $decode['name'] ?? '';
    $code = $decode['code'] ?? '';
    $description = $decode['description'] ?? '';
    $price = $decode['price'] ?? '';
    $supplier_id = $decode['supplier_id'] ?? 0;
    $image = $decode['image'] ?? null;

    $stmt1 = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt1 , 'ssssis',
    $name, 
    $code, 
    $description,
    $price, 
    $supplier_id, 
    $image
    );
    mysqli_stmt_execute($stmt1);

    echo json_encode ([
        "message" => "Product added successfully",
        "product_id" => mysqli_insert_id($conn)
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT'){
    
    $decode = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($decode['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid Product ID']);
        exit;
    }

    if ($id) {
        $sql = "UPDATE products SET name = ?, code = ?, description = ?, price = ?, supplier_id = ?, image = ? WHERE id = ?";
        $stmt2 = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt2, 'ssssisi',
            $decode['name'],
            $decode['code'],
            $decode['description'],
            $decode['price'],
            $decode['supplier_id'],
            $decode['image'],
            $id
        );
        mysqli_stmt_execute($stmt2);

        echo json_encode([
            "message" => "Product updated successfully",
            "product_id" => $id
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Product ID is required for update']);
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

    $sql = "DELETE FROM products WHERE id = ?";
    $stmt3 = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt3, 'i', $id);
    mysqli_stmt_execute($stmt3);

    if (mysqli_stmt_affected_rows($stmt3) > 0) {
        echo json_encode(['message' => 'Product deleted successfully']);
    } else {
        http_response_code(404);
        echo json_encode([
            'error' => 'Product not found',
            'product_id' => $id
        ]);
    }
    exit;
}
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC));

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
$id = $_GET['id'] ?? null;
if ($id) {
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
   if ($product) {
        echo json_encode($product);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
    }
} else {
    echo json_encode(['error' => 'Product ID is required']);
}
}


