<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visit_source = $_POST['visit_source'] ?? '';
    $visit_source_other = $_POST['visit_source_other'] ?? '';
    
    $seeking_info = isset($_POST['seeking_info']) ? implode(', ', $_POST['seeking_info']) : '';
    
    $impression = $_POST['impression'] ?? '';
    $ease_of_finding = $_POST['ease_of_finding'] ?? '';
    $useful_content = $_POST['useful_content'] ?? '';
    
    $desired_features = isset($_POST['desired_features']) ? implode(', ', $_POST['desired_features']) : '';
    $desired_features_other = $_POST['desired_features_other'] ?? '';
    
    $recommendation_score = $_POST['recommendation_score'] ?? null;

    try {
        $sql = "INSERT INTO feedback (visit_source, visit_source_other, seeking_info, impression, ease_of_finding, useful_content, desired_features, desired_features_other, recommendation_score) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $visit_source, 
            $visit_source_other, 
            $seeking_info, 
            $impression, 
            $ease_of_finding, 
            $useful_content, 
            $desired_features, 
            $desired_features_other, 
            $recommendation_score
        ]);
        
        $success = true;
    } catch (\PDOException $e) {
        $success = false;
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료 - 피드백 설문조사</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card success-card">
            <?php if (isset($success) && $success): ?>
                <div class="success-icon">✓</div>
                <h1>감사합니다!</h1>
                <p class="description">소중한 피드백이 성공적으로 제출되었습니다.<br>보내주신 의견은 사이트 개선에 큰 도움이 됩니다.</p>
                <div style="margin-top: 2rem;">
                    <a href="index.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">홈으로 돌아가기</a>
                </div>
            <?php else: ?>
                <div class="success-icon" style="color: #ef4444;">✕</div>
                <h1>오류가 발생했습니다</h1>
                <p class="description">데이터 저장 중 문제가 발생했습니다: <?= htmlspecialchars($error ?? '알 수 없는 오류') ?></p>
                <div style="margin-top: 2rem;">
                    <a href="index.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">다시 시도하기</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
