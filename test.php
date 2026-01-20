<?php
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/my/lib.php');

redirect_if_major_upgrade_required();

// TODO Add sesskey check to edit
$edit   = optional_param('edit', null, PARAM_BOOL);    // Turn editing on and off
$reset  = optional_param('reset', null, PARAM_BOOL);

require_login();


$strmymoodle = get_string('myhome');

$userid = $USER->id;  // Owner of the page
$context = context_user::instance($USER->id);
$PAGE->set_blocks_editing_capability('moodle/my:manageblocks');
$pagetitle = $strmymoodle;

// Get the My Moodle page info.  Should always return something unless the database is broken.
if (!$currentpage = my_get_page($userid, MY_PAGE_PRIVATE)) {
    throw new \moodle_exception('mymoodlesetup');
}

// Start setting up the page
$params = array();
$PAGE->set_context($context);
$PAGE->set_url('/my/index.php', $params);
$PAGE->set_pagelayout('default');
$PAGE->set_docs_path('dashboard');
$PAGE->add_body_class('limitedwidth');
$PAGE->set_pagetype('my-index');
$PAGE->blocks->add_region('content');
$PAGE->set_subpage($currentpage->id);
$PAGE->set_title($pagetitle);
$PAGE->set_heading($pagetitle);

echo $OUTPUT->header();
?>
	<section id="container">
        <!-- CONTENTS -->
        <section id="contents">

            <hgroup id="navi_box" class="clearfix">
                <h2>강의관리</h2>
                <p>
                    <a href="#">HOME</a>
                    <span>강의관리</span>
                </p>
            </hgroup>
			<div class="course-management-container">
				<div class="course-card">
					<div class="courseheader">
						<img src="/images/course_thumb_01.jpg" alt="강의 썸네일" class="course-thumbnail">
						<div class="course-info">
							<h2 class="course-title">자바스크립트의 이해와 실전 활용</h2>
							<span class="course-price">₩ 199,000</span>
							<div class="course-stats">
								<span>Q&A: <strong>12</strong>건</span>
								<span>수강 완료: <strong>1,200</strong>명</span>
								<span>교안: <strong class="status-yes">제공</strong></span>
							</div>
						</div>
						
						<div class="course-actions">
							<button class="btn btn-primary">+ 회차 추가</button>
							<button class="btn btn-secondary">편집</button>
							<button class="btn btn-danger">삭제</button>
						</div>
					</div>

					<div class="episode-list">
						<div class="episode-item">
							<img src="/images/ep_thumb_01.jpg" alt="회차 썸네일" class="episode-thumbnail">
							<div class="episode-info">
								<p class="episode-title">1회차: 기본 문법 및 변수 이해</p>
								<div class="episode-stats-detail">
									<span>QnA 제출: <strong>12</strong></span>
									<span>수강완료: <strong>95%</strong> (1,140명)</span>
									<span>교안: <strong class="status-yes">O</strong></span>
								</div>
							</div>
							<div class="episode-actions">
								<button class="btn btn-sm btn-icon"><i class="ri-edit-line"></i> 편집</button>
								<button class="btn btn-sm btn-icon btn-danger-sm"><i class="ri-delete-bin-line"></i> 삭제</button>
							</div>
						</div>
						<div class="episode-item">
							</div>
					</div>
				</div>
			
			</div>
		</section>
	</section>
	<style>
	/* 기본 레이아웃 스타일 */
.course-management-container {
    padding: 20px;
    background-color: #f4f7f9; /* 배경에 은은한 색상을 주어 세련된 느낌 */
}

/* 강의 카드 스타일 */
.course-card {
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); /* 은은한 그림자로 입체감 부여 */
    margin-bottom: 30px;
    overflow: hidden;
}

/* 강의 헤더 (제목, 썸네일, 액션 버튼 포함) */
.courseheader {
    display: flex;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
    gap: 20px;
}

.course-thumbnail {
    width: 100px;
    height: 60px;
    border-radius: 6px;
    object-fit: cover;
}

.course-info {
    flex-grow: 1; /* 남은 공간을 모두 차지 */
}

.course-title {
    font-size: 1.5rem;
    margin: 0 0 5px 0;
    color: #333;
}

.course-price {
    font-size: 1.2rem;
    font-weight: bold;
    color: #17a2b8; /* 강조 색상 */
    display: block;
    margin-bottom: 10px;
}

.course-stats span {
    font-size: 0.9rem;
    color: #6c757d;
    margin-right: 15px;
}

/* 강의 액션 버튼 그룹 */
.course-actions {
    display: flex;
    gap: 10px;
}

/* 버튼 기본 스타일 */
.btn {
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: background-color 0.2s;
}

.btn-primary { /* 회차 추가 */
    background-color: #007bff;
    color: white;
}

.btn-secondary { /* 편집 */
    background-color: #f0f0f0;
    color: #333;
}

.btn-danger { /* 삭제 */
    background-color: #dc3545;
    color: white;
}

/* --- 회차 목록 스타일 --- */
.episode-list {
    padding: 0 20px 20px 20px;
}

.episode-item {
    display: flex;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px dashed #eee;
}

.episode-item:last-child {
    border-bottom: none; /* 마지막 회차는 구분선 제거 */
}

.episode-thumbnail {
    width: 80px;
    height: 45px;
    border-radius: 4px;
    object-fit: cover;
    margin-right: 15px;
}

.episode-info {
    flex-grow: 1;
}

.episode-title {
    font-weight: 600;
    margin: 0 0 5px 0;
    color: #495057;
}

.episode-stats-detail span {
    font-size: 0.8rem;
    color: #888;
    margin-right: 10px;
}

.episode-actions {
    /* 회차 액션은 간결하게 표시 */
    display: flex;
    gap: 8px;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 0.85rem;
}

.btn-icon {
    background: none;
    color: #007bff;
    border: 1px solid #007bff;
}

.btn-danger-sm {
    color: #dc3545;
    border-color: #dc3545;
}
</style>
<?php

echo $OUTPUT->footer();

// Trigger dashboard has been viewed event.
$eventparams = array('context' => $context);
$event = \core\event\dashboard_viewed::create($eventparams);
$event->trigger();
?>