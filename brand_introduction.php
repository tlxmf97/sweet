<?php
$menu = "brand_introduction";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/brand_introduction.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('브랜드 소개');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">

    <div class="sub_banner">
        <div class="text width">
            <span class="title_name">브랜드 소개</span>
            <h2>Kream Edu</h2>
            <p>당신의 한국, 당신의 꿈을 위해</p>
        </div>
    </div>

    <div class="section text_box ptb100">
        <div class="section_inner wid50">
            <h3 class="stitle"><span class="material-symbols-outlined gradi_col">group</span>모두가 함께하는, 모두를 위한 플랫폼</h3>
            <p>Kream Edu는 Korea + Dream이라는 이름 그대로, 한국에서 더 나은 미래를 꿈꾸는 모든 분들을 위해 만들어졌습니다. 이미 한국에서 일하고 계신 분도, 한국 취업을 준비 중인 분도, 서로 다른 출발점에서 시작하더라도 크림에듀는 각자가 목적지를 향한 최고의 루트를 찾도록 돕습니다.</p>

            <p class="sub_text">"국적이나 언어는 달라도 '함께 배우고 성장하고 싶다'는 마음은 같습니다. 저희는 그 꿈이 현실이 되도록 돕습니다."</p>

        </div>
    </div>

    <div class="section text_box sub_bg ptb100">
        <div class="section_inner width">
            <h3 class="stitle"><span class="material-symbols-outlined gradi_col">psychology</span>변화를 위한 배움</h3>
            <div class="boxs flx_cen">
                <div class="box">
                    <p class="icon">
                        <span class="material-symbols-outlined gradi_col">moving</span>
                    </p>
                    <h4>현직 실무자를 위한</h4>
                    <p class="text">더 넓은 커리어를 위한 자기계발 기회를 제공합니다. 여러분의 성장이 멈추지 않도록 항상 곁에서 돕습니다.</p>
                </div>
                <div class="box">
                    <p class="icon">
                        <span class="material-symbols-outlined gradi_col">language</span>
                    </p>
                    <h4>해외 구직자를 위한</h4>
                    <p class="text">한국 생활과 업무에 빠르게 적응할 수 있는 실질적인 학습 경험을 제공합니다. 더 나은 조직과 사회로 이어질 수 있도록 지원합니다.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section text_box ptb100">
        <div class="section_inner width">
            <h3 class="stitle"><span class="material-symbols-outlined gradi_col">potted_plant</span>저희가 지키는 가치</h3>
            <div class="boxs flx_cen">
                <div class="box">
                    <p class="icon">
                        <span class="material-symbols-outlined ggradi_col">moving</span>
                    </p>
                    <h4>포용과 접근성</h4>
                    <p class="text">배움에는 경계가 없어야 한다고 믿습니다.</p>
                    <p class="stext">Kream Edu는 언어와 환경의 차이가 장벽이 되지 않도록, 누구나 쉽게 배우고 성장할 수 있는 열린 학습 환경을 만들어갑니다.</p>
                </div>
                <div class="box">
                    <p class="icon">
                        <span class="material-symbols-outlined ggradi_col">language</span>
                    </p>
                    <h4>지속 가능한 성장</h4>
                    <p class="text">배움은 단발적인 성취로 끝나서는 안 됩니다.</p>
                    <p class="stext">여러분의 성장이 일회성이 아닌 지속 가능한 경험이 되도록, 더 오래, 더 깊이 자리 잡을 수 있는 학습 생태계를 고민합니다.</p>
                </div>
				<div class="box">
                    <p class="icon">
                        <span class="material-symbols-outlined ggradi_col">language</span>
                    </p>
                    <h4>연결과 협업</h4>
                    <p class="text">혼자보다 함께할 때 더 큰 가능성이 열립니다.</p>
                    <p class="stext">Kream Edu는 학습자, 강사, 그리고 기업이 서로 연결되고 함께 성장할 수 있는 지식의 커뮤니티를 만들어갑니다. 이곳에서 누군가는 배우고, 누군가는 가르치며, 모두가 함께 성장합니다.</p>
                </div>
            </div>
        </div>
    </div>
	
	<div class="section text_box main_col ptb100">
        <div class="section_inner width">
            <h3 class="stitle"><span class="material-symbols-outlined">potted_plant</span>저희의 약속</h3>
            <p>저희는 단순히 강의를 제공하는 플랫폼이 아닙니다.</p>
            <div class="boxs flx_cen">
                <div class="box">
                    <p class="text">더 넓은 커리어를 위한 자기계발 기회를 제공합니다. 여러분의 성장이 멈추지 않도록 항상 곁에서 돕습니다.</p>
                </div>
                <div class="box">
                    <p class="text">한국 생활과 업무에 빠르게 적응할 수 있는 실질적인 학습 경험을 제공합니다. 더 나은 조직과 사회로 이어질 수 있도록 지원합니다.</p>
                </div>
				<div class="box">
                    <p class="text">한국 생활과 업무에 빠르게 적응할 수 있는 실질적인 학습 경험을 제공합니다. 더 나은 조직과 사회로 이어질 수 있도록 지원합니다.</p>
                </div>
            </div>

            <div class="box one">
                <p>이윤보다 사람과 사회를 먼저 생각하며, 교육을 통해 더 나은 내일을 만드는 여정에 언제나 여러분과 함께합니다.</p>
            </div>
        </div>
    </div>
</div>

<?php
include_once("_footer.php");
?>