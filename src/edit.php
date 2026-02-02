<?php
require_once 'con.php';

$pdo = connectDatabase();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	$errorMessage = '対象の記事が見つかりません。';
} else {
	$stmt = $pdo->prepare('SELECT id, url, genre, is_read FROM articles WHERE id = :id');
	$stmt->bindValue(':id', $id, PDO::PARAM_INT);
	$stmt->execute();
	$article = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$article) {
		$errorMessage = '対象の記事が見つかりません。';
	}
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>更新</title>
	<link rel="stylesheet" href="base-style.css">
	<style>
		form {
			width: 100%;
			max-width: 520px;
			background: #fff;
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 2px 6px rgba(0,0,0,0.1);
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		label {
			display: block;
			margin: 12px 0 6px;
			font-weight: 600;
		}
		input[type="text"],
		input[type="url"],
		select {
			width: 100%;
			padding: 10px;
			border: 1px solid #ccc;
			border-radius: 4px;
			box-sizing: border-box;
		}
		input[disabled] {
			background: #f3f3f3;
			color: #666;
		}
		.actions {
			margin-top: 16px;
			display: flex;
			gap: 10px;
		}
		button {
			width: 100%;
			padding: 10px 16px;
			background: #007BFF;
			color: #fff;
			border: none;
			border-radius: 4px;
			cursor: pointer;
		}
		button:hover {
			background: #0056b3;
		}
		a {
			text-decoration: none;
			color: #007BFF;
		}
		a:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>
	<h1>更新</h1>

	<?php if (!empty($errorMessage)) : ?>
		<p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
		<p><a href="index.php">一覧に戻る</a></p>
	<?php else : ?>
		<form action="update.php" method="post">
			<input type="hidden" name="id" value="<?php echo htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8'); ?>">

			<label for="url">URL</label>
			<input type="url" id="url" value="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>" disabled>

			<label for="genre">ジャンル</label>
			<input type="text" id="genre" name="genre" value="<?php echo htmlspecialchars($article['genre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

			<label for="is_read">既読</label>
			<select id="is_read" name="is_read">
				<option value="0" <?php echo ((int)$article['is_read'] === 0) ? 'selected' : ''; ?>>未読</option>
				<option value="1" <?php echo ((int)$article['is_read'] === 1) ? 'selected' : ''; ?>>既読</option>
			</select>

			<div class="actions">
				<button type="submit">更新</button>
			</div>
		</form>
	<?php endif; ?>
</body>
</html>
