<?php
$menu = "notice_view";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/notice_view.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('공지사항 상세보기');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content" class="main_bg noti_sub">

    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">공지사항</span>
            <h2>Notice Board</h2>
            <p>Kream Edu의 새로운 소식과<br>중요한 안내사항을 확인하세요</p>
        </div>
    </div>

    <div class="ctl_bar">
        <div class="bar_btns flx_cen width">
            <a class="go" href="/local/frontpages/notice.php"><span class="material-symbols-outlined">arrow_back</span>목록으로 돌아가기</a>
        </div>
    </div>
    <div class="section board_box">
        <div class="inner width ptb100">
            <div class="cont_box">
                <div class="title">
                    <span class="cate">공지사항</span>
                    <h2>2025년 새해맞이 할인 이벤트 안내</h2>
                    <div class="icon flx_cen">
                        <p class="ic flx_cen"><span class="material-icons">perm_identity</span>관리자</p>
                        <p class="ic flx_cen"><span class="material-icons">calendar_today</span>2025-12-12</p>
                        <p class="ic flx_cen"><span class="material-icons">visibility</span>1,254</p>
                    </div>
                </div>
                <div class="con_text">
                    <p>안녕하세요, Kream Edu입니다.<br><br>

                    새해를 맞이하여 모든 수강생 여러분께 특별한 혜택을 제공해드립니다.<br><br>

                    🎉 이벤트 기간: 2025년 1월 1일 ~ 1월 31일<br>
                    🎁 할인 혜택:<br>
                    - 전체 강좌 30% 할인<br>
                    - 기업 회원 추가 10% 할인<br>
                    - 멘토링 프로그램 20% 할인<br><br>

                    이벤트 기간 동안 결제하신 모든 강좌에 자동으로 할인이 적용됩니다.<br>
                    자세한 내용은 홈페이지를 참고해주세요.<br><br>

                    감사합니다.</p>
                </div>
                <div class="file">
                    <p>첨부파일</p>
                    <div class="file_box">
                        <a class="input">
                            <span class="file material-symbols-outlined">attach_file</span>공지사항_상세안내.pdf
                        </a>
                        <span>(1.2MB)</span>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>