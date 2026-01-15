<?php
session_start();
session_destroy();

// balik ke halaman regis + login
header("Location: index.php");
exit;
