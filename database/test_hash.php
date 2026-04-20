<?php
// Test password verification
$hash = '$2y$10$qSH0eox.fveLQI8zShBiUOKzG1HcfFWX.qVFKQyZy7fzpYmOC6w3a';
$result = password_verify('password123', $hash);
echo $result ? "PASS - hash is valid for password123\n" : "FAIL - hash does NOT match password123\n";

// Also generate a fresh one if needed
echo "Fresh hash: " . password_hash('password123', PASSWORD_DEFAULT) . "\n";
