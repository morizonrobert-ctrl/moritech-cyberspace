<?php
// Moritech Cyberspace - Admin Logout
session_start();
session_destroy();
header('Location: /admin/');
exit;
?>