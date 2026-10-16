<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::logout();
header("Location: ../index.php");
exit;
