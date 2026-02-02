<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>新規登録</title>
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
		input[type="url"] {
			width: 100%;
			padding: 10px;
			border: 1px solid #ccc;
			border-radius: 4px;
			box-sizing: border-box;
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
		.hint {
			color: #666;
			font-size: 12px;
		}
	</style>
</head>
<body>
	<h1>新規登録</h1>
	<form action="add.php" method="post">
		<label for="url">URL</label>
		<input type="url" id="url" name="url" placeholder="https://example.com" required>
		<div class="hint">必須</div>

		<label for="genre">ジャンル</label>
		<input type="text" id="genre" name="genre" placeholder="技術 / 生活 / 趣味 など">

		<label>
			<input type="checkbox" name="is_read" value="1">
			既読にする
		</label>

		<div class="actions">
			<button type="submit">登録</button>
		</div>
	</form>
</body>
</html>
