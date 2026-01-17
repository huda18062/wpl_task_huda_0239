<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Social Media Assignment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="sidebar">
        <div class="brand">SocialApp</div>
        <a href="index.php" class="menu-item <?php echo ($activePage == 'fb') ? 'active' : ''; ?>">Facebook</a>
        <a href="instagram.php" class="menu-item <?php echo ($activePage == 'insta') ? 'active' : ''; ?>">Instagram</a>
        <a href="discord.php" class="menu-item <?php echo ($activePage == 'discord') ? 'active' : ''; ?>">Discord</a>
    </nav>

    <div class="main-area">
        
        <header class="top-header">
            <h3><?php echo $pageTitle; ?></h3>
            <div class="user-profile">Student Name</div>
        </header>

        <main class="content-wrapper">
            <?php echo $content; ?>
        </main>

        <footer class="footer">
            Assignment Design &copy; 2024
        </footer>
    </div>

</body>
</html>