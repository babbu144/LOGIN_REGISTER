<?php
session_start();      // Start the session

// Destroy all session data
session_unset();
session_destroy();

// Redirect to home page (index.php)
header("Location: index.php");
exit();
?>