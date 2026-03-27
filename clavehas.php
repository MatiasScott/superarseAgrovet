<?php
$password_clara = 'AgroVetAdmin2026!'; // $2y$10$Wv5vuJou0cvswjd7djdQJuvtWn1G.3pVKS46d2qz1O9eHQYEXuCI2
$password_hashed = password_hash($password_clara, PASSWORD_DEFAULT);

echo $password_hashed;
