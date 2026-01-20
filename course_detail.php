<?php
$menu = "course_payment";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/course_detail.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('강좌 상세보기');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content" class="main_bg">
    <div class="ctl_bar">
        <div class="bar_btns flx_cen width">
            <a class="go" href="/local/frontpages/course.php"><span class="material-symbols-outlined">arrow_back</span>목록으로 돌아가기</a>
            <a class="sha" href=""><span class="material-symbols-outlined">share</span>공유하기</a>
        </div>
    </div>
    <div class="section cont_wrap width">
        <div class="box left_box">
            <div class="inner">
                <div class="lecture_play">
                    <img class="obj" src="img/play_img.jpg" alt="img"/>
                    <div class="play_box">
                        <p class="play"><span class="play material-symbols-outlined">play_circle</span>맛보기 재생</p>
                    </div>
                </div>
                <div class="lecture_text">
                    <div class="title">
                        <span class="tag">디자인</span>
                        <h2>완전 초보를 위한 디자인 기초</h2>
                        <div class="icon flx_cen">
                            <p class="ic star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                            <p class="ic flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                            <p class="ic flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            <span class="grade one">초급</span>
                        </div>
                    </div>
                    <div class="about_box">
                        <h3>강의 소개</h3>
                        <p>이 강의는 디자인을 처음 접하는 완전 초보자를 위한 종합 가이드입니다. 디자인의 기본 원리부터 실무에서 바로 활용할 수 있는 실전 기법까지, 체계적이고 단계별로 학습할 수 있도록 구성되었습니다.<br><br>강의를 통해 색상 이론, 타이포그래피, 레이아웃, 브랜딩 등 디자인의 핵심 요소들을 완전히 이해하고, 포토샵과 일러스트레이터 같은 실무 툴 사용법도 함께 익힐 수 있습니다.</p>
                    </div>
                    <div class="about_box">
                        <h3>학습 목표</h3>
                        <ul class="chk_ic">
                            <li><span class="subb_bg_col material-symbols-outlined">check_circle</span>디자인의 기본 원리와 법칙 이해</li>
                            <li><span class="subb_bg_col material-symbols-outlined">check_circle</span>색상, 타이포그래피, 레이아웃의 올바른 활용법</li>
                            <li><span class="subb_bg_col material-symbols-outlined">check_circle</span>포토샵, 일러스트레이터 기본 사용법</li>
                            <li><span class="subb_bg_col material-symbols-outlined">check_circle</span>브랜드 아이덴티티 디자인 프로세스</li>
                            <li><span class="subb_bg_col material-symbols-outlined">check_circle</span>실무 프로젝트를 통한 포트폴리오 제작</li>
                        </ul>
                    </div>
                    <div class="about_box">
                        <h3>수강 대상</h3>
                        <ul class="chk_ic">
                            <li><span class="green_font_col material-symbols-outlined">check_circle</span>디자인을 처음 배우고 싶은 완전 초보자</li>
                            <li><span class="green_font_col material-symbols-outlined">check_circle</span>취미로 디자인을 시작하고 싶은 분</li>
                            <li><span class="green_font_col material-symbols-outlined">check_circle</span>디자이너로 전직을 고려하는 분</li>
                            <li><span class="green_font_col material-symbols-outlined">check_circle</span>기본기를 탄탄히 다지고 싶은 디자인 입문자</li>
                        </ul>
                    </div>
                    <div class="about_box">
                        <h3>강사 소개</h3>
                        <div class="profile flx_cen">
                            <div class="name">
                                <p class="prof_bimg"><img class="obj" src="img/profile.jpg" alt=""></p>
                                <span>박경우 강사님</span>
                            </div>
                            <div class="text">
                                <ul>
                                    <li><span>경력</span>10년</li>
                                    <li><span>강의 수</span>12</li>
                                    <li><span>학생 수</span>15,450</li>
                                </ul>
                                <p>10년 경력의 UX/UI 디자이너로, 삼성전자, LG전자 등 대기업에서 프로덕트 디자인을 담당했습니다. 현재는 디자인 교육에 전념하며 2000명 이상의 학생들에게 디자인을 가르치고 있습니다.</p>
                            </div>
                        </div>
                    </div>
                    <div class="about_box">
                        <div class="click_box">
                            <div class="toggle flx_cen">
                                <p class="tab flx_cen active">커리큘럼</p>
                                <p class="tab flx_cen">리뷰</p>
                            </div>
                        </div>

                        <div class="tab_content content_left active_content">
                            <ul class="list_box">
                                <li>
                                    <div class="tit_box">
                                        <h3 class="flx_cen">디자인 기초 이론</h3>
                                        <p>5개 강의ㆍ2시간 30분</p>
                                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                                    </div>
                                    <div class="cnt_box_wrap">
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="tit_box">
                                        <h3 class="flx_cen">디자인 기초 이론</h3>
                                        <p>5개 강의ㆍ2시간 30분</p>
                                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                                    </div>
                                    <div class="cnt_box_wrap">
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="tit_box">
                                        <h3 class="flx_cen">디자인 기초 이론</h3>
                                        <p>5개 강의ㆍ2시간 30분</p>
                                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                                    </div>
                                    <div class="cnt_box_wrap">
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                        <div class="cnt_box">
                                            <div class="flx_cen">
                                                <h3 class="flx_cen"><span class="material-symbols-outlined">play_arrow</span>디자인이란 무엇인가?</h3>
                                                <span class="preview">미리보기</span>
                                            </div>
                                            <span>25분</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="tab_content content_right">
                            <ul class="list_box">
                                <li>
                                    <div class="prof_img">
                                        <img class="obj" src="img/profile.jpg" alt=""/>
                                    </div>
                                    <div class="prof_neme">
                                        <h4 class="name">
                                            김학습자
                                            <ul class="star">
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                            </ul>
                                            <span>2025-12-25</span>
                                        </h4>
                                        <p>정말 초보자도 이해하기 쉽게 설명해주셔서 좋았습니다. 특히 실습 위주로 진행되어서 바로바로 적용해볼 수 있어서 만족스러웠어요. 포트폴리오까지 완성할 수 있어서 뿌듯합니다!</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="prof_img">
                                        <img class="obj" src="img/profile.jpg" alt=""/>
                                    </div>
                                    <div class="prof_neme">
                                        <h4 class="name">
                                            김학습자
                                            <ul class="star">
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                            </ul>
                                            <span>2025-12-25</span>
                                        </h4>
                                        <p>정말 초보자도 이해하기 쉽게 설명해주셔서 좋았습니다. 특히 실습 위주로 진행되어서 바로바로 적용해볼 수 있어서 만족스러웠어요. 포트폴리오까지 완성할 수 있어서 뿌듯합니다!</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="prof_img">
                                        <img class="obj" src="img/profile.jpg" alt=""/>
                                    </div>
                                    <div class="prof_neme">
                                        <h4 class="name">
                                            김학습자
                                            <ul class="star">
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                                <li><span class="material-icons">star</span></li>
                                            </ul>
                                            <span>2025-12-25</span>
                                        </h4>
                                        <p>정말 초보자도 이해하기 쉽게 설명해주셔서 좋았습니다. 특히 실습 위주로 진행되어서 바로바로 적용해볼 수 있어서 만족스러웠어요. 포트폴리오까지 완성할 수 있어서 뿌듯합니다!</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box right_box">
            <div class="inner">
                <p class="price"><span class="noml_price">&#8361;129,000</span>&#8361;89,000</p>
                <span class="sale">31% 할인</span>
                <span class="lecture_btn"><span class="good material-icons">favorite_border</span>관심 강좌 등록</span>
                <a href="/local/frontpages/course_payment.php"><span class="lecture_btn go_btn"><span class="material-icons">play_circle_outline</span>지금 수강하기</span></a>
                <div class="info">
                    <ul>
                        <li>총 강의시간<span>12시간</span></li>
                        <li>수강 기간<span>무제한</span></li>
                        <li>난이도<span class="grade one">초급</span></li>
                        <li>수료증<span class="main_font_col">발급</span></li>
                    </ul>
                </div>
                <div class="law">
                    <p class="title">환불 정책</p>
                    <span>수강 시작 후 7일 이내, 진도율 10% 이하일 경우 100% 환불 가능합니다.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>