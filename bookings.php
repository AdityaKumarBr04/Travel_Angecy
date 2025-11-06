<?php
// bookings.php
include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get user's bookings
    if (isset($_GET['user_id'])) {
        $query = "SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_GET['user_id']);
        $stmt->execute();
        
        $bookings = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = $row;
        }
        
        echo json_encode($bookings);
    }
}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create new booking
    $data = json_decode(file_get_contents("php://input"));
    
    $query = "INSERT INTO bookings SET 
        user_id=:user_id, 
        destination=:destination, 
        travel_date=:travel_date, 
        duration=:duration, 
        travelers=:travelers, 
        accommodation=:accommodation, 
        transport=:transport, 
        full_name=:full_name, 
        email=:email, 
        phone=:phone, 
        nationality=:nationality, 
        special_requests=:special_requests";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":user_id", $data->user_id);
    $stmt->bindParam(":destination", $data->destination);
    $stmt->bindParam(":travel_date", $data->travel_date);
    $stmt->bindParam(":duration", $data->duration);
    $stmt->bindParam(":travelers", $data->travelers);
    $stmt->bindParam(":accommodation", $data->accommodation);
    $stmt->bindParam(":transport", $data->transport);
    $stmt->bindParam(":full_name", $data->full_name);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":phone", $data->phone);
    $stmt->bindParam(":nationality", $data->nationality);
    $stmt->bindParam(":special_requests", $data->special_requests);
    
    if ($stmt->execute()) {
        echo json_encode(array("success" => true, "message" => "Booking created successfully."));
    } else {
        echo json_encode(array("success" => false, "message" => "Unable to create booking."));
    }
}
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Delete booking
    $data = json_decode(file_get_contents("php://input"));
    
    $query = "DELETE FROM bookings WHERE id = ? AND user_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $data->booking_id);
    $stmt->bindParam(2, $data->user_id);
    
    if ($stmt->execute()) {
        echo json_encode(array("success" => true, "message" => "Booking deleted successfully."));
    } else {
        echo json_encode(array("success" => false, "message" => "Unable to delete booking."));
    }
}
?>