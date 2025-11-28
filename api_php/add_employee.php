<?php

include 'condb.php';

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);

        if (isset($data['first_name'], $data['last_name'], $data['address'], $data['phone'],  $data['image'])) {
            $stmt = $conn->prepare("INSERT INTO employees (emp_id, first_name, last_name, address, phone, image) VALUES (:emp_id, :first_name, :last_name, :address, :phone, :image)");
            $stmt->bindParam(':emp_id', $data['emp_id']);
            $stmt->bindParam(':first_name', $data['first_name']);
            $stmt->bindParam(':last_name', $data['last_name']);
            $stmt->bindParam(':address', $data['address']);
            $stmt->bindParam(':phone', $data['phone']);
            $stmt->bindParam(':image', $data['image']);

            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "ลงทะเบียนสำเร็จ"]);
            } else {
                echo json_encode(["success" => false, "message" => "เกิดข้อผิดพลาดในการบันทึก"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "กรุณากรอกข้อมูลให้ครบถ้วน"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Method not allowed"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>