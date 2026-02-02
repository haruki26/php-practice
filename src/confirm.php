<?php
require_once 'con.php';

$pdo = connectDatabase();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	$errorMessage = '対象の記事が見つかりません。';
} else {
	$stmt = $pdo->prepare('SELECT id, url, genre, is_read, created_at FROM articles WHERE id = :id');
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
	<title>削除確認</title>
	<link rel="stylesheet" href="base-style.css">
	<style>
		.card {
			width: 100%;
			max-width: 700px;
			background: #fff;
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            gap: 12px;
		}
		.detail {
			display: grid;
			grid-template-columns: 120px 1fr;
			gap: 8px 12px;
			margin-top: 12px;
		}
		.label {
			color: #666;
		}
		a {
			text-decoration: none;
			color: #007BFF;
		}
		a:hover {
			text-decoration: underline;
		}
		.actions {
			display: flex;
			gap: 10px;
            width: 100%;
		}
        .actions form {
            display: flex;
            gap: 10px;
            width: 100%;
        }
		button {
			padding: 10px 16px;
			border: none;
			border-radius: 4px;
			cursor: pointer;
            width: 100%;
		}
		.btn-delete {
			background: #dc3545;
			color: #fff;
		}
		.btn-delete:hover {
			background: #b02a37;
		}
		.btn-back {
            width: 100%;
			padding: 10px 16px;
			border: none;
			border-radius: 4px;
			cursor: pointer;
			background: #e0e0e0;
			color: #333;
            text-align: center;
		}
		.btn-back:hover {
			background: #cfcfcf;
		}
	</style>
</head>
<body>
	<h1>削除確認</h1>

	<div class="card">
		<?php if (!empty($errorMessage)) : ?>
			<p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
			<p><a href="index.php">一覧に戻る</a></p>
		<?php else : ?>
			<p>以下の内容を削除します。よろしいですか？</p>
			<div class="detail">
				<div class="label">URL</div>
				<div>
					<a href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>
					</a>
				</div>
				<div class="label">ジャンル</div>
				<div><?php echo htmlspecialchars($article['genre'] ?? '—', ENT_QUOTES, 'UTF-8'); ?></div>
				<div class="label">既読</div>
				<div><?php echo $article['is_read'] ? '既読' : '未読'; ?></div>
				<div class="label">登録日</div>
				<div><?php echo htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8'); ?></div>
			</div>

			<div class="actions">
				<form action="delete.php" method="post">
					<input type="hidden" name="id" value="<?php echo htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8'); ?>">
					<button class="btn-delete" type="submit">削除</button>
                    <a class="btn-back" href="index.php">戻る</a>
				</form>
			</div>
		<?php endif; ?>
	</div>
</body>
</html>
