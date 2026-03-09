# 📊 POLL - 홈페이지 방문자 피드백 설문조사 시스템

이 프로젝트는 웹사이트 방문자로부터 구체적인 피드백을 수집하고, 수집된 데이터를 시각화하여 분석할 수 있는 PHP 기반의 설문조사 도구입니다.

## 🚀 주요 기능

- **피드백 설문조사 (`index.php`)**: 깔끔하고 직관적인 UI를 통해 방문 경로, 방문 목적, 만족도, 개선 사항 등을 수집합니다.
- **실시간 통계 대시보드 (`admin.php`)**: Chart.js를 활용하여 수집된 데이터를 도넛 차트, 막대 그래프 등으로 시각화하여 보여줍니다.
- **보안 로그인**: 관리자 전용 대시보드 접근을 위한 간단한 암호 인증 시스템이 포함되어 있습니다.
- **반응형 디자인**: 모바일과 데스크톱 환경 모두에서 최적화된 화면을 제공합니다.

## 🛠 기술 스택

- **Backend**: PHP 7.4+
- **Database**: MySQL (MariaDB)
- **Frontend**: Vanilla HTML5/CSS3, JavaScript
- **Charts**: [Chart.js](https://www.chartjs.org/)
- **Fonts**: [Outfit](https://fonts.google.com/specimen/Outfit), [Inter](https://fonts.google.com/specimen/Inter) (Google Fonts)

## 📁 프로젝트 구조

```text
/POLL
├── index.php          # 방문자용 설문조사 페이지
├── submit.php         # 설문 데이터 저장 및 처리
├── admin.php          # 관리자 통계 대시보드 및 로그인
├── style.css          # 프로젝트 공통 디자인 및 애니메이션
├── db.php             # 실제 DB 연결 설정 (Git 무시됨)
├── db.sample.php      # DB 연결 설정 예시 파일
└── .gitignore         # 민감 정보(비밀번호 등) 제외 설정
```

## ⚙️ 설치 및 로컬 설정

### 1. 소스 코드 가져오기
```bash
git clone https://github.com/사용자계정/POLL.git
cd POLL
```

### 2. 데이터베이스 스키마 생성
MySQL에 접속하여 `POLL` 데이터베이스를 생성하고 아래 테이블을 생성합니다.

```sql
CREATE DATABASE POLL;
USE POLL;

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_source VARCHAR(100),
    visit_source_other VARCHAR(255),
    seeking_info TEXT, -- 쉼표로 구분된 체크박스 값
    impression VARCHAR(100),
    ease_of_finding VARCHAR(100),
    useful_content TEXT,
    desired_features TEXT, -- 쉼표로 구분된 체크박스 값
    desired_features_other VARCHAR(255),
    recommendation_score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3. DB 연결 설정
`db.sample.php` 파일을 복사하여 `db.php` 파일을 생성하고 정보를 입력합니다.
**⚠️ 중요: `db.php`는 보안을 위해 절대로 GitHub에 푸시하지 마세요.**

```bash
cp db.sample.php db.php
```

`db.php` 수정한 후 `$admin_pass` 변수에 관리자 비밀번호를 설정하세요.
```php
$admin_pass = "YOUR_ADMIN_PASSWORD"; // 관리자 대시보드 로그인 비밀번호
```

## 🔐 보안 참고 사항

- **비밀번호 관리**: 관리자 비밀번호는 `db.php`에 정의하여 사용합니다. 이는 소스 코드가 공개되더라도 비밀번호가 노출되지 않도록 하기 위함입니다.
- **SQL Injection**: PHP PDO의 Prepared Statements를 사용하여 안전하게 쿼리를 처리합니다.
- **HTTPS**: 운영 환경에서는 데이터 전송 암호화를 위해 반드시 SSL(HTTPS)을 적용할 것을 권장합니다.

## 📄 라이선스

이 프로젝트는 오픈 소스로 자유롭게 수정 및 배포가 가능합니다. 개인 포트폴리오나 웹사이트 개선 도구로 활용해 보세요!
