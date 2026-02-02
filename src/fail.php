<?php
$title = trim($_GET['title'] ?? '失敗');
$message = trim($_GET['message'] ?? '処理に失敗しました。');
$backUrl = trim($_GET['back'] ?? 'index.php');
$status = (int)($_GET['status'] ?? 400);

if ($status >= 400 && $status <= 599) {
	http_response_code($status);
}

$safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
$safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
$safeBackUrl = htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $safeTitle; ?></title>
	<link rel="stylesheet" href="base-style.css">
	<style>
		.card {
			width: 100%;
			max-width: 520px;
			background: #fff;
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 2px 6px rgba(0,0,0,0.1);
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
	<div class="card">
		<h1><?php echo $safeTitle; ?></h1>
		<p><?php echo $safeMessage; ?></p>
		<p><a href="<?php echo $safeBackUrl; ?>">一覧に戻る</a></p>
	</div>
</body>
</html>
