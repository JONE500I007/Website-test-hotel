<?php
session_start();
$current = $_SESSION['lang'] ?? 'th';

$_SESSION['lang'] = ($current === 'th') ? 'en' : 'th';

header("Location: index.php");
exit();
?>
