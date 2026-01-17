<?php
$activePage = 'fb';
$pageTitle = 'News Feed';

// Start storing HTML in a variable
ob_start(); 
?>

<div class="fb-container">
    <div class="fb-card">
        <div class="fb-top">
            <div class="circle-img" style="background:#1877F2"></div>
            <input type="text" placeholder="What's on your mind?" style="border:none; outline:none; width:100%; font-size:16px;">
        </div>
    </div>

    <div class="fb-card">
        <div class="fb-top">
            <div class="circle-img"></div>
            <div><strong>Web Designer</strong><br><small>2 hours ago</small></div>
        </div>
        <p>This layout is built using a PHP Master Template. The sidebar stays the same, but this content changes!</p>
        <div class="fb-actions">
            <span>Like</span><span>Comment</span><span>Share</span>
        </div>
    </div>

     <div class="fb-card">
        <div class="fb-top">
            <div class="circle-img" style="background:purple"></div>
            <div><strong>PHP Student</strong><br><small>Just now</small></div>
        </div>
        <p>I successfully linked three different pages to one stylesheet.</p>
        <div class="fb-actions">
            <span>Like</span><span>Comment</span><span>Share</span>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); // Save the HTML into $content
include 'master.php';      // Load the template
?>