<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=membership-management', 'root', '');
$stmt = $pdo->query('SELECT u.id, u.organization_id, u.tenant_id, u.username, u.email, u.role, u.status, o.organization_name, o.organization_code FROM rbac_users u LEFT JOIN org_organizations o ON o.id = u.organization_id ORDER BY u.id ASC');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);

