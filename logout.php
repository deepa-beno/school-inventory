<?php
session_start();
session_destroy(); // End the session
header("Location: login.php?logout=success");
exit();
?>
