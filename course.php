<?php
$menu = "course";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/course.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('전체 강좌');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">
    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">자기계발</span>
            <h2>Self Development</h2>
            <p>나만의 속도로 성장하는<br>온라인 학습 경험을 만나보세요</p>
        </div>
    </div>

    <div class="section all_list">
        <div class="all_list_wrap width ptb100">
            <div class="link_menu flx_cen">
                <div class="flx_cen">
                    <ul class="flx_cen">
                        <li class="btn active">전체</li>
                        <li class="btn">디자인</li>
                        <li class="btn">프로그래밍</li>
                        <li class="btn">언어</li>
                        <li class="btn">데이터분석</li>
                        <li class="btn">사진</li>
                        <li class="btn">마케팅</li>
                        <li class="btn">오피스</li>
                    </ul>
                </div>  
                <div class="custom-select">
                    <button class="select-btn">인기순 <span class="material-symbols-outlined">keyboard_arrow_down</span></button>
                    <ul class="options">
                        <li class="selected">인기순</li>
                        <li>최신순</li>
                        <li>평점순</li>
                        <li>낮은 가격순</li>
                        <li>높은 가격순</li>
                    </ul>
                </div>
            </div>
            <div class="all_list_box">
                <ul class="lecture">
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade one">초급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge new">신규</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade two">중급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade three">고급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade one">초급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade one">초급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge new">신규</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade two">중급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade three">고급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade one">초급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade one">초급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                    <li>
                        <div class="item">
                            <a href="/local/frontpages/course_detail.php">
                                <div class="img">
                                    <img class="obj" src="img/lec_img.png" alt="">
                                    <span class="badge best">인기</span>
                                    <div class="play_box">
                                        <span class="play material-symbols-outlined">play_circle</span>
                                    </div>
                                </div>
                                <div class="text">
                                    <span class="grade one">초급</span>
                                    <h3 class="">React 완벽 가이드React 완벽 가이드React 완벽 가이드</h3>
                                    <p class="name"><span class="profil"><img class="obj" src="img/profile.jpg"/></span><span>김개발</span></p>
                                    <div class="small flx_cen">
                                        <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                        <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                                    </div>
                                    <p class="star flx_cen"><span class="material-icons">star</span><strong>4.8</strong>(1,453개 리뷰)</p>
                                    <p class="price">&#8361;49,000</p>
                                    
                                    <!--div class="flx_cen price_box"><p class="price"><span class="or_price">&#8361;129,000</span>&#8361;49,000</p><p>30% 할인</p></div-->
                                </div>
                            </a>
                            <span class="good material-icons">favorite_border</span>
                        </div>
                    </li>
                </ul>
                <button type="button">더보기</button>
            </div>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>