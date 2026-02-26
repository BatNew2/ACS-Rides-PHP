<?php
    $conn = new mysqli(
    "localhost",
    "u654450900_unityf",
    "Unityf1!",
    "u654450900_unity"
);
if ($conn->connect_error) {
    die("" . $conn->connect_error);
}
session_start();
    $size = $_GET['size'];
    $prod = $_GET['product'];
    if (isset($_SESSION['username'])) {
    $user = $_SESSION['username'];
    $sql = "SELECT * FROM keranjang WHERE user = '$user'";
    $result = $conn->query($sql);
    if ($result) {
        if ($result->num_rows > 0) {
            $keranjang = $result->fetch_assoc();
        } else {
            echo 'no user found';
        }
    }
    if (!str_contains($keranjang['barang'], $prod . "-" . $size)) {
     $new = $keranjang['barang'] . "$prod-$size-1,";
    $sql =
        "UPDATE keranjang SET barang = ? WHERE user = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $new, $user);
    
            if ($stmt->execute()) {
                echo "Column updated successfully";
            } else {
                echo "Error updating column: " . $stmt->error;
            }
    
            // Close the statement
            $stmt->close();
        } else {
            echo "Error in preparing statement: " . $conn->error;
    }   
    } 
    } else {
        echo 'no';
    }
    $conn->close();
?>