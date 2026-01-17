<?php
session_start();
require_once 'includes/helpers.php';
flash_set('msg', 'Settings module removed (not required).');
redirect('dashboard.php');
