<?php
require_once __DIR__ . '/../app/Core/Auth.php';
logout();
header("Location: login.php");
