<?php
require_once 'includes/functions.php';
$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) {
    header('Content-Type: application/json');
    echo json_encode([]);
    exit;
}

$province = $_GET['province'] ?? '';
$city = $_GET['city'] ?? '';
$locationSql = '';
$locationParams = [];
if ($province !== '') {
    $locationSql .= " AND r.province = :province";
    $locationParams[':province'] = $province;
}
if ($city !== '') {
    $locationSql .= " AND r.city = :city";
    $locationParams[':city'] = $city;
}

$searchTerm = "%$q%";
$stmt = $pdo->prepare("
    SELECT r.name, c.name AS category_name, NULL AS category_id, 'place' AS suggestion_type
    FROM restaurants r
    LEFT JOIN categories c ON r.category_id = c.id
     WHERE (r.name LIKE :name_q OR r.description LIKE :description_q OR r.address LIKE :address_q OR c.name LIKE :category_q)
     $locationSql
    ORDER BY r.name
    LIMIT 5
");
$stmt->execute(array_merge([
    ':name_q' => $searchTerm,
    ':description_q' => $searchTerm,
    ':address_q' => $searchTerm,
    ':category_q' => $searchTerm,
], $locationParams));
$suggestions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categoryStmt = $pdo->prepare("SELECT DISTINCT c.id AS category_id, c.name, 'Food category' AS category_name, 'category' AS suggestion_type FROM categories c INNER JOIN restaurants r ON r.category_id = c.id WHERE c.name LIKE :category_q $locationSql ORDER BY c.name LIMIT 3");
$categoryStmt->execute(array_merge([':category_q' => $searchTerm], $locationParams));
$suggestions = array_merge($suggestions, $categoryStmt->fetchAll(PDO::FETCH_ASSOC));

header('Content-Type: application/json; charset=utf-8');
echo json_encode($suggestions, JSON_UNESCAPED_UNICODE);
