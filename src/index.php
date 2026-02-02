<?php
require_once 'con.php';

$pdo = connectDatabase();

$filter = trim($_GET['filter'] ?? '');
$sql = 'SELECT id, url, genre, is_read, created_at FROM articles';
$params = [];

if ($filter !== '') {
    $sql .= ' WHERE genre = :filter';
    $params[':filter'] = $filter;
}

$sql .= ' ORDER BY created_at DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$genreStmt = $pdo->prepare('SELECT DISTINCT genre FROM articles WHERE genre IS NOT NULL AND genre <> "" ORDER BY genre ASC');
$genreStmt->execute();
$genres = $genreStmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>この記事を読め</title>
    <link rel="stylesheet" href="base-style.css">
    <style>
        body {
            overflow-x: hidden;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 16px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f7f7f7;
            color: #333;
            font-weight: 600;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .muted {
            color: #666;
        }
        .infos {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .summary {
            font-weight: 600;
        }
        .list-view {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-width: 900px;
        }
        .add-link {
            font-size: 24px;
            font-weight: bold;
            align-self: flex-end;
            background: #007BFF;
            color: #fff;
            border-radius: 30%;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            padding: 0, 10px
        }
        .update-links {
            display: flex;
            gap: 20px;
        }
        .table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            max-width: 100%;
        }
        .table-scroll table {
            min-width: 720px;
        }
        .form-filter {
            width: 100%;
            max-width: 300px;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .accept-button {
            padding: 10px 16px;
            background: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>この記事を読め</h1>

    <?php if (empty($articles)) : ?>
        <p>何もありません</p>
        <a href="register.php">追加する</a>
    <?php else : ?>
        <div class="list-view">
            <form action="index.php" method="get">
                <select name="filter" class="form-filter">
                    <option value="">すべて</option>
                    <?php foreach ($genres as $genre) : ?>
                        <option value="<?php echo htmlspecialchars($genre, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $filter === $genre ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($genre, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="accept-button">適用</button>
            </form>
            <div class="infos">
                <label>合計: <?php echo count($articles); ?> 件</label>
                <a class="add-link" href="register.php">+</a>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>URL</th>
                            <th>ジャンル</th>
                            <th>既読</th>
                            <th>登録日</th>
                            <th>更新</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article) : ?>
                            <tr>
                                <td>
                                    <a href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </td>
                                <td class="muted">
                                    <?php echo !empty($article['genre']) ? htmlspecialchars($article['genre'], ENT_QUOTES, 'UTF-8') : '—'; ?>
                                </td>
                                <td><?php echo $article['is_read'] ? '✅️' : '❌️'; ?></td>
                                <td class="muted"><?php echo htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="update-links">
                                    <a href="edit.php?id=<?php echo $article['id']; ?>">🔄</a>
                                    <a href="confirm.php?id=<?php echo $article['id']; ?>">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</body>
