<?php
include "Config/db_connect.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) :'';
    $category = isset($_POST['category']) ? htmlspecialchars($_POST['category']) : '';
    $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;

    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $imageName = ($image['name']);
        $imageTmpPath = $image['tmp_name'];
        $imageSize = $image['size'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        
        if (!in_array($imageExt, $allowedExts)) {
            echo "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }

        if ($imageSize > 2 * 1024 * 1024) { 
            echo "Image size must be less than 2MB.";
        }

        
        $newImageName = uniqid() . "." . $imageExt;

       
        $uploadDir = "uploads/";
        $uploadPath = $uploadDir . $newImageName;
       
        
        if (move_uploaded_file($imageTmpPath, $uploadPath)) {
            echo "uploaded image.". htmlspecialchars($newImageName);
        }
    } else {
        echo "Image is required.";
    }

    
    try {
        $stmt = $conn->prepare("INSERT INTO electronics ( name, category, price, image) VALUES (?,?,?,?)");
        $stmt->execute([ $name,$category,$price,$uploadPath]);
        header("Location: index.php");
        exit(); 

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
} else {
    die("Invalid request.");
}

?>