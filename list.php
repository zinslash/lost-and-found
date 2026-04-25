<?php
session_start();
include('config.php'); 

// 🔥 FIXED SEARCH - SINGLE LOGIC
$where_clause = "";
if (isset($_GET['query']) && !empty($_GET['query'])) {
    $search = mysqli_real_escape_string($conn, $_GET['query']);
    $where_clause = " WHERE title LIKE '%$search%' 
                     OR category LIKE '%$search%' 
                     OR location LIKE '%$search%' 
                     OR type LIKE '%$search%'";
}

$sql_fetch = "SELECT * FROM items" . $where_clause . " ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql_fetch) or die("Query error: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Listings | ULAB Lost & Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="list.css"> 
</head>
<body class="admin-page">

    <nav class="top-header">
        <div class="header-logo">
            <img src="images/ulab_logo.png" alt="ULAB Logo">
        </div>
        <div class="header-links">
            <a href="admin.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; padding: 0 40px;">
        
        <div class="page-header">
            <div class="title-section">
                <h1>List of Items</h1>
                <p>Browse all items reported in the ULAB Lost & Found system.</p>
            </div>

            <form action="list.php" method="GET" class="search-container">
                <div class="search-input-wrapper">
                    <i class="fa fa-search"></i>
                    <input type="text" name="query" value="<?php echo isset($_GET['query']) ? htmlspecialchars($_GET['query']) : ''; ?>" placeholder="Search by item name or location...">
                    <button type="submit">Search</button>
                </div>
            </form>
        </div>

        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) { 
        ?>
            <div class="product-item">
                <div class="product-img">
                    <i class="fa <?php echo ($row['type'] == 'Found') ? 'fa-box-open' : 'fa-search'; ?>" style="font-size: 60px; color: #ddd;"></i>
                </div>

                <div class="product-details">
                    <h3 class="product-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p class="product-category">
                        Category: <span><?php echo htmlspecialchars($row['category']); ?></span> | 
                        Type: <strong><?php echo htmlspecialchars($row['type']); ?></strong>
                    </p>
                    <ul class="product-specs">
                        <li><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></li>
                        <li><strong>Description:</strong> <?php echo htmlspecialchars($row['description']); ?></li>
                        <li><strong>Posted by:</strong> <?php echo htmlspecialchars($row['user_id']); ?></li>
                    </ul>
                    <div class="product-links">
                        <small>Posted on: <?php echo date('M d, Y', strtotime($row['created_at'])); ?></small>
                    </div>
                </div>

                <div class="product-action">
                    <div class="status-box">
                        <span class="status-label">Status:</span>
                        <span class="status-value" style="color: green; font-weight: bold;">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </div>
                    <button class="add-to-cart">Contact Finder</button>
                    
                    <!-- 🔥 DELETE BUTTON ADDED HERE -->
                    <a href="delete.php?id=<?php echo $row['item_id']; ?>" 
                       onclick="return confirm('Delete <?php echo htmlspecialchars($row['title']); ?>?')" 
                       class="btn-delete" style="background: #dc3545; color: white; padding: 10px; margin-top: 10px; display: inline-block; text-decoration: none; border-radius: 4px;">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </div>
            </div>
        <?php 
            } 
        } else {
            echo "<div class='hero-card' style='text-align:center;'><p>No items found matching your search.</p></div>";
        }
        ?>
    </div> 
</body>
</html>