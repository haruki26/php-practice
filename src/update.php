<?php
require_once 'con.php';

$pdo = connectDatabase();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST') {
	$query = http_build_query([
		'title' => '更新失敗',
		'message' => 'Method Not Allowed',
		'back' => 'index.php',
		'status' => 405,
	]);
	header('Location: fail.php?' . $query);
	exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$genre = trim($_POST['genre'] ?? '');
$isRead = isset($_POST['is_read']) ? (int)$_POST['is_read'] : 0;

if ($id <= 0) {
	$query = http_build_query([
		'title' => '更新失敗',
		'message' => '更新に失敗しました。',
		'back' => 'index.php',
		'status' => 400,
	]);
	header('Location: fail.php?' . $query);
	exit();
} else {
	try {
		$stmt = $pdo->prepare('UPDATE articles SET genre = :genre, is_read = :is_read WHERE id = :id');
		$stmt->bindValue(':id', $id, PDO::PARAM_INT);
		$stmt->bindValue(':genre', $genre !== '' ? $genre : null, PDO::PARAM_STR);
		$stmt->bindValue(':is_read', $isRead ? 1 : 0, PDO::PARAM_INT);
		$stmt->execute();

		header('Location: index.php');
		exit();
	} catch (PDOException $e) {
		$query = http_build_query([
			'title' => '更新失敗',
			'message' => '更新に失敗しました。',
			'back' => 'index.php',
			'status' => 500,
		]);
		header('Location: fail.php?' . $query);
		exit();
	}
}
