
<?php
require_once __DIR__ . '/config/database.php';

$users = [
    [
        'name' => 'zahraa',
        'password' => 'User@2500',
        'role' => 'user'
    ],
    [
        'name' => 'admin',
        'password' => 'Admin@2500',
        'role' => 'admin'
    ]
];

foreach ($users as $user) {
    $hash = password_hash($user['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role)
        VALUES (:name, :email, :password, :role)
        ON DUPLICATE KEY UPDATE
            password = VALUES(password),
            role = VALUES(role)
    ");

    $stmt->execute([
        'name' => $user['name'],
        'email' => $user['name'] . '@2500.local',
        'password' => $hash,
        'role' => $user['role']
    ]);
}

echo "Test users created successfully!";
