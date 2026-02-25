<?php

$usersPath = __DIR__ . '/users.json';
if (!is_readable($usersPath)) {
    die("users.json not found or not readable.\n");
}

$users = json_decode(file_get_contents($usersPath), true);
if (!is_array($users)) {
    die("Invalid users.json.\n");
}

if ($argc >= 2) {
    $username = trim($argv[1]);
} else {
    echo "Username: ";
    $username = trim(fgets(STDIN));
}

if ($username === '') {
    die("Username cannot be empty.\n");
}

foreach ($users as $user) {
    if (strcasecmp($user['username'], $username) === 0) {
        echo $user['userId'] . "\n";
        exit(0);
    }
}

echo "User not found.\n";
exit(1);
