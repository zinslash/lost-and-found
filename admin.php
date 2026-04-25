<?php
session_start();


$admin_name = isset($_SESSION['username']) ? $_SESSION['username'] : "Admin User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ULAB Lost & Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-page">

   <nav class="top-header">
    <div class="header-logo">
        <a href="admin.php">
            <img src="images.png" alt="ULAB Logo">
        </a>
    </div>

    <div class="header-links">
        <a href="Main_menu.php">home</a>
        <a href="#">work</a>
        <a href="#">support</a>
        <a href="login.php">logout</a>
    </div>
</nav>


<aside class="sidebar">
    <div class="profile-section">
        <div class="profile-img-container">
            <img src="profile.jpg" alt="Admin Profile">
        </div>
        <h3><?php echo $admin_name; ?></h3>
    </div>

    <ul class="side-menu">
        <li><a href="admin.php" class="active">Dashboard</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="Main_menu.php">User View</a></li>
        
    </ul>
</aside>


    <main class="main-content">
        
        <header class="admin-hero">
            <div class="hero-card">
                <h1>System Management</h1>
                <p>Welcome, <strong><?php echo $admin_name; ?></strong>. Administrative mode active.</p>
                
                <div class="stat-grid">
                    <div class="stat-card">
                        <i class="fa fa-list-ul"></i>
                        <div class="stat-info">
                            <h3>152</h3>
                            <p>Total Items</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <i class="fa fa-clock"></i>
                        <div class="stat-info">
                            <h3>12</h3>
                            <p>New Reports</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <i class="fa fa-users"></i>
                        <div class="stat-info">
                            <h3>250</h3>
                            <p>ULAB Users</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>



        <section class="container listing-section">
            <div class="section-header">
                <h2>Recent Listings</h2>
            </div>

            <div class="item-grid">
                <div class="card admin-card">
                    <div class="card-status status-lost">Lost</div>
                    <h3>Blue Wallet</h3>
                    <p><strong>Posted by:</strong> Zinnatun (232014024)</p>
                    <p><strong>Location:</strong> Building B</p>
                    <div class="admin-actions">
                        <a href="edit_item.php?id=1" class="btn-edit"><i class="fa fa-edit"></i> Edit</a>
                        <button onclick="confirmDelete(1)" class="btn-delete"><i class="fa fa-trash"></i> Delete</button>
                    </div>
                </div>

                <div class="card admin-card">
                    <div class="card-status status-found">Found</div>
                    <h3>iPhone 13</h3>
                    <p><strong>Posted by:</strong> Lab Assistant</p>
                    <p><strong>Location:</strong> Cafeteria</p>
                    <div class="admin-actions">
                        <a href="edit_item.php?id=2" class="btn-edit"><i class="fa fa-edit"></i> Edit</a>
                        <button onclick="confirmDelete(2)" class="btn-delete"><i class="fa fa-trash"></i> Delete</button>
                    </div>
                </div>
            </div>
        </section>

        <footer class="footer">
          
        </footer>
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