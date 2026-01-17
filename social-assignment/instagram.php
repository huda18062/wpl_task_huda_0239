<?php
$activePage = 'insta';
$pageTitle = 'My Profile';

ob_start(); 
?>

<div style="max-width: 900px; margin: 0 auto; background: white; padding: 40px;">
    <div class="insta-header">
        <div class="insta-avatar"></div>
        <div>
            <h1 style="font-weight: 300;">design_master_2024</h1>
            <br>
            <strong>150</strong> posts &nbsp;&nbsp; <strong>20k</strong> followers &nbsp;&nbsp; <strong>500</strong> following
            <br><br>
            <p>Creating digital experiences. <br> #php #css #design</p>
        </div>
    </div>

    <div class="gallery-grid">
        <div class="gallery-item" style="background:#ffadad"></div>
        <div class="gallery-item" style="background:#ffd6a5"></div>
        <div class="gallery-item" style="background:#fdffb6"></div>
        <div class="gallery-item" style="background:#caffbf"></div>
        <div class="gallery-item" style="background:#9bf6ff"></div>
        <div class="gallery-item" style="background:#a0c4ff"></div>
        <div class="gallery-item" style="background:#bdb2ff"></div>
        <div class="gallery-item" style="background:#ffc6ff"></div>
        <div class="gallery-item" style="background:#fffffc"></div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
include 'master.php'; 
?>