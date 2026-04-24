<?php
require_once 'config/db.php';

$pdo->query("DELETE FROM chat_history");

header("Location: history.php");
exit();