<?php
//$background = "background: #01A973"; 
//$color = "color:#01A973;";

$menu = "job_interview";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/job_interview.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('직무 인터뷰');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

직무 인터뷰<br>
<?php
include_once("_footer.php");
?>