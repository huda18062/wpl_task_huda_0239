<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Template</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="wrapper">
        <header class="header">
            <div class="toggle-btn" onclick="toggleSidebar()">&#9776; Menu</div>
            <div class="header-menu">
                <span>Welcome, User</span> | <a href="#">Logout</a>
            </div>
        </header>
        
        <main class="content"></main>