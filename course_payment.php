<?php
$menu = "course_payment";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/course_payment.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('강좌 결제');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content" class="main_bg">
    <div class="ctl_bar">
        <div class="bar_btns flx_cen width">
            <a class="go" href="/local/frontpages/course_detail.php"><span class="material-symbols-outlined">arrow_back</span>이전으로</a>
            <a class="sha" href=""><span class="material-symbols-outlined">share</span>공유하기</a>
        </div>
    </div>
    <div class="section cont_wrap pay width">
        <div class="box left_box">
            <div class="inner_box">
                <h3>주문내역</h3>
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
                    <p>정가<span class="before">&#8361;129,000</span></p>
                </div>
                <div class="tatal_price">
                    <p>총 결제 금액<span class="main_font_col">&#8361;89,000</span></p>
                </div>
            </div>

            <div class="inner_box">
                <h3>프로모션 코드</h3>
                <div class="code_box">
                    <input type="text" placeholder="프로모션 코드를 입력하세요">
                    <p><span class="material-symbols-outlined">shoppingmode</span>적용</p>
                </div>
            </div>

            <div class="inner_box">
                <h3>수강 혜택</h3>
                <ul class="chk_ic">
                    <li><span class="green_font_col material-symbols-outlined">check_circle</span>무제한 반복 수강</li>
                    <li><span class="green_font_col material-symbols-outlined">check_circle</span>모바일/PC 모든 기기 지원</li>
                    <li><span class="green_font_col material-symbols-outlined">check_circle</span>수료증 발급</li>
                    <li><span class="green_font_col material-symbols-outlined">check_circle</span>7일 무료 체험 (진도율 10% 이하)</li>
                </ul>
            </div>

        </div>
        <div class="box right_box">
            <div class="inner_box">
                <h3>결제수단</h3>
                <div class="payments">
                    <ul>
                        <li class="active"> 
                            <span class="icon material-symbols-outlined">mobile</span>
                            <div class="pay_text">
                                <p>토스페이<span>추천</span></p>
                                <span>간편하고 안전한 모바일 결제</span>
                            </div>
                        </li>
                        <li>
                            <span class="icon material-symbols-outlined">credit_card</span>
                            <div class="pay_text">
                                <p>신용카드</p>
                                <span>간편하고 안전한 모바일 결제</span>
                            </div>
                        </li>
                        <li>
                            <span class="icon material-symbols-outlined">money_bag</span>
                            <div class="pay_text">
                                <p>계좌이체</p>
                                <span>간편하고 안전한 모바일 결제</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="inner_box">
                <h3>약관 동의</h3>
                <div class="agree">
                    <ul>
                        <li class="flx_cen">
                            <input type="checkbox" id="chk1" name="agree">
                            <div>
                                <label for="chk1">이용약관 동의 <span class="req">*</span></label>
                                <p>서비스 이용을 위한 기본 약관에 동의합니다.</p>
                            </div>
                        </li>
                        <li class="flx_cen">
                            <input type="checkbox" id="chk2" name="agree">
                            <div>
                                <label for="chk2">개인정보 처리방침 동의 <span class="req">*</span></label>
                                <p>서개인정보 수집 및 이용에 동의합니다.</p>
                            </div>
                        </li>
                        <li class="flx_cen">
                            <input type="checkbox" id="chk3" name="agree">
                            <div>
                                <label for="chk3">환불정책 확인 <span class="req">*</span></label>
                                <p>환불정책을 확인하고 동의합니다.</p>
                            </div>
                        </li>
                        <li class="flx_cen">
                            <input type="checkbox" id="chk4" name="agree">
                            <div>
                                <label for="chk4">마케팅 정보 수신 동의 (선택)</label>
                                <p>새로운 강의 및 이벤트 알림을 받겠습니다.</p>
                            </div>
                        </li>
                    </ul>
                    <div class="agree_box">
                        <span class="material-symbols-outlined">info</span>
                        필수 약관에 모두 동의해주세요.
                    </div>
                </div>
            </div>

            <div class="inner_box safety">
                <p><span class="material-symbols-outlined">encrypted</span>안전한 결제</p>
                <span>모든 결제 정보는 SSL 암호화로 보호되며, 개인정보는 안전하게 처리됩니다. Kream Edu는 PCI DSS 인증을 받은 안전한 결제 시스템을 사용합니다.</span>
            </div>
            <a href="/local/frontpages/course_payment_complete.php"><span class="lecture_btn go_btn">&#8361;89,000 결제하기</span></a>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>
