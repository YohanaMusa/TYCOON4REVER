<?php
require_once __DIR__ . '/../includes/db.php'; // hakikisha db connection ipo

$name = "Super Admin";
$email = "admin@tycoon4ever.com";
$password_plain = "admin123"; // password unayotaka
$role = "admin";

$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

try {
    // Cheki kama admin tayari yupo
    $st = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $st->execute([$email]);
    $existing = $st->fetch();

    if ($existing) {
        echo "✅ Admin tayari yupo kwa email: " . htmlspecialchars($email);
    } else {
        $st = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $st->execute([$name, $email, $password_hashed, $role]);
        echo "🎉 Admin created successfully!\n";
        echo "👉 Email: $email\n";
        echo "👉 Password: $password_plain\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}

// ====== Self-delete script after execution ======
$myFile = __FILE__;
if (file_exists($myFile)) {
    unlink($myFile);
    echo "\n⚠️ Script imejifuta yenyewe kwa usalama.";
}
