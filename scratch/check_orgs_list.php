<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=membership-management', 'root', '');
$stmt = $pdo->query('SELECT id, organization_code, organization_name, email FROM org_organizations ORDER BY id ASC');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);

