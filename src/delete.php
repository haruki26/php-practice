<?php
require_once 'con.php';

$pdo = connectDatabase();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST') {
	$query = http_build_query([
		'title' => '削除失敗',
		'message' => 'Method Not Allowed',
		'back' => 'index.php',
		'status' => 405,
	]);
	header('Location: fail.php?' . $query);
	exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
	$query = http_build_query([
		'title' => '削除失敗',
		'message' => '削除に失敗しました。',
		'back' => 'index.php',
		'status' => 400,
	]);
	header('Location: fail.php?' . $query);
	exit();
}

try {
	$stmt = $pdo->prepare('DELETE FROM articles WHERE id = :id');
	$stmt->bindValue(':id', $id, PDO::PARAM_INT);
	$stmt->execute();

	header('Location: index.php');
	exit();
} catch (PDOException $e) {
	$query = http_build_query([
		'title' => '削除失敗',
		'message' => '削除に失敗しました。',
		'back' => 'index.php',
		'status' => 500,
	]);
	header('Location: fail.php?' . $query);
	exit();
}
