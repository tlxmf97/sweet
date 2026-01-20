<?php
$menu = "notice_view";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/notice_view.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('자유게시판 상세보기');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content" class="main_bg noti_sub">

    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">자유게시판</span>
            <h2>Free Board</h2>
            <p>Kream Edu에서 자유롭게<br>소통하고 정보를 나눠보세요.</p>
        </div>
    </div>

    <div class="ctl_bar">
        <div class="bar_btns flx_cen width">
            <a class="go" href="/local/frontpages/free_discussion.php"><span class="material-symbols-outlined">arrow_back</span>목록으로 돌아가기</a>
        </div>
    </div>
    <div class="section board_box">
        <div class="inner width ptb100">
            <div class="cont_box">
                <div class="title">
                    <span class="cate">공지사항</span>
                    <h2>[공지] 커뮤니티 이용 규칙 안내</h2>
                    <div class="icon flx_cen">
                        <p class="ic flx_cen"><span class="material-icons">perm_identity</span>관리자</p>
                        <p class="ic flx_cen"><span class="material-icons">calendar_today</span>2025-12-12</p>
                        <p class="ic flx_cen"><span class="material-icons">visibility</span>1,254</p>
                    </div>
                </div>
                <div class="con_text">
                    <p>크림에듀 커뮤니티를 이용하실 때 지켜주셔야 할 규칙들을 안내드립니다.<br><br>

                    1. 타인을 존중하는 언어를 사용해주세요<br>
                    2. 스팸성 게시물은 삭제될 수 있습니다<br>
                    3. 개인정보 보호를 위해 연락처 등은 공개하지 마세요<br><br>

                    모두가 즐겁게 소통할 수 있는 커뮤니티를 만들어가겠습니다.</p>
                </div>
                <div class="btns">
                    <p><span class="material-symbols-outlined">thumb_up</span>좋아요 45</p>
                    <p><span class="material-symbols-outlined">tooltip_2</span>댓글 8</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>