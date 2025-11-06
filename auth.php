<?php
// auth.php
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (isset($data->action)) {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($data->action === 'register') {
            // User registration
            $query = "INSERT INTO users SET name=:name, email=:email, password=:password";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":name", $data->name);
            $stmt->bindParam(":email", $data->email);
            $password_hash = password_hash($data->password, PASSWORD_DEFAULT);
            $stmt->bindParam(":password", $password_hash);
            
            if ($stmt->execute()) {
                echo json_encode(array("message" => "User created successfully."));
            } else {
                echo json_encode(array("message" => "Unable to create user."));
            }
        }
        elseif ($data->action === 'login') {
            // User login
            $query = "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 0,1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $data->email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($data->password, $row['password'])) {
                    echo json_encode(array(
                        "success" => true,
                        "user" => array(
                            "id" => $row['id'],
                            "name" => $row['name'],
                            "email" => $row['email']
                        )
                    ));
                } else {
                    echo json_encode(array("success" => false, "message" => "Invalid password."));
                }
            } else {
                echo json_encode(array("success" => false, "message" => "User not found."));
            }
        }
    }
}
?>