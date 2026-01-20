<?php
$menu = "index";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('메인페이지');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">
    <div class="main_banner width">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="main_banner_inner flx_cen">
                        <div class="box text">
                            <h2>한국 직장인(Ko-worker)의<br><span>꿈을 지원합니다</span></h2>
                            <p>전문가와 함께하는 온라인 강의부터 실무 프로젝트까지<br>체계적인 학습으로 성장해보세요.</p>
                            <div class="point flx_cen">
                                <p><span class="material-icons">star</span>4.9점 평균 평점</p>
                                <p><span class="material-symbols-outlined">group</span>12,000+ 수강생</p>
                            </div>
                            <div class="btns flx_cen">
                                <button class="flx_cen main_col" type="button">무료로 시작하기<span class="material-symbols-outlined">arrow_right_alt</span></button>
                                <button class="flx_cen" type="button"><span class="material-symbols-outlined">motion_play</span>전체 강의보기</button>
                            </div>
                        </div>
                        <div class="box img">
                            <img class="obj" src="img/slide_img01.jpg" alt="main_img">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="main_banner_inner flx_cen">
                        <div class="box text">
                            <h2>실무 중심 교육으로<br><span>경쟁력을 키우세요</span></h2>
                            <p>현직 전문가가 직접 가르치는 실무 스킬<br>바로 적용 가능한 실전 노하우를 배워보세요.</p>
                            <div class="point flx_cen">
                                <p><span class="material-icons">star</span>4.9점 평균 평점</p>
                                <p><span class="material-symbols-outlined">group</span>12,000+ 수강생</p>
                            </div>
                            <div class="btns flx_cen">
                                <button class="flx_cen main_col" type="button">무료로 시작하기<span class="material-symbols-outlined">arrow_right_alt</span></button>
                                <button class="flx_cen" type="button"><span class="material-symbols-outlined">motion_play</span>전체 강의보기</button>
                            </div>
                        </div>
                        <div class="box img">
                            <img class="obj" src="img/slide_img02.jpg" alt="main_img">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="main_banner_inner flx_cen">
                        <div class="box text">
                            <h2>취업부터 승진까지 <br><span>커리어 성장을 도와드립니다.</span>커리어 성장을 도와드립니다.</h2>
                            <p>이력서 작성부터 면접 준비, 업무 스킬까지<br>
                                체계적인 커리어 개발 프로그램을 제공합니다.</p>
                            <div class="point flx_cen">
                                <p><span class="material-icons">star</span>4.9점 평균 평점</p>
                                <p><span class="material-symbols-outlined">group</span>12,000+ 수강생</p>
                            </div>
                            <div class="btns flx_cen">
                                <button class="flx_cen main_col" type="button">무료로 시작하기<span class="material-symbols-outlined">arrow_right_alt</span></button>
                                <button class="flx_cen" type="button"><span class="material-symbols-outlined">motion_play</span>전체 강의보기</button>
                            </div>
                        </div>
                        <div class="box img">
                            <img class="obj" src="img/slide_img03.jpg" alt="main_img">
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            var swiper = new Swiper(".mySwiper", {
                pagination: {
                el: ".swiper-pagination",
                dynamicBullets: true,
                },
                spaceBetween: 30,  
                autoplay: {
                delay: 5000,    
                disableOnInteraction: false, 
                },
                loop: true,
            });
        </script>

    </div><!--main_banner-->

    <div class="section main_bg">
        <div class="section_inner width ptb100">
            <h2>인기강의</h2>
            <p>지금 가장 많은 분들이 선택한 강의들을 만나보세요.</p>    
            <ul class="lecture">
                <li>
                    <a href="/local/frontpages/course_detail.php">
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/lec_img.png" alt="">
                            <span>앱 개발</span>
                            <div class="play_box">
                                <span class="play material-symbols-outlined">play_circle</span>
                            </div>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">React 완벽 가이드<span class="grade one">초급</span></h3>
                            <span>김개발</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price">&#8361;49,000</p>
                        </div>
                    </div>
                    </a>
                </li>
                <li>
                    <a href="/local/frontpages/course_detail.php">
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/lec_img.png" alt="">
                            <span>앱 개발</span>
                            <div class="play_box">
                                <span class="play material-symbols-outlined">play_circle</span>
                            </div>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">React 완벽 가이드<span class="grade two">중급</span></h3>
                            <span>김개발</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price">&#8361;49,000</p>
                        </div>
                    </div>
                    </a>
                </li>
                <li>
                    <a href="/local/frontpages/course_detail.php">
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/lec_img.png" alt="">
                            <span>앱 개발</span>
                            <div class="play_box">
                                <span class="play material-symbols-outlined">play_circle</span>
                            </div>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">React 완벽 가이드<span class="grade three">고급</span></h3>
                            <span>김개발</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price">&#8361;49,000</p>
                        </div>
                    </div>
                    </a>
                </li>
                <li>
                    <a href="/local/frontpages/course_detail.php">
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/lec_img.png" alt="">
                            <span>앱 개발</span>
                            <div class="play_box">
                                <span class="play material-symbols-outlined">play_circle</span>
                            </div>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">React 완벽 가이드<span class="grade one">초급</span></h3>
                            <span>김개발</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price">&#8361;49,000</p>
                        </div>
                    </div>
                    </a>
                </li>
            </ul>
            
            <button type="button">더 많은 강의보기</button>
        </div>
    </div><!--section-->

    <div class="section">
        <div class="section_inner width ptb100">
            <span class="title main_font_col"><span class="material-symbols-outlined">workspaces</span>현업 전문가</span>
            <h2>실무자 강의</h2>
            <p>현업에서 활동하는 전문가들의 실전 노하우를 배워보세요.</p>    
            <ul class="lecture working">
                <li>
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/working01.jpg" alt="">
                            <span>앱 개발</span>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">실무에서 바로 쓰는 JavaScript</h3>
                            <span>네이버 김시니어</span>
                            <p class="stext">현업에서 사용하는 JavaScript 패턴과 베스트 프랙티스를 배워보세요</p>
                            <p class="tag flx_cen"><span>ES6</span><span>비동기처리</span><span>함수형프로그램</span></p>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">motion_play</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price flx_cen">&#8361;49,000<a href="">수강하기 <span class="material-symbols-outlined">arrow_right_alt</span></a></p>
                        </div>
                    </div>
                    
                </li>
                <li>
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/working02.jpg" alt="">
                            <span>앱 개발</span>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">실무에서 바로 쓰는 JavaScript</h3>
                            <span>네이버 김시니어</span>
                            <p class="stext">현업에서 사용하는 JavaScript 패턴과 베스트 프랙티스를 배워보세요</p>
                            <p class="tag flx_cen"><span>ES6</span><span>비동기처리</span><span>함수형프로그램</span></p>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">motion_play</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price flx_cen">&#8361;49,000<a href="">수강하기 <span class="material-symbols-outlined">arrow_right_alt</span></a></p>
                        </div>
                    </div>
                    
                </li>
                <li>
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/working03.jpg" alt="">
                            <span>앱 개발</span>
                        </div>
                        <div class="text">
                            <h3 class="flx_cen">실무에서 바로 쓰는 JavaScript</h3>
                            <span>네이버 김시니어</span>
                            <p class="stext">현업에서 사용하는 JavaScript 패턴과 베스트 프랙티스를 배워보세요</p>
                            <p class="tag flx_cen"><span>ES6</span><span>비동기처리</span><span>함수형프로그램</span></p>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">motion_play</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>9시간</p>
                            </div>
                            <p class="price flx_cen">&#8361;49,000<a href="">수강하기 <span class="material-symbols-outlined">arrow_right_alt</span></a></p>
                        </div>
                    </div>
                    
                </li>
            </ul>
            <button type="button">모든 실무자 강의보기</button>
        </div>
    </div><!--section-->

    <div class="section main_bg">
        <div class="section_inner width ptb100">
            <h2>커뮤니티</h2>
            <p>함께 학습하고 정보를 나누는 공간입니다.</p>    

            <div class="commu_box">

                <div class="click_box">
                    <div class="toggle flx_cen">
                        <p class="tab flx_cen active"><span class="material-symbols-outlined">group</span>온라인 스터디룸</p>
                        <p class="tab flx_cen"><span class="material-symbols-outlined">chat_bubble</span>자유게시판</p>
                    </div>
                </div>

                <div class="tab_content content_left active_content">
                    <h4>활성 스터디<span class="btns"><a href="">전체 스터디 보기</a><a href="">스터디 만들기</a></span></h4>
                    <ul class="list_box">
                        <li>
                            <h5 class="flx_cen">토익 900점 도전반<p class="tag flx_cen"><span class="tag">진행중</span><span class="tag">어학</span></p></h5>
                            <p class="text">목표 달성을 위해 함께 노력하는 스터디원들과 꾸준히 학습해요</p>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>44명</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">visibility</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>5분전</p>
                            </div>
                            <span class="material-symbols-outlined posi">keyboard_arrow_right</span>
                        </li>
                        <li>
                            <h5 class="flx_cen">토익 900점 도전반<p class="tag flx_cen"><span class="tag">진행중</span><span class="tag">어학</span></p></h5>
                            <p class="text">목표 달성을 위해 함께 노력하는 스터디원들과 꾸준히 학습해요</p>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>44명</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">visibility</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>5분전</p>
                            </div>
                            <span class="material-symbols-outlined posi">keyboard_arrow_right</span>
                        </li>
                        <li>
                            <h5 class="flx_cen">토익 900점 도전반<p class="tag flx_cen"><span class="tag">진행중</span><span class="tag">어학</span></p></h5>
                            <p class="text">목표 달성을 위해 함께 노력하는 스터디원들과 꾸준히 학습해요</p>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">group</span>44명</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">visibility</span>1,235</p>
                                <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>5분전</p>
                            </div>
                            <span class="material-symbols-outlined posi">keyboard_arrow_right</span>
                        </li>
                    </ul>
                </div>

                <div class="tab_content content_right">
                    <h4>최신 게시글<span class="btns"><a href="">전체 게시글 보기</a><a href="">글쓰기</a></span></h4>
                    <ul class="list_box">
                        <li>
                            <p class="tag flx_cen"><span class="tag">면접후기</span></p>
                            <h3>신입 개발자 면접 후기 공유드려요</h3>
                            <p class="sub">카카오 신입 개발자 면접을 보고 왔습니다. 준비 과정부터 실제 면접까지 자세히 공유...</p>
                            <div class="icons flx_cen">
                                <div class="small flx_cen">
                                    <p class="flx_cen"><span class="material-symbols-outlined">Person</span>김개발자</p>
                                    <p class="flx_cen"><span class="material-symbols-outlined">visibility</span>1,235</p>
                                    <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>5분전</p>
                                </div>
                                <p class="flx_cen"><span class="material-symbols-outlined">chat_bubble</span>12</p>
                            </div>
                            
                            <span class="material-symbols-outlined posi">keyboard_arrow_right</span>
                        </li>
                        <li>
                            <p class="tag flx_cen"><span class="tag">면접후기</span></p>
                            <h3>신입 개발자 면접 후기 공유드려요</h3>
                            <p class="sub">카카오 신입 개발자 면접을 보고 왔습니다. 준비 과정부터 실제 면접까지 자세히 공유...</p>
                            <div class="icons flx_cen">
                                <div class="small flx_cen">
                                    <p class="flx_cen"><span class="material-symbols-outlined">Person</span>김개발자</p>
                                    <p class="flx_cen"><span class="material-symbols-outlined">visibility</span>1,235</p>
                                    <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>5분전</p>
                                </div>
                                <p class="flx_cen"><span class="material-symbols-outlined">chat_bubble</span>12</p>
                            </div>
                            
                            <span class="material-symbols-outlined posi">keyboard_arrow_right</span>
                        </li>
                        <li>
                            <p class="tag flx_cen"><span class="tag">면접후기</span></p>
                            <h3>신입 개발자 면접 후기 공유드려요</h3>
                            <p class="sub">카카오 신입 개발자 면접을 보고 왔습니다. 준비 과정부터 실제 면접까지 자세히 공유...</p>
                            <div class="icons flx_cen">
                                <div class="small flx_cen">
                                    <p class="flx_cen"><span class="material-symbols-outlined">Person</span>김개발자</p>
                                    <p class="flx_cen"><span class="material-symbols-outlined">visibility</span>1,235</p>
                                    <p class="flx_cen"><span class="material-symbols-outlined">nest_clock_farsight_analog</span>5분전</p>
                                </div>
                                <p class="flx_cen"><span class="material-symbols-outlined">chat_bubble</span>12</p>
                            </div>
                            
                            <span class="material-symbols-outlined posi">keyboard_arrow_right</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!--section-->

    <div class="section">
        <div class="section_inner width ptb100">
            <div class="career_box">
                <p class="ba_tag flx_cen"><span class="material-symbols-outlined">business_center</span>커리어 성장의 첫걸음</p>
                <h3>완벽한 이력서로<br>꿈의 직장에 도전</h3>
                <p class="ba_text">맞춤형 이력서 작성부터<br>실제 채용 연결까지 한번에 해결하세요</p>
                <div class="icon flx_cen">
                    <p class="flx_cen"><span class="material-symbols-outlined">group</span>채용 연결 서비스</p>
                    <p class="flx_cen"><span class="material-symbols-outlined">check_circle</span>완전 무료</p>
                </div>
                <button type="button">이력서 작성하러 가기</button>
            </div>

            <div class="career_box_bott flx_cen">
                <div class="left flx_cen">
                    <p class="icon gradi_col"><span class="material-symbols-outlined">moving</span></p>
                    <p class="text ">실시간 취업 현황<span>지금 이 순간에도 성공하고 있습니다</span></p>
                </div>
                <div class="right flx_cen">
                    <p class="sub_font_col">1,234<span>이번달취업</span></p>
                    <p class="green_font_col">89%<span>면접성공률</span></p>
                    <p class="main_font_col">4.8<span>만족도평점</span></p>
                </div>
            </div>
        
        </div>
    </div><!--section-->

    <div class="section main_bg custom">
        <div class="section_inner width ptb100">
            <span class="title"><span class="material-symbols-outlined">workspaces</span>맞춤 추천</span>
            <h2>당신을 위한 추천 강의</h2>
            <p>학습 이력을 바탕으로 엄선한 강의들입니다</p>    
            <ul class="lecture working">
                <li>
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/working01.jpg" alt="">
                            <span>추천</span>
                        </div>
                        <div class="text">
                            <span class="top_text">최근 JavaScript 강의를 수강하셨네요</span>
                            <h3 class="flx_cen">Node.js 백엔드 개발</h3>
                            <span>이백엔드</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                            </div>
                            <p class="price flx_cen">&#8361;49,000<a href="">수강하기 <span class="material-symbols-outlined">arrow_right_alt</span></a></p>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/working02.jpg" alt="">
                            <span>추천</span>
                        </div>
                        <div class="text">
                            <span class="top_text">최근 JavaScript 강의를 수강하셨네요</span>
                            <h3 class="flx_cen">Node.js 백엔드 개발</h3>
                            <span>이백엔드</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                            </div>
                            <p class="price flx_cen">&#8361;49,000<a href="">수강하기 <span class="material-symbols-outlined">arrow_right_alt</span></a></p>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="item">
                        <div class="img">
                            <img class="obj" src="img/working03.jpg" alt="">
                            <span>추천</span>
                        </div>
                        <div class="text">
                            <span class="top_text">최근 JavaScript 강의를 수강하셨네요</span>
                            <h3 class="flx_cen">Node.js 백엔드 개발</h3>
                            <span>이백엔드</span>
                            <div class="small flx_cen">
                                <p class="flx_cen"><span class="material-symbols-outlined">star</span>4.9</p>
                            </div>
                            <p class="price flx_cen">&#8361;49,000<a href="">수강하기 <span class="material-symbols-outlined">arrow_right_alt</span></a></p>
                        </div>
                    </div>
                </li>
            </ul>
            <button type="button">더 많은 추천 강의보기</button>
        </div>
    </div><!--section-->

    <div class="section">
        <div class="section_inner width ptb100"> 
            <div class="big_btns flx_cen">
                <div class="box left">
                    <span class="icon material-symbols-outlined">featured_seasonal_and_gifts</span>
                    <h3>회원가입 이벤트</h3>
                    <p>신규 회원가입 시 강의 결제에 사용할 수 있는<br>5,000p 쿠폰을 드려요!</p>
                    <button>지금 가입하고 쿠폰 받기</button>
                </div>
               
                <div class="box right">
                    <span class="icon material-symbols-outlined gradi_col">for_you</span>
                    <h3>멘토 지원하기</h3>
                    <p>동영상 강의를 제작하고 수익을 창출하세요<br>지금 신청 시 수수료 혜택 제공!</p>
                    <button>멘토 신청하기</button>
                </div>
            </div>
        
        </div>
    </div><!--section-->
</div>

<?php
include_once("_footer.php");
?>