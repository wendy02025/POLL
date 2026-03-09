<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홈페이지 방문 피드백 설문조사</title>
    <link rel="stylesheet" href="style.css">
    <meta name="description" content="여러분의 소중한 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다. 설문조사에 참여해 주세요.">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>홈페이지 방문 피드백</h1>
            <p class="description">소중한 시간 내어 피드백 주셔서 감사합니다. 여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>

            <form action="submit.php" method="POST" id="surveyForm">
                <!-- 1. 어떤 경로로 이 사이트를 방문하셨나요? -->
                <div class="form-group">
                    <label class="question">1. 어떤 경로로 이 사이트를 방문하셨나요?</label>
                    <div class="options-grid">
                        <label class="option-item"><input type="radio" name="visit_source" value="검색 엔진 (Google, Naver 등)" required> 검색 엔진 (Google, Naver 등)</label>
                        <label class="option-item"><input type="radio" name="visit_source" value="SNS (Instagram, Facebook, Threads 등)"> SNS (Instagram, Facebook, Threads 등)</label>
                        <label class="option-item"><input type="radio" name="visit_source" value="지인 추천"> 지인 추천</label>
                        <label class="option-item"><input type="radio" name="visit_source" value="포트폴리오/작품 링크"> 포트폴리오/작품 링크</label>
                        <label class="option-item"><input type="radio" name="visit_source" value="우연히 발견"> 우연히 발견</label>
                        <label class="option-item"><input type="radio" name="visit_source" value="기타" id="visit_source_other_radio"> 기타: 
                            <input type="text" name="visit_source_other" class="text-input" placeholder="기타 내용을 입력하세요" style="display:inline-block; width: auto; margin-left: 0.5rem; padding: 0.25rem 0.5rem; margin-top: 0;">
                        </label>
                    </div>
                </div>

                <!-- 2. 어떤 정보를 찾으러 오셨나요? (중복 선택 가능) -->
                <div class="form-group">
                    <label class="question">2. 어떤 정보를 찾으러 오셨나요? (중복 선택 가능)</label>
                    <div class="options-grid">
                        <label class="option-item"><input type="checkbox" name="seeking_info[]" value="바이브 코딩 학습 자료"> 바이브 코딩 학습 자료</label>
                        <label class="option-item"><input type="checkbox" name="seeking_info[]" value="디자인/일러스트 작품"> 디자인/일러스트 작품</label>
                        <label class="option-item"><input type="checkbox" name="seeking_info[]" value="강의/워크샵 정보"> 강의/워크샵 정보</label>
                        <label class="option-item"><input type="checkbox" name="seeking_info[]" value="교수/전문가 프로필"> 교수/전문가 프로필</label>
                        <label class="option-item"><input type="checkbox" name="seeking_info[]" value="프로젝트 협업 문의"> 프로젝트 협업 문의</label>
                        <label class="option-item"><input type="checkbox" name="seeking_info[]" value="그냥 둘러보기"> 그냥 둘러보기</label>
                    </div>
                </div>

                <!-- 3. 사이트의 첫인상은 어떠셨나요? -->
                <div class="form-group">
                    <label class="question">3. 사이트의 첫인상은 어떠셨나요?</label>
                    <div class="options-grid">
                        <label class="option-item"><input type="radio" name="impression" value="😍 매우 인상적이고 독창적" required> 😍 매우 인상적이고 독창적</label>
                        <label class="option-item"><input type="radio" name="impression" value="😊 깔끔하고 전문적"> 😊 깔끔하고 전문적</label>
                        <label class="option-item"><input type="radio" name="impression" value="😐 평범하지만 무난함"> 😐 평범하지만 무난함</label>
                        <label class="option-item"><input type="radio" name="impression" value="😕 약간 혼란스러움"> 😕 약간 혼란스러움</label>
                        <label class="option-item"><input type="radio" name="impression" value="😞 개선이 많이 필요함"> 😞 개선이 많이 필요함</label>
                    </div>
                </div>

                <!-- 4. 원하는 정보를 찾기 쉬웠나요? -->
                <div class="form-group">
                    <label class="question">4. 원하는 정보를 찾기 쉬웠나요?</label>
                    <div class="options-grid">
                        <label class="option-item"><input type="radio" name="ease_of_finding" value="매우 쉬웠다 (직관적)" required> 매우 쉬웠다 (직관적)</label>
                        <label class="option-item"><input type="radio" name="ease_of_finding" value="쉬웠다 (조금 탐색 필요)"> 쉬웠다 (조금 탐색 필요)</label>
                        <label class="option-item"><input type="radio" name="ease_of_finding" value="보통이다"> 보통이다</label>
                        <label class="option-item"><input type="radio" name="ease_of_finding" value="어려웠다 (구조 파악 힘듦)"> 어려웠다 (구조 파악 힘듦)</label>
                        <label class="option-item"><input type="radio" name="ease_of_finding" value="찾지 못했다"> 찾지 못했다</label>
                    </div>
                </div>

                <!-- 5. 가장 인상 깊었거나 유용했던 콘텐츠는? -->
                <div class="form-group">
                    <label class="question">5. 가장 인상 깊었거나 유용했던 콘텐츠는?</label>
                    <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.5rem;">예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 제목 등 구체적으로 적어주세요.</p>
                    <textarea name="useful_content" class="text-input" placeholder="여기에 입력하세요..."></textarea>
                </div>

                <!-- 6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는? -->
                <div class="form-group">
                    <label class="question">6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는?</label>
                    <div class="options-grid">
                        <label class="option-item"><input type="checkbox" name="desired_features[]" value="온라인 코딩 에디터/플레이그라운드"> 온라인 코딩 에디터/플레이그라운드</label>
                        <label class="option-item"><input type="checkbox" name="desired_features[]" value="강의 일정/신청 시스템"> 강의 일정/신청 시스템</label>
                        <label class="option-item"><input type="checkbox" name="desired_features[]" value="커뮤니티/댓글 기능"> 커뮤니티/댓글 기능</label>
                        <label class="option-item"><input type="checkbox" name="desired_features[]" value="작품 다운로드/공유 기능"> 작품 다운로드/공유 기능</label>
                        <label class="option-item"><input type="checkbox" name="desired_features[]" value="뉴스레터 구독"> 뉴스레터 구독</label>
                        <label class="option-item"><input type="checkbox" name="desired_features[]" value="기타" id="desired_features_other_check"> 기타: 
                            <input type="text" name="desired_features_other" class="text-input" placeholder="기타 내용을 입력하세요" style="display:inline-block; width: auto; margin-left: 0.5rem; padding: 0.25rem 0.5rem; margin-top: 0;">
                        </label>
                    </div>
                </div>

                <!-- 7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요? -->
                <div class="form-group">
                    <label class="question">7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</label>
                    <div class="score-labels">
                        <span>절대 아니다 (0)</span>
                        <span>보통 (5)</span>
                        <span>적극 추천 (10)</span>
                    </div>
                    <div class="score-container">
                        <?php for($i=0; $i<=10; $i++): ?>
                        <div class="score-btn" onclick="setScore(<?= $i ?>)" id="score-<?= $i ?>"><?= $i ?></div>
                        <?php endfor; ?>
                        <input type="hidden" name="recommendation_score" id="recommendation_score" required>
                    </div>
                </div>

                <button type="submit">피드백 제출하기</button>
            </form>
        </div>

        <div class="footer-info">
            <p>🙏 소중한 피드백은 사이트 개선에 직접 반영됩니다.</p>
            <p>문의: <a href="mailto:jvisualschool@gmail.com">jvisualschool@gmail.com</a> | <a href="https://jvibeschool.net/" target="_blank">jvibeschool.net</a></p>
        </div>
    </div>

    <script>
        function setScore(score) {
            document.querySelectorAll('.score-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('score-' + score).classList.add('active');
            document.getElementById('recommendation_score').value = score;
        }

        document.getElementById('surveyForm').onsubmit = function() {
            if (document.getElementById('recommendation_score').value === "") {
                alert("7번 문항의 점수를 선택해주세요.");
                return false;
            }
            return true;
        };
    </script>
</body>
</html>
