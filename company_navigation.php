<?php
//$background = "background: #01A973"; 
//$color = "color:#01A973;";

$menu = "company_navigation";

require_once('../../config.php'); // Moodle 기본 설정 불러오기
global $PAGE, $OUTPUT;

$PAGE->set_url(new moodle_url('/local/frontpages/company_navigation.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('회사 탐색');
$PAGE->set_heading('Welcome to My Page');

include_once("_header.php");
?>

회사 탐색<br>
<?php
include_once("_footer.php");
?>