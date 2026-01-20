<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

// 언어셋팅
if($_SESSION['lang']=='')
{
	$lang = "en";
}else{
	$lang = $_SESSION['lang'];
}


include_once(G5_PATH."/lang/".$lang.".php");

if(G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.head.php');
    return;
}

include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
include_once(G5_LIB_PATH.'/latest.lib.php');

set_cart_id(0);
$tmp_cart_id = get_session('ss_cart_id');
add_javascript('<script src="'.G5_JS_URL.'/jquery.bxslider.js"></script>', 0);

?>
<?php if (0){//$is_admin) {  ?>
<div class="hd-admin">
    <span><strong>관리자</strong>로 접속하셨습니다.</span>
    <a href="<?php echo G5_THEME_ADM_URL ?>" target="_blank">테마관리</a>
    <a href="<?php echo G5_ADMIN_URL ?>/shop_admin/" target="_blank">관리자</a>
</div>
<?php } ?>

<!-- 상단 시작 { -->
<div id="hd">
    <div id="skip_to_container"><a href="#container">본문 바로가기</a></div>
	<div id="top_wrapper">
		<h1 class="logo"><a href="/"><img src="/theme/cosmetic/img/sweet_logo.svg" alt="sweet_logo"/></a></h1>
		<ul class="trans_gnb">
			<li><a onclick="javascript:change_lang_event('en');" style="cursor:pointer;"><img src="/theme/cosmetic/img/usa_ic.png" alt="Usa"/></a></li>
			<li><a onclick="javascript:change_lang_event('in');" style="cursor:pointer;"><img src="/theme/cosmetic/img/indo_ic.png" alt="Indonesia"/></a></li>		
			<li><a onclick="javascript:change_lang_event('ko');" style="cursor:pointer;"><img src="/theme/cosmetic/img/korea_ic.png" alt="Korea"/></a></li>
		</ul>
		<ul class="top_gnbmenu">
		<?php if(empty($_SESSION['ss_mb_id'])){?>
			<li><a href="/bbs/login.php"><?php echo $word[1];?></a></li>
			<li><a href="/bbs/register.php"><?php echo $word[2];?></a></li>
		<?php }else{?>
			<!-------로그인상태 일 경우 (잘 부탁드려용 ~~~~)-->
			<li><a href="/bbs/logout.php"><?php echo $word[3];?></a></li>
			<li><a href="/shop/mypage.php"><?php echo $word[4];?></a></li>
		<?php }?>
		</ul>
	</div>
    <div id="hd_wrapper">
		<nav>
			<ul class="main_menu">
				<li><a href="/m_invitation.php"><?php echo $word[5];?></a></li>
				<li><a href="/shop/list_invitation.php?ca_id=20"><?php echo $word[6];?></a></li>
				<li><a href="/shop/list_invitation.php?ca_id=30"><?php echo $word[7];?></a></li>
				<li><a href="/bbs/board.php?bo_table=review"><?php echo $word[8];?></a></li>
				<li><a href="/shop/list.php?ca_id=50"><?php echo $word[9];?></a></li>
				<li><a href="/shop/list.php?ca_id=60"><?php echo $word[10];?></a></li>
			</ul>
			<ul class="gnb_menu" id="hd_tnb">
				<li>
					<button type="button" class="tnb_btn sch_btn"></button>
					<div id="hd_sch" class="tnb_con">
						<h2>쇼핑몰 검색</h2>
						<form name="frmsearch1" id="qk_search" action="<?php echo G5_SHOP_URL; ?>/search.php" onsubmit="return search_submit(this);">

						<label for="sch_str" class="sound_only">검색어<strong class="sound_only"> 필수</strong></label>
						<input type="text" name="q" value="<?php echo stripslashes(get_text(get_search_string($q))); ?>" id="sch_str" class="frm_input" required>
						<button type="submit" id="sch_submit"><i class="fa fa-search" aria-hidden="true"></i><span class="sound_only">검색</span></button>

						</form>
						<script>
						function search_submit(f) {
							if (f.q.value.length < 2) {
								alert("검색어는 두글자 이상 입력하십시오.");
								f.q.select();
								f.q.focus();
								return false;
							}
							return true;
						}
						</script>
						<?php
						$save_file = G5_DATA_PATH.'/cache/theme/cosmetic/keyword.php';
						if(is_file($save_file))
							include($save_file);

						if(!empty($keyword)) {
						?>
						<div id="ppl_word">
							<h4>인기검색어</h4>
							<ol class="slides">
							<?php
							$seq = 1;
							foreach($keyword as $word) {
							?>
								<li><span class="word-rank word-rank<?php echo $seq; ?>"><?php echo $seq; ?></span><a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode($word); ?>"><?php echo get_text($word); ?></a></li>
							<?php
								$seq++;
							}
							?>
							</ol>

						</div>
						<?php } ?>
						 <button type="button" class="btn_close"><i class="fa fa-times"></i><span class="sound_only">나의정보 닫기</span></button>
					</div>
				</li>
				<li>
					<button type="button" class="tnb_btn cart_btn"><span class="cart-num"> <?php echo get_cart_count($tmp_cart_id); ?></span></button>
					<?php include_once(G5_SHOP_SKIN_PATH.'/boxcart.skin.php'); // 장바구니 ?>
				</li>
				<!--메뉴아이콘 아깝당...li><button type="button" class="tnb_btn menu_btn"></li-->
			</ul>
		</nav>
    </div>
	<div class="menu_open none">
		<div class="menu_open_wrap">
			<ul>
				<li><a href="">M - Invitation</a>
					<ul class="submenu none">
						<li><a href="">wedding</a></li>
						<li><a href="">Event</a></li>
					</ul>
				</li>
				<li><a href="">Invitation</a>
					<ul class="submenu none">
						<li><a href="">Coming soon</a></li>
					</ul>
				</li>
				<li><a href="">Souvenir</a>
					<ul class="submenu none">
						<li><a href="">Coming soon</a></li>
					</ul>
				</li>
				<li><a href="">Review</a></li>
				<li><a href="">Event</a></li>
				<li><a href="">Contact Us</a></li>
			</ul>
		</div>
	</div>
</div><!----- id="hd"----->

<!--script>
$(window).scroll(function() {
  var header = $(document).scrollTop();
  var headerHeight = $("#hd").outerHeight();
  if (header > headerHeight) {
    $("body").addClass("fixed");
  } else {
    $("body").removeClass("fixed");
  }
});
</script-->
<script>
$("#hd_tnb .btn_close").click(function(e) {
     $(".tnb_con").hide();
});

$("#hd_tnb .tnb_btn:not(:only-child)").click(function(e) {
    $(this).siblings(".tnb_con").toggle();

    $(".tnb_con").not($(this).siblings()).hide();
    e.stopPropagation();

    $("#wrapper").on("click", function() {
        $(".tnb_con").hide();
    });
});

function change_lang_event(lang)
{
	$.ajax({
		url: "/bbs/ajax.change_lang_event.php",
		type: "POST",
		data: {
			"check_ajax": "sweetcard",
			"lang": lang
		},
		dataType: "json",
		async: false,
		cache: false,
		success: function(data, textStatus) {
			location.reload();
		}
	});
}
</script>


<div id="wrapper">

    <!-- 콘텐츠 시작 { -->
    <div id="container" class="container">
		<?php if($_GET['bo_table']=='review'){}else{?>
        <?php if (!defined("_INDEX_")) { ?><div id="wrapper_title"><?php echo $g5['title'] ?></div><?php } ?><?php } ?>
