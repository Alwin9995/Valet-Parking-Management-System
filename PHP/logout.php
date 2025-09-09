<?php
session_start();
session_unset();    // Optional but clears session variables
session_destroy();  // Destroys the session

header("Location: login.php");  // 👈 Change this to your actual public home page file
exit();
