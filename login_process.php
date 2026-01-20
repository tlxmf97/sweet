<?php
include_once("header.php");
include_once("../../config.php");
require_once($CFG->libdir . '/moodlelib.php');
require_once($CFG->libdir . '/authlib.php');

global $DB, $USER, $SESSION;

// 필수: POST 요청인지 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(new moodle_url('/local/frontpages/index.php'), get_string('error'), null, \core\output\notification::NOTIFY_ERROR);
    exit;
}

// CSRF 보호
require_sesskey();

// POST 값 받기
$username = required_param('username', PARAM_RAW_TRIMMED);
$password = required_param('password', PARAM_RAW_TRIMMED);

// 사용자 조회
$user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);

if (!$user) {
    // 존재하지 않는 사용자
    echo "<script>alert('아이디 혹은 비밀번호가 틀립니다.');history.back();</script>";
    exit;
}

$addition = $DB->get_record('local_user_addtional_info', ['userid' => $user->id]);

if ($addition) {
    // 로그인 실패 5회 이상인지 확인
    if ($addition->login_wrong_howmuch >= 5) {
        $timeSinceLastWrong = time() - (int)$addition->login_wrong_time;
        $waitTime = 300 - $timeSinceLastWrong; // 5분 = 300초

        if ($waitTime > 0) {
            // 아직 5분이 지나지 않음
            $minutes = floor($waitTime / 60);
            $seconds = $waitTime % 60;
            echo "<script>alert('5회 오류로 인해 {$minutes}분 {$seconds}초 동안 로그인이 금지됩니다.');history.back();</script>";
            exit;
        } else {
            // 5분이 지났으면 초기화
            $addition->login_wrong_howmuch = 0;
            $addition->login_wrong_time = 0;
            $DB->update_record('local_user_addtional_info', $addition);
        }
    }
}

// 비밀번호 검증
$auth_result = authenticate_user_login($username, $password, false);

if (!$auth_result) {
    // 비밀번호 오류 → local_user_addtional_info 업데이트

    $addition = $DB->get_record('local_user_addtional_info', ['userid' => $user->id]);

    if ($addition) {
        $addition->login_wrong_howmuch = $addition->login_wrong_howmuch + 1;
        $addition->login_wrong_time = time();
        $addition->timemodified = time();
        $DB->update_record('local_user_addtional_info', $addition);

        if ($addition->login_wrong_howmuch >= 5) {
            echo "<script>alert('5회 오류로 5분 동안 로그인이 금지됩니다.');history.back();</script>";
        } else {
            echo "<script>alert('비밀번호 오류 {$addition->login_wrong_howmuch}회입니다.');history.back();</script>";
        }
    } else {
        // 없으면 새 레코드 생성
        $record = new stdClass();
        $record->userid = $user->id;
        $record->login_wrong_howmuch = 1;
        $record->login_wrong_time = time();
        $record->language = 'ko';
        $record->last_ip = getremoteaddr();
        $record->timecreated = time();
        $record->timemodified = time();
        $record->timedeleted = 0;
        $DB->insert_record('local_user_addtional_info', $record);
		echo "<script>alert('비밀번호 오류 1회입니다.');history.back();</script>";
    }

    exit;
}

// 로그인 성공 시
complete_user_login($user);

// local_user_addtional_info 업데이트 (로그인 성공 시)
$addition = $DB->get_record('local_user_addtional_info', ['userid' => $user->id]);
if ($addition) {
    $addition->last_ip = getremoteaddr();
    $addition->login_wrong_howmuch = 0; // 로그인 성공 시 초기화
    $addition->timemodified = time();
    $DB->update_record('local_user_addtional_info', $addition);
} else {
    $record = new stdClass();
    $record->userid = $user->id;
    $record->login_wrong_howmuch = 0;
    $record->login_wrong_time = 0;
    $record->language = current_language();
    $record->last_ip = getremoteaddr();
    $record->timecreated = time();
    $record->timemodified = time();
    $record->timedeleted = 0;
    $DB->insert_record('local_user_addtional_info', $record);
}

// 로그인 후 이동
if( $user->middlename == 'student' ){
	redirect(new moodle_url('/local/kzstudent/index.php'));
}else if( $user->middlename == 'teacher' ){
	redirect(new moodle_url('/local/kzteacher/index.php'));
}else if( $user->middlename == 'company01' || $user->middlename == 'company10' || $user->middlename == 'company11' ){
	redirect(new moodle_url('/local/kzcompany/index.php'));
}
?>