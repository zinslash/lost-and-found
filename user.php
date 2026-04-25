<?php
session_start();
include 'config.php'; 


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


$current_user_name = $_SESSION['username'];
$user_id = $_SESSION['user_id']; 
$user_role = $_SESSION['role'];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_listing'])) {
    $title = mysqli_real_escape_string($conn, $_POST['item_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category_choice']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    
    $sql = "INSERT INTO items (user_id, title, description, category, type, status, location) 
            VALUES ('$user_id', '$title', '$description', '$category', '$type', 'Active', '$location')";

    if (mysqli_query($conn, $sql)) {
        header("Location: list.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ULAB Lost & Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="user.css">
</head>
<body class="admin-page">




<div class="welcome-section">
    <h1>Welcome, <?php echo htmlspecialchars($current_user_name); ?>!</h1>
   
</div>

 <nav class="top-header">
    <div class="header-logo">
        <img src="images.png" alt="ULAB Logo">
    </div>
    <div class="header-links">
        <a href="Main_menu.php">Home</a>
        <a href="#">Work</a>
        <a href="#">Support</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>



<aside class="sidebar">
    <div class="profile-section">
        <div class="profile-img-container">
            <img src="profile.jpg" alt="Admin">
        </div>
      <div class="welcome-section">
    <h1><?php echo htmlspecialchars($current_user_name); ?></h1>
    
</div>
    </div>
    <ul class="side-menu">
        <li><a href="admin.php" class="active">Dashboard</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="Main_menu.php">User View</a></li>
    </ul>
</aside>

<main class="main-content">
    
    <section class="hero-card">
        <h1>Our Lost and Find System </h1>
        <p>Welcome, <strong>User</strong>. User mode active.</p>

        <div class="stat-grid">
            <div class="stat-card">
                <i class="fa fa-boxes-stacked"></i>
                <div class="stat-info">
                    <h3>152</h3>
                    <p>Total Items Listed</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa fa-clipboard-list"></i>
                <div class="stat-info">
                    <h3>12</h3>
                    <p>Reports Pending</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa fa-users"></i>
                <div class="stat-info">
                    <h3>250</h3>
                    <p>Active Users</p>
                </div>
            </div>
        </div>
    </section>


<section class="post-item-card">
    <div class="section-header">
        <h2><i class="fa fa-plus-circle"></i> List a New Item</h2>
    </div>

    <form action="" method="POST" class="post-form">
        <div class="form-grid">
            <div class="input-group">
                <label>Item Name</label>
                <input type="text" name="item_name" placeholder="e.g., Blue Wallet" required>
            </div>
            
            <div class="input-group">
                <label>Status Type</label>
                <select name="type" required>
                    <option value="Lost">Lost Item</option>
                    <option value="Found">Found Item</option>
                </select>
            </div>

            <div class="input-group">
                <label>Category</label>
                <input type="text" name="category_choice" placeholder="e.g., Electronics, Personal" required>
            </div>

            <div class="input-group">
                <label>Location</label>
                <input type="text" name="location" placeholder="e.g., Building B" required>
            </div>
        </div>

        <div class="input-group full-width">
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Describe unique marks..."></textarea>
        </div>

        <button type="submit" name="submit_listing" class="btn-submit">
            <i class="fa fa-paper-plane"></i> Post Listing
        </button>
    </form>
</section>


    <section class="listing-section">
        <h2>Recent Listings</h2>
        <div class="item-grid">
            <div class="admin-card">
                <span class="card-status status-lost">Lost</span>
                <h3>Blue Wallet</h3>
                <p>Posted by: Zinnatun (232014024)</p>
                <p>Location: Building B</p>
                <div class="admin-actions">
                    <button class="btn-edit"><i class="fa fa-edit"></i> Edit</button>
                    <button class="btn-delete"><i class="fa fa-trash"></i> Delete</button>
                </div>
            </div>
            <div class="admin-card">
                <span class="card-status status-found">Found</span>
                <h3>iPhone 13</h3>
                <p>Posted by: Lab Assistant</p>
                <p>Location: Cafeteria</p>
                <div class="admin-actions">
                    <button class="btn-edit"><i class="fa fa-edit"></i> Edit</button>
                    <button class="btn-delete"><i class="fa fa-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </section>
</main>

    <script>
    function confirmDelete(id) {
        if(confirm("Admin Action: Are you sure you want to PERMANENTLY delete this listing?")) {
            window.location.href = "delete_item.php?id=" + id;
        }
    }
    </script>

</body>
</html>