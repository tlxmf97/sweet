<?php
$menu = "mentoring";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/mentoring.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('멘토링');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">
    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">멘토링</span>
            <h2>Mentoring</h2>
            <p>Kream Edu에서 전문가의 답변으로<br>성장하세요</p>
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
                    <span>답변 있음</span>
                    <span>답변 없음</span>
                </div>
            </div>
            
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">제목</th>
                            <th scope="col">카테고리</th>
                            <th scope="col">작성일자</th>
                            <th scope="col">답변</th>
                            <th scope="col">조회수</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                5
                            </td>
                            <td class="td_subject">
                                <a>한국에서 개발자로 취업하려면 어떤 준비를 해야 하나요?<span class="complete"><span class="material-symbols-outlined">check_circle</span>답변완료</span></a>
                            </td>
                            <td class="td_name">
                                <div class="bedge">
                                    직무
                                </div>
                            </td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">5</td>
                            <td class="best">454</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                5
                            </td>
                            <td class="td_subject">
                                <a>한국에서 개발자로 취업하려면 어떤 준비를 해야 하나요?<span class="complete"><span class="material-symbols-outlined">check_circle</span>답변완료</span></a>
                            </td>
                            <td class="td_name">
                                <div class="bedge">
                                    진로
                                </div>
                            </td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">5</td>
                            <td class="best">454</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                5
                            </td>
                            <td class="td_subject">
                                <a>한국에서 개발자로 취업하려면 어떤 준비를 해야 하나요?<span class="complete"><span class="material-symbols-outlined">check_circle</span>답변완료</span></a>
                            </td>
                            <td class="td_name">
                                <div class="bedge">
                                    어학
                                </div>
                            </td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">5</td>
                            <td class="best">454</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                5
                            </td>
                            <td class="td_subject">
                                <a>한국에서 개발자로 취업하려면 어떤 준비를 해야 하나요?</a>
                            </td>
                            <td class="td_name">
                                <div class="bedge">
                                    비자
                                </div>
                            </td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">5</td>
                            <td class="best">454</td>
                        </tr>
                    </tbody>
                </table>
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