<?php
// logout.php

// Make sure session is started (include config does this)
include 'config.php';

// Destroy everything related to the session
session_unset();     // removes all session variables
session_destroy();   // ends the session

// Optional: clear any remember-me cookies if you add them later
// setcookie('remember_token', '', time()-3600, '/');

// Redirect to home / login page
header("Location: index.php");   // or "login.php" if you prefer
exit();                          // important - stop script here
?>