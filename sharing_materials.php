<?php
$menu = "sharing_materials";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/sharing_materials.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('자료 공유');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">
    <div class="sub_banner main_col">
        <div class="text width">
            <span class="title_name">자료공유</span>
            <h2>Resource Sharing</h2>
            <p>Kream Edu에서 유용한<br>학습자료를 공유해보세요.</p>
        </div>
    </div>
    
    <div class="section board_box">
        <div class="board_box_inner width ptb100">
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">제목</th>
                            <th scope="col">작성자</th>
                            <th scope="col">작성일자</th>
                            <th scope="col">조회수</th>
                            <th scope="col">좋아요</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                <div class="bedge">
                                    공지
                                </div>
                            </td>
                            <td class="td_subject">
                                <a>[공지] 커뮤니티 이용 규칙 안내 <span class="comment">[35]</span></a>
                            </td>
                            <td class="td_name">관리자</td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">1,254</td>
                            <td class="best">54</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                4
                            </td>
                            <td class="td_subject">
                                <a>[공지] 커뮤니티 이용 규칙 안내 <span class="comment">[35]</span></a>
                            </td>
                            <td class="td_name">관리자</td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">1,254</td>
                            <td class="best">54</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                3
                            </td>
                            <td class="td_subject">
                                <a>[공지] 커뮤니티 이용 규칙 안내 <span class="comment">[35]</span></a>
                            </td>
                            <td class="td_name">관리자</td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">1,254</td>
                            <td class="best">54</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                2
                            </td>
                            <td class="td_subject">
                                <a>[공지] 커뮤니티 이용 규칙 안내 <span class="comment">[35]</span></a>
                            </td>
                            <td class="td_name">관리자</td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">1,254</td>
                            <td class="best">54</td>
                        </tr>
                        <tr onclick="location.href='/local/frontpages/free_view.php';" style="cursor:pointer;">
                            <td class="td_num">
                                1
                            </td>
                            <td class="td_subject">
                                <a>[공지] 커뮤니티 이용 규칙 안내 <span class="comment">[35]</span></a>
                            </td>
                            <td class="td_name">관리자</td>
                            <td class="td_datetime">2025-03-24</td>
                            <td class="view">1,254</td>
                            <td class="best">54</td>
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