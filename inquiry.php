<?php
$menu = "inquiry";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/inquiry.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('문의하기');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">
    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">문의하기</span>
            <h2>Contact Us</h2>
            <p>궁금한 점이나 문의사항이 있으시면<br>언제든지 연락주세요</p>
        </div>
    </div>

    <div class="section contact">
        <div class="contact_inner width ptb100">
            <div class="form_box">
                <form action="/" method="post">
                    <p class="inp">
                        <label for="name">성함<span class="req">*</span></label>
                        <input type="text" name="name" id="name" placeholder="이름을 입력해주세요" required>
                    </p>
                    <p class="inp">
                        <label for="group">소속</label>
                        <input type="text" name="group" id="group" placeholder="화사명 또는 소속을 입력해주세요 (선택사항)">
                    </p>
                    <p class="inp">
                        <label for="name">연락처<span class="req">*</span></label>
                        <input type="text" name="name" id="name" placeholder="ex)010-0000-0000" required>
                    </p>
                    <p class="inp">
                        <label for="name">이메일<span class="req">*</span></label>
                        <input type="text" name="name" id="name" placeholder="이메일을 입력해주세요" required>
                    </p>
                    <p class="inp">
                        <label for="inquir">문의사항<span class="req">*</span></label>
                        <textarea name="inquir" id="inquir" placeholder="궁금한 점이나 문의사항을 자세히 적어주세요" required></textarea>
                    </p>
                    <p class="contact_box"><span class="material-symbols-outlined">check_circle</span>
                    작성해주신 문의사항은 관리자 검토 후 빠른 시일 내에 답변드리겠습니다. 급하신 문의는 전화(02-1234-5678)로 연락주세요.</p>
                    <input type="submit" name="submit" value="문의하기">
                </form>
            </div>
            <div class="info_box">
                <h3>연락처</h3>
                <ul>
                    <li><span class="material-symbols-outlined">call</span>대표번호: 02-1234-5678</li>
                    <li><span class="material-symbols-outlined">alternate_email</span>이메일: contact@kreawedu.com</li>
                    <li><span class="material-symbols-outlined">alarm_on</span>운영시간: 평일 09:00 - 18:00 (점심시간 12:00 - 13:00 제외)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>