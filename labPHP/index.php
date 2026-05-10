<?php
session_start();

if (isset($_SESSION['username']) && isset($_SESSION['theme'])) {
    header('Location: dashboard.php');
} else {
    header('Location: preferences.php');
}
exit;