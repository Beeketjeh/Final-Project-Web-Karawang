<?php

require_once __DIR__ . '/../classes/Database.php';

// PBO - Object: membuat instance class.
$db = new Database();
$conn = $db->getConnection();