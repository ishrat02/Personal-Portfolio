<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM contacts WHERE id = $id LIMIT 1");
    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            "first_name" => $row['first_name'],
            "last_name"  => $row['last_name'],
            "email"      => $row['email'],
            "phone"      => $row['phone'],
            "services"   => $row['services'],
            "message"    => $row['message'],
            "date"       => date("d M Y, h:i A", strtotime($row['created_at']))
        ]);
    }
}
mysqli_close($conn);
?>