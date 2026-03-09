<?php
session_start();
require 'db.php';

// Simple authentication (variable imported from db.php)
if (!isset($admin_pass)) {
     die("Error: Admin password not configured in db.php");
}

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

// Data aggregation for statistics
try {
    // 1. All feedbacks
    $stmt = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC");
    $feedbacks = $stmt->fetchAll();

    // 2. Visit Source Counts
    $source_stmt = $pdo->query("SELECT visit_source, COUNT(*) as count FROM feedback GROUP BY visit_source");
    $source_data = $source_stmt->fetchAll();

    // 3. Impression Counts
    $impression_stmt = $pdo->query("SELECT impression, COUNT(*) as count FROM feedback GROUP BY impression");
    $impression_data = $impression_stmt->fetchAll();

    // 4. Multi-choice analysis (Seeking Info & Desired Features)
    function analyzeTags($data, $column) {
        $tags = [];
        foreach ($data as $row) {
            $items = explode(', ', $row[$column]);
            foreach ($items as $item) {
                if ($item) {
                    $tags[$item] = ($tags[$item] ?? 0) + 1;
                }
            }
        }
        arsort($tags);
        return $tags;
    }

    $seeking_info_stats = analyzeTags($feedbacks, 'seeking_info');
    $desired_features_stats = analyzeTags($feedbacks, 'desired_features');

    // 5. Avg Score
    $avg_score = count($feedbacks) > 0 ? array_sum(array_column($feedbacks, 'recommendation_score')) / count($feedbacks) : 0;

} catch (\PDOException $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 대시보드 - 설문조사 통계</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container { max-width: 1400px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-nav">
            <h1 style="margin:0; font-size: 1.8rem;">📊 설문조사 분석 대시보드</h1>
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
            
            <!-- Summary Metric Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?= count($feedbacks) ?></div>
                    <div class="stat-label">총 응답 수</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= number_format($avg_score, 1) ?> / 10</div>
                    <div class="stat-label">평균 추천 지수 (NPS)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= date('Y-m-d', strtotime($feedbacks[count($feedbacks)-1]['created_at'])) ?></div>
                    <div class="stat-label">조사 시작일</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= date('Y-m-d') ?></div>
                    <div class="stat-label">리포트 생성일</div>
                </div>
            </div>

            <!-- Dynamic Charts -->
            <div class="charts-container">
                <div class="chart-card">
                    <h3 class="chart-title">방문 경로 분포</h3>
                    <canvas id="sourceChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 class="chart-title">사이트 첫인상 평가</h3>
                    <canvas id="impressionChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 class="chart-title">찾으시는 정보 Top 5</h3>
                    <canvas id="seekingChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 class="chart-title">추가 희망 기능 Top 5</h3>
                    <canvas id="featuresChart"></canvas>
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="card" style="padding: 1.5rem;">
                <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit', sans-serif;">📜 모든 피드백 상세 내역</h3>
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 140px;">날짜</th>
                                <th style="width: 160px;">방문 경로</th>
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
                                <td style="font-size: 0.8rem; color: #64748b;"><?= date('m-d H:i', strtotime($fb['created_at'])) ?></td>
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
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Chart.js data preparation
        const colorPalette = ['#6366f1', '#a855f7', '#f43f5e', '#fbbf24', '#10b981', '#3b82f6'];

        // Source Chart
        new Chart(document.getElementById('sourceChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($source_data, 'visit_source')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($source_data, 'count')) ?>,
                    backgroundColor: colorPalette
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });

        // Impression Chart
        new Chart(document.getElementById('impressionChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($impression_data, 'impression')) ?>,
                datasets: [{
                    label: '응답 수',
                    data: <?= json_encode(array_column($impression_data, 'count')) ?>,
                    backgroundColor: '#6366f1'
                }]
            },
            options: {
                indexAxis: 'y',
                scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } },
                plugins: { legend: { display: false } }
            }
        });

        // Seeking Info Chart
        new Chart(document.getElementById('seekingChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys(array_slice($seeking_info_stats, 0, 5))) ?>,
                datasets: [{
                    label: '선택 횟수',
                    data: <?= json_encode(array_values(array_slice($seeking_info_stats, 0, 5))) ?>,
                    backgroundColor: '#a855f7'
                }]
            },
            options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
        });

        // Features Chart
        new Chart(document.getElementById('featuresChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys(array_slice($desired_features_stats, 0, 5))) ?>,
                datasets: [{
                    label: '요청 횟수',
                    data: <?= json_encode(array_values(array_slice($desired_features_stats, 0, 5))) ?>,
                    backgroundColor: '#10b981'
                }]
            },
            options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
        });
    </script>
</body>
</html>
