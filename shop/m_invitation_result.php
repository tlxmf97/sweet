<?php
include_once('./_common.php');

if (0){//G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/index.php');
    return;
}
$link = $_GET['link'];

define("_INDEX_", TRUE);

include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
?>
<style>
#m_iframe:-webkit-scrollbar {
    display: none;
}
</style>
<!---------결과 페이지!!~-------->
<div id="shop_conta_iner">
	<div class="complete_wrap p200">
		<h2 class="complete_text">모바일 청첩장이<br/>성공적으로 생성되었습니다.</h2>
		<p class="url_info">URL : <span><a href="http://sweetcard.wpj.kr/<?php echo $link;?>"></a>http://sweetcard.wpj.kr/<?php echo $link;?></span></p><!--a class="copy">복사하기</a-->
	</div>
</div>

<?php
include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
?>
<script>
function buy_m_invitaion()
{
	location.href="/apply_invite.php";
}
</script>