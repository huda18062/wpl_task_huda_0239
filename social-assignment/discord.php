<?php
$activePage = 'discord';
$pageTitle = 'Server Chat';

ob_start(); 
?>

<div class="discord-mode" style="margin: -30px; border-radius: 0;">
    
    <div class="discord-list">
        <h4 style="color:white; margin-bottom:15px;">PHP Class Server</h4>
        <div class="channel"># general</div>
        <div class="channel"># homework-help</div>
        <div class="channel" style="color: white; background: #34373c; padding-left:5px; border-radius:4px;"># design-tips</div>
        <div class="channel"># music</div>
    </div>

    <div class="discord-chat">
        <div class="chat-bubble">
            <div class="circle-img" style="background:#7289da"></div>
            <div>
                <strong style="color:white">System Bot</strong> <span style="font-size:12px; color:#72767d">Today at 8:00 AM</span>
                <div style="color:#dcddde">Welcome to the server! Please check the pinned messages.</div>
            </div>
        </div>

        <div class="chat-bubble">
            <div class="circle-img" style="background:#43b581"></div>
            <div>
                <strong style="color:white">Student_01</strong> <span style="font-size:12px; color:#72767d">Today at 8:05 AM</span>
                <div style="color:#dcddde">Has anyone finished the CSS Grid assignment yet?</div>
            </div>
        </div>

        <input type="text" class="chat-input" placeholder="Message #design-tips">
    </div>

</div>

<?php 
$content = ob_get_clean(); 
include 'master.php'; 
?>