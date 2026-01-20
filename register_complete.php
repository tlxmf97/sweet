<?php
//$background = "background: #01A973"; 
//$color = "color:#01A973;";

$menu = "register_complete";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/register_complete.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('회원가입 완료');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

회원가입 완료<br>
<?php
include_once("_footer.php");
?>