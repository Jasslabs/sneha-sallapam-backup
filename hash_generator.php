<?php
$password = 'password123'; // The password you want to use
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password: " . $password . "<br>";
echo "Generated Hash: <strong>" . $hash . "</strong>";
?>