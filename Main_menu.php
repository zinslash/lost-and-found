<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found - Main Menu (Static)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">ULAB Lost & Found</div>
    <ul class="nav-links">
        <li><a href="Main_menu.html">Home</a></li>
        <li><a href="search.html">Search Items</a></li>
        <li><a href="login.html">Login</a></li>
        <li><a href="register.html">Register</a></li>
    </ul>
</nav>

<header class="hero">
    <h1>Find Your Belongings</h1>
    <p>A simple way to report lost items or return found property.</p>

    <div class="main-actions">
        <a href="post_item.html" class="btn btn-lost">I Lost Something</a>
        <a href="post_item.html" class="btn btn-found">I Found Something</a>
    </div>
</header>

<section class="search-bar">
    <form action="search.html" method="GET">
        <input type="text" name="q" placeholder="Search (e.g., Wallet, Keys)...">
        <button type="submit">Filter Results</button>
    </form>
</section>

<main class="container">
    <h2>Recent Listings</h2>
    <div class="item-grid">

        <div class="card">
            <h3>Blue Wallet</h3>
            <p class="tag">Lost</p>
            <p>Location: ULAB Building B</p>
            <a href="details.html" class="btn-view">View Details</a>
        </div>

        <div class="card">
            <h3>iPhone 13</h3>
            <p class="tag">Found</p>
            <p>Location: Cafeteria</p>
            <a href="details.html" class="btn-view">View Details</a>
        </div>

        <div class="card">
            <h3>Scientific Calculator</h3>
            <p class="tag">Lost</p>
            <p>Location: Room 402</p>
            <a href="details.html" class="btn-view">View Details</a>
        </div>

    </div>
</main>

<footer class="footer">
    <p>&copy; 2026 ULAB CSE 3120 Project - Open Ended Lab</p>
</footer>


</body>
</html>


