<?php
$menu = "course_payment_complete";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/course_payment_complete.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('강좌 결제완료');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content" class="main_bg">
    <div class="comp_title">
        <img src="img/complete.svg" alt="icon">
        <h2>결제가 완료되었습니다!</h2>
        <p>강의를 바로 수강하실 수 있습니다.</p>
        <span class="order_num">주문번호 : KE05194162</span>
    </div>

    <div class="section cont_wrap pay width">

        <div class="box left_box">
            <div class="inner_box">
                <h3>구매한 강의</h3>
                <div class="order_item">
                    <p class="item_img"><img class="obj" src="img/play_img.jpg"/></p>
                    <div class="item_text">
                        <span class="tag">디자인</span>
                        <p class="tit"> 완전 초보를 위한 디자인 기초</p>
                        <span class="info">강사 : 김디자인<br>총 12시간</span>
                    </div>
                </div>
                <div class="price">
                    <p>강의 가격<span>&#8361;89,000</span></p>
                    <p>할인 금액<span class="before">-&#8361;8,900</span></p>
                </div>
                <div class="tatal_price">
                    <p>총 결제 금액<span class="main_font_col">&#8361;89,000</span></p>
                </div>
            </div>

            <div class="inner_box">
                <h3>안내 사항</h3>
                <div class="verti gap">
                    <p>환불 정책</p>
                    <ul class="chk_ic">
                        <li><span class="green_font_col material-symbols-outlined">check_circle</span>수강 시작 후 7일 이내, 진도율 10% 이하 시 100% 환불</li>
                        <li><span class="green_font_col material-symbols-outlined">check_circle</span>진도율 10% 초과 시 부분 환불 (일할 계산)</li>
                        <li><span class="green_font_col material-symbols-outlined">check_circle</span>환불 처리 기간: 영업일 기준 3-5일</li>
                    </ul>
                </div>
                <div class="verti">
                    <p>수강 안내</p>
                    <ul class="chk_ic">
                        <li><span class="green_font_col material-symbols-outlined">check_circle</span>수강 기간: 무제한 (영구 소장)</li>
                        <li><span class="green_font_col material-symbols-outlined">check_circle</span>동시 접속 기기: 최대 3대까지</li>
                        <li><span class="green_font_col material-symbols-outlined">check_circle</span>오프라인 다운로드: 모바일 앱에서 지원</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="box right_box">
            <div class="inner_box">
                <h3>결제 정보</h3>
                <div class="comp info">
                    <ul>
                        <li>
                            <p><span class="material-icons">calendar_today</span>결제일</p>
                            <span>2025년 9월 30일 화요일</span>
                        </li>
                        <li>
                            <p><span class="material-icons">access_time</span>결제시간</p>
                            <span>오후 01:06:34</span>
                        </li>
                        <li>
                            <p><span class="material-icons">payment</span>결제수단</p>
                            <span>토스페이</span>
                        </li>
                    </ul>
                </div>
                <div class="number">
                    <p>거래 번호<span>TX9205194162</span></p>
                    <p>주문 번호<span>KE05194162</span></p>
                </div>
            </div>
            <a href="/local/frontpages/course.php"><span class="lecture_btn go_btn"><span class="material-icons">play_circle_outline</span>강의 수강 시작하기</span></a>
            <div class="comp_btns">
                <a href=""><span class="material-icons">save_alt</span>영수증 다운로드</a>
                <a href="/"><span class="material-icons">home</span>메인페이지로</a>
            </div>
        </div>

    </div>
</div>

<?php
include_once("_footer.php");
?>