<?php
$menu = "study_group";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/study_group.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('스터디 그룹');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">
    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">스터디 그룹</span>
            <h2>Study Group</h2>
            <p>함께 성장하는 스터디 그룹을 만나보세요</p>
        </div>
    </div>
    
    <div class="section board_box">
        <div class="board_box_inner width ptb100">
            <div class="search_wrap">
                <div class="sesrch_box">
                    <input type="text" name="search" placeholder="키워드, 업종, 회사명으로 검색하세요">
                    <button type="submit"><img src="img/search_ic.svg" alt="search_button"></button>
                </div>
                <div class="sort">
                    <span>전체</span>
                    <span>모집중</span>
                    <span>모집마감</span>
                    <span>내 참여 그룹</span>
                </div>
            </div>
            <div class="btn_box">
                <span>스터디 그룹 만들기</span>
            </div>
            <div class="list_boxs">
                <div class="box">
                    <div class="title">
                        <span class="cate ing">모집중</span><p class="num">4/6명</p>
                    </div>
                    <span class="date">2025.10.10 ~ 2025.10.10</span>
                    <h3>프론트엔드 개발 스터디</h3>
                    <p>React와 TypeScript를 활용한 프론트엔드 개발 스터디입니다.</p>
                    <div class="icons">
                        <span><span class="material-symbols-outlined">group</span>방장 : 김스터디</span>
                        <span><span class="material-symbols-outlined">date_range</span>기간 : 3개월</span>
                    </div>
                    <div class="tags">
                        <span>#React</span>
                        <span>#TypeScript</span>
                        <span>#테크 스타트업</span>
                        <span>#개발</span>
                    </div>
                    <button type="button">자세히보기</button>
                </div>
                <div class="box">
                    <div class="title">
                        <span class="cate ing">모집중</span><p class="num">4/6명</p>
                    </div>
                    <span class="date">2025.10.10 ~ 2025.10.10</span>
                    <h3>프론트엔드 개발 스터디</h3>
                    <p>React와 TypeScript를 활용한 프론트엔드 개발 스터디입니다.</p>
                    <div class="icons">
                        <span><span class="material-symbols-outlined">group</span>방장 : 김스터디</span>
                        <span><span class="material-symbols-outlined">date_range</span>기간 : 3개월</span>
                    </div>
                    <div class="tags">
                        <span>#React</span>
                        <span>#TypeScript</span>
                        <span>#테크 스타트업</span>
                        <span>#개발</span>
                    </div>
                    <button type="button">자세히보기</button>
                </div>
                <div class="box">
                    <div class="title">
                        <span class="cate end">모집마감</span><p class="num">4/6명</p>
                    </div>
                    <span class="date">2025.10.10 ~ 2025.10.10</span>
                    <h3>프론트엔드 개발 스터디</h3>
                    <p>React와 TypeScript를 활용한 프론트엔드 개발 스터디입니다.</p>
                    <div class="icons">
                        <span><span class="material-symbols-outlined">group</span>방장 : 김스터디</span>
                        <span><span class="material-symbols-outlined">date_range</span>기간 : 3개월</span>
                    </div>
                    <div class="tags">
                        <span>#React</span>
                        <span>#TypeScript</span>
                        <span>#테크 스타트업</span>
                        <span>#개발</span>
                    </div>
                    <button type="button">자세히보기</button>
                </div>
                <div class="box">
                    <div class="title">
                        <span class="cate end">모집마감</span><p class="num">4/6명</p>
                    </div>
                    <span class="date">2025.10.10 ~ 2025.10.10</span>
                    <h3>프론트엔드 개발 스터디</h3>
                    <p>React와 TypeScript를 활용한 프론트엔드 개발 스터디입니다.</p>
                    <div class="icons">
                        <span><span class="material-symbols-outlined">group</span>방장 : 김스터디</span>
                        <span><span class="material-symbols-outlined">date_range</span>기간 : 3개월</span>
                    </div>
                    <div class="tags">
                        <span>#React</span>
                        <span>#TypeScript</span>
                        <span>#테크 스타트업</span>
                        <span>#개발</span>
                    </div>
                    <button type="button">자세히보기</button>
                </div>
                <div class="box">
                    <div class="title">
                        <span class="cate end">모집마감</span><p class="num">4/6명</p>
                    </div>
                    <span class="date">2025.10.10 ~ 2025.10.10</span>
                    <h3>프론트엔드 개발 스터디</h3>
                    <p>React와 TypeScript를 활용한 프론트엔드 개발 스터디입니다.</p>
                    <div class="icons">
                        <span><span class="material-symbols-outlined">group</span>방장 : 김스터디</span>
                        <span><span class="material-symbols-outlined">date_range</span>기간 : 3개월</span>
                    </div>
                    <div class="tags">
                        <span>#React</span>
                        <span>#TypeScript</span>
                        <span>#테크 스타트업</span>
                        <span>#개발</span>
                    </div>
                    <button type="button">자세히보기</button>
                </div>
            </div>
            <div class="pagination">
                <a href="" class="prev">
                    <svg id="_레이어_1" data-name="레이어 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 7.45 12.08">
                        <path d="M.71,11.37l5.33-5.33L.71.71" fill="none" stroke="#1b1e23" stroke-width="2"/>
                    </svg>
                </a>
                <a href="" class="active">1</a>
                <a href="">2</a>
                <a href="">3</a>
                <a href="">4</a>
                <a href="">5</a>
                <a href="#" class="next">
                    <svg id="_레이어_1" data-name="레이어 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 7.45 12.08">
                        <path d="M.71,11.37l5.33-5.33L.71.71" fill="none" stroke="#1b1e23" stroke-width="2"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

</div>

<?php
include_once("_footer.php");
?>