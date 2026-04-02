<?php
// フォームから送信された値を取得
$username = $_POST['username'] ?? '';
$userAnswer = $_POST['answer'] ?? '';

// 正解
$correctAnswer = 'apple';

// 判定（大文字小文字無視）
if (strtolower($userAnswer) === $correctAnswer) {
    $result = "正解！🎉";
    $isCorrect = 1;
} else {
    $result = "不正解… 正解は apple です";
    $isCorrect = 0;
}

$pdo = new PDO(
    'pgsql:host=db;port=5432;dbname=quizdb',
    'quizuser',
    'quizpass'
);

$stmt = $pdo->prepare("
    INSERT INTO quiz_results (username, answer, is_correct)
    VALUES (:username, :answer, :is_correct)
");

$stmt->execute([
    ':username' => $username,
    ':answer' => $userAnswer,
    ':is_correct' => $isCorrect,
]);
?>

<meta charset="UTF-8">
<h1>結果</h1>
<p>あなたの回答: <?= htmlspecialchars($userAnswer, ENT_QUOTES, 'UTF-8') ?></p>
<p><?= $result ?></p>

<a href="index.html">戻る</a>
