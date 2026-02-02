<?php
require_once 'con.php';

$pdo = connectDatabase();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST') {
	$query = http_build_query([
		'title' => '登録失敗',
		'message' => 'Method Not Allowed',
		'back' => 'index.php',
		'status' => 405,
	]);
	header('Location: fail.php?' . $query);
	exit();
}

$url = trim($_POST['url'] ?? '');
$genre = trim($_POST['genre'] ?? '');
$isRead = isset($_POST['is_read']) ? 1 : 0;

if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
	$query = http_build_query([
		'title' => '登録失敗',
		'message' => 'URLが正しくありません。',
		'back' => 'index.php',
		'status' => 400,
	]);
	header('Location: fail.php?' . $query);
	exit();
} else {
	try {
		$stmt = $pdo->prepare('INSERT INTO articles (url, genre, is_read) VALUES (:url, :genre, :is_read)');
		$stmt->bindValue(':url', $url, PDO::PARAM_STR);
		$stmt->bindValue(':genre', $genre !== '' ? $genre : null, PDO::PARAM_STR);
		$stmt->bindValue(':is_read', $isRead, PDO::PARAM_INT);
		$stmt->execute();

		header('Location: index.php');
		exit();
	} catch (PDOException $e) {
		$query = http_build_query([
			'title' => '登録失敗',
			'message' => '登録に失敗しました。',
			'back' => 'index.php',
			'status' => 500,
		]);
		header('Location: fail.php?' . $query);
		exit();
	}
}

