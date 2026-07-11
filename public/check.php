<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=spk_rotasi', 'root', '');
$stmt = $pdo->query('SELECT * FROM tb_users');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($users);
