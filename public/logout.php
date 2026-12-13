<?php

require_once __DIR__ . '/session.php';
requirePostToken();

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;