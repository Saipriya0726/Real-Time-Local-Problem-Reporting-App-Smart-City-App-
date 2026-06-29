<?php
session_start();
session_destroy();

// redirect to home page
header("Location: home.html");
exit();
?>