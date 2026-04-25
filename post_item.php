<?php
session_start();
include('config.php');
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();

}



$title       = mysqli_real_escape_string($conn, $_POST['item_name']);
$category    = mysqli_real_escape_string($conn, $_POST['category_choice']);
$location    = mysqli_real_escape_string($conn, $_POST['location']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$type        = mysqli_real_escape_string($conn, $_POST['type']); 


$user_id = $_SESSION['user_id']; 


$sql = "INSERT INTO items (user_id, title, description, category, type, status, location) 
        VALUES ('$user_id', '$title', '$description', '$category', '$type', 'Active', '$location')";

if (mysqli_query($conn, $sql)) {
    echo "Item successfully enlisted!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report an Item - ULAB Lost & Found</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="form-container">
        <a href="Main_menu.php" style="text-decoration: none; color: #007bff;">← Back to Main Menu</a>
        
        <h2>Report Lost or Found Item</h2>
        <form action="post_item.php" method="POST">
            <label>Item Name:</label>
            <input type="text" name="title" required placeholder="e.g. Blue Wallet">

            <label>Type:</label>
            <select name="type" required>
                <option value="Lost">I Lost This</option>
                <option value="Found">I Found This</option>
            </select>

            <label>Category:</label>
            <select name="category" required>
                <option value="Electronics">Electronics</option>
                <option value="Documents">Documents</option>
                <option value="Accessories">Personal Accessories</option>
                <option value="Other">Other</option>
            </select>

            <label>Last Seen Location:</label>
            <input type="text" name="location" required placeholder="e.g. ULAB Building B Library">

            <label>Detailed Description:</label>
            <textarea name="description" rows="5" required placeholder="Describe any unique marks, colors, or brands..."></textarea>

            <button type="submit" class="btn-submit">Post Listing</button>
        </form>
    </div>
</body>
</html>