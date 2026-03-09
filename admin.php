<?php
session_start();
require 'db.php';

// Simple authentication (hardcoded for this example as requested)
$admin_pass = "2026"; // In production, this should be handled more securely

if (isset($_POST['logout'])) {
    unset($_SESSION['logged_in']);
}

if (isset($_POST['password']) && $_POST['password'] === $admin_pass) {
    $_SESSION['logged_in'] = true;
}

if (!isset($_SESSION['logged_in'])) {
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 로그인</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    <div class="card" style="width: 100%; max-width: 400px; padding: 2rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 2rem;">관리도구 로그인</h1>
        <form method="POST">
            <div class="form-group" style="border:none; margin-bottom: 1.5rem; padding-bottom: 0;">
                <label class="question">비밀번호</label>
                <input type="password" name="password" class="text-input" placeholder="비밀번호를 입력하세요" required>
            </div>
            <button type="submit">로그인</button>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

// If logged in, fetch feedback
try {
    $stmt = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC");
    $feedbacks = $stmt->fetchAll();
} catch (\PDOException $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 대시보드 - 피드백</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        .logout-btn {
            background: none;
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }
        .logout-btn:hover {
            background: #ef4444;
            color: white;
        }
        .container {
            max-width: 1200px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-nav">
            <h1 style="margin:0; font-size: 1.5rem;">📊 설문조사 결과 관리</h1>
            <form method="POST">
                <input type="hidden" name="logout" value="1">
                <button type="submit" class="logout-btn">로그아웃</button>
            </form>
        </div>

        <?php if (isset($error)): ?>
            <div class="card" style="color: #ef4444;">
                <p>오류 발생: <?= htmlspecialchars($error) ?></p>
            </div>
        <?php else: ?>
            <div class="card" style="padding: 1rem;">
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 150px;">날짜</th>
                                <th style="width: 150px;">방문 경로</th>
                                <th style="width: 200px;">찾으려던 정보</th>
                                <th style="width: 150px;">첫인상</th>
                                <th style="width: 150px;">정보 찾기</th>
                                <th>유용했던 콘텐츠</th>
                                <th style="width: 80px;">추천</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($feedbacks as $fb): ?>
                            <tr>
                                <td style="font-size: 0.8rem; color: #64748b;"><?= date('Y-m-d H:i', strtotime($fb['created_at'])) ?></td>
                                <td>
                                    <?= htmlspecialchars($fb['visit_source']) ?>
                                    <?php if($fb['visit_source_other']): ?>
                                        <br><span style="font-size: 0.8rem; color: #64748b;">(<?= htmlspecialchars($fb['visit_source_other']) ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size: 0.85rem;"><?= htmlspecialchars($fb['seeking_info']) ?></td>
                                <td style="font-size: 0.9rem;"><?= htmlspecialchars($fb['impression']) ?></td>
                                <td style="font-size: 0.9rem;"><?= htmlspecialchars($fb['ease_of_finding']) ?></td>
                                <td style="font-size: 0.85rem;">
                                    <div style="max-height: 100px; overflow-y: auto;">
                                        <?= nl2br(htmlspecialchars($fb['useful_content'])) ?>
                                    </div>
                                </td>
                                <td><span class="badge"><?= $fb['recommendation_score'] ?>점</span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($feedbacks)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 4rem;">아직 수집된 피드백이 없습니다.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
