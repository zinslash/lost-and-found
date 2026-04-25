<?php

include 'db_connect.php'; 

$query = "SELECT * FROM items ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>";
        echo "<h3>" . $row['title'] . "</h3>";
        echo "<p class='tag'>" . $row['type'] . "</p>"; 
        echo "<p>Location: " . $row['location'] . "</p>";
        echo "<a href='details.php?id=" . $row['item_id'] . "' class='btn-view'>View Details</a>";
        echo "</div>";
    }
} else {
    echo "<p>No reports have been filed yet. Be the first!</p>";
}
?>