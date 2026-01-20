<?php
$menu = "service_introduction";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/service_introduction.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('서비스 소개');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

<div id="content">

    <div class="sub_banner">
        <div class="text width">
            <span class="title_name">주요기능</span>
            <h2>Service Guide</h2>
            <p>한국에서 배우고 성장하는 모든 사람들을 위한<br>7가지 핵심 서비스를 소개합니다</p>
        </div>
    </div>
    
    <div class="section imtex">
        <div class="list_box flx_cen width">
            <div class="box img">
                <img class="obj" src="img/imtex01.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>01. 안정적인 온라인 강의</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>전문 강사들이 제작한 고품질 강의 제공</li>
                        <li><span class="material-symbols-outlined">check_circle</span>Vimeo 기반 스트리밍으로 안정적이고 끊김 없는 영상 재생 지원</li>
                        <li><span class="material-symbols-outlined">check_circle</span>마이페이지에서 구매한 강의를 시청하고 학습 진도율을 실시간 확인 가능</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="list_box flx_cen width left">
            <div class="box img">
                <img class="obj" src="img/imtex02.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>02. 기업 맞춤형 교육 아카이브</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>외국인 근로자 교육을 위한 기업 전용 강의 업로드 지원</li>
                        <li><span class="material-symbols-outlined">check_circle</span>기업이 직접 사내 매뉴얼, 업무 가이드, 교육 자료를 무료로 공유 가능</li>
                        <li><span class="material-symbols-outlined">check_circle</span>학습 데이터 분석을 통해 기업 맞춤형 리포트 제공으로 교육 효과를 측정하고 개선할 수 있음</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="list_box flx_cen width">
            <div class="box img">
                <img class="obj" src="img/imtex03.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>03. 심포지엄 (Symposium)</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>기업 강사가 강의 업로드 시, 심포지엄 모드를 선택할 수 있음</li>
                        <li><span class="material-symbols-outlined">check_circle</span>강의가 단일 강좌가 아닌 하나의 행사로 묶여 업로드됨</li>
                        <li><span class="material-symbols-outlined">check_circle</span>업로드된 각 영상마다 강사명과 세션 설명을 개별 입력할 수 있음</li>
                        <li><span class="material-symbols-outlined">check_circle</span>플랫폼 화면이 행사형 인터페이스로 전환되어, 세션 일정과 내용을 직관적으로 탐색 가능</li>
                    </ul>

                    <p class="more_text">활용사례</p>
                    <div class="more_box">
                        <span>대기업 신입사원 교육 심포지엄</span>
                        <span>다국적 팀 협업 워크숍</span>
                        <span>업계별 전문 컨퍼런스 및 웨비나</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="list_box flx_cen width left">
            <div class="box img">
                <img class="obj" src="img/imtex04.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>04. AI 기반 맞춤 학습 지원</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>Moodle AI를 활용한 맞춤형 강의 추천</li>
                        <li><span class="material-symbols-outlined">check_circle</span>학습자의 시청 이력과 학습 패턴을 분석해 최적의 학습 경로 제공</li>
                        <li><span class="material-symbols-outlined">check_circle</span>강사에게는 AI 마케팅 인사이트로 업로드 시간, 강의 길이, 타겟 분석 등 전략적 가이드 제공</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="list_box flx_cen width">
            <div class="box img">
                <img class="obj" src="img/imtex05.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>05. 스터디룸 (Study Room)</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>같은 직종이나 같은 회사 취업을 목표로 하는 학습자들이 자발적으로 그룹 생성 가능</li>
                        <li><span class="material-symbols-outlined">check_circle</span>그룹 내 자료 공유, 실시간 채팅, 주간 출석 체크로 학습 몰입도를 강화</li>
                        <li><span class="material-symbols-outlined">check_circle</span>출석률 관리 및 페널티 시스템으로 집중도 높은 학습 커뮤니티 유지</li>
                    </ul>
                </div>
            </div>
        </div>
		
        <div class="list_box flx_cen width left">
            <div class="box img">
                <img class="obj" src="img/imtex06.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>06. 멘토-멘티 프로그램</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>학습자가 멘토링을 신청하면 멘토와 1:1 매칭</li>
                        <li><span class="material-symbols-outlined">check_circle</span>게시판을 통해 멘토링 예약 및 일정 관리</li>
                        <li><span class="material-symbols-outlined">check_circle</span>과제·학습 피드백 공유</li>
                        <li><span class="material-symbols-outlined">check_circle</span>커리어 상담 진행</li>
                        <li><span class="material-symbols-outlined">check_circle</span>학습자의 목표 달성을 돕는 맞춤형 성장 지원 제공</li>
                    </ul>
                </div>
            </div>
        </div>

		<div class="list_box flx_cen width">
            <div class="box img">
                <img class="obj" src="img/imtex07.jpg" alt=""/>
            </div>
            <div class="box text">
                <span class="material-symbols-outlined  ">motion_play</span>
                <h2>07. 이력서 작성 및 제출</h2>
                <div class="tx_box">
                    <p>주요특징</p>
                    
                    <ul class="chk_ic">
                        <li><span class="material-symbols-outlined">check_circle</span>플랫폼 내 제공되는 템플릿을 활용해 원하는 직종·기업에 맞춰 이력서를 체계적으로 작성</li>
                        <li><span class="material-symbols-outlined">check_circle</span>Kream Edu에서 수강한 강의 이력과 학습 성취도가 자동으로 이력서에 포함</li>
                        <li><span class="material-symbols-outlined">check_circle</span>작성된 이력서는 Kream Edu 관리팀의 검토와 보증을 거친 후 협력 인력사무소로 전달</li>
                        <li><span class="material-symbols-outlined">check_circle</span>보증 이력서를 기반으로 면접 기회 제공 및 취업 연계까지 이어집니다.</li>
                    </ul>

                    <p class="more_text">핵심 포인트</p>
                    <div class="more_box">
                        <span>해외 구직자는 한국 취업 시장에 맞는 표준화된 이력서를 손쉽게 준비</span>
                        <span>현직 실무자 또한 커리어 전환을 위해 전문적인 피드백을 받을 수 있는 이력서 작성 경험</span>
                        <span>강의 수강 이력을 바탕으로 전문성과 신뢰도를 강화해 더 많은 취업 기회로 연결</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="about_bottom gradi_col ptb100">
            <div class="text width">
                <span>지금 시작하세요</span>
                <p>Kream Edu의 7가지 핵심 기능으로
더욱 효과적인 학습과 취업 지원을 경험해보세요</p>
                <button type="button">무료 체험하기</button>
            </div>
        </div>

    </div>

    
    
    

</div>

<?php
include_once("_footer.php");
?>