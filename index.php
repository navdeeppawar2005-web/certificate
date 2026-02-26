<?php
$ip = $_SERVER['REMOTE_ADDR'];
$file = 'visited_ips.txt';

// If file doesn't exist, create it
if (!file_exists($file)) {
    fopen($file, "w");
}

$ips = file($file, FILE_IGNORE_NEW_LINES);

if (in_array($ip, $ips)) {
    // If IP already exists
    echo "<h2>Access Denied ❌</h2>";
    echo "<p>You have already visited this website.</p>";
    exit();
} else {
    // Save new IP
    file_put_contents($file, $ip . PHP_EOL, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>One Time Access Website</title>
</head>
<body>
    <h1>Welcome 🎉</h1>
    <p>This page can only be accessed once per IP address.</p>
</body>
</html>