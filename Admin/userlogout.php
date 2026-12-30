<?php
session_start();
$_SESSION = array();
session_destroy();
echo'<script> alert("Logout Successfully...");
window.location.href="http://localhost/Clothes website project/userlog.php";</script>';
exit;
?>