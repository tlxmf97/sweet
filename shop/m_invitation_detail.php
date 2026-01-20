<?php
include_once('./_common.php');

if (0){//G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/index.php');
    return;
}

define("_INDEX_", TRUE);

include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
?>
<style>
#m_iframe:-webkit-scrollbar {
    display: none;
}
</style>
<!---------디테일 페이지!!~-------->
<div id="shop_conta_iner">
	<div class="conta_iner_wrap p100">
		<div class="shop_left_box">
			<div class="invit_mob_area">
				<div class="bg_phone">
					<iframe src="/theme/cosmetic/mobile/mobile_invite.php?type=<?php echo $_GET['type'];?>" id="m_iframe">
					</iframe>
				</div>
			</div>
		</div>
		<div class="shop_right_box">
			<div class="invitation_info">
				<h2 class="sweet_title">웨딩트리</h2>
				<div class="sweet_info_box">
					<p class="shop_price">판매가격<span>25,000원</span></p>
					<p class="shop_price">무료쿠폰<span>종이청첩장 결제 및 초안확정 시 무료쿠폰 발급</p>
				</div>
				
				<div id="sweet_button">
					<?php if(empty($_SESSION['ss_mb_id'])){?>
					<button type="submit" onclick="javascript:goto_login_page();" value="바로구매" id="sit_btn_buy" class="btn_b02">구매하기</button>
					<?php }else{?>
					<button type="submit" onclick="javascript:buy_m_invitaion();" value="바로구매" id="sit_btn_buy" class="btn_b02">구매하기</button>
					<?php }?>
					<!--button class="cart_butt" type="submit" onclick="document.pressed=this.value;" value="장바구니" id="sit_btn_cart" class="btn_b01">장바구니</button-->
					<!--a href="javascript:item_wish(document.fitem, '1626006292');" id="sit_btn_wish" class="btn_b01"><i class="fa fa-heart-o" aria-hidden="true"></i><span class="sound_only">위시리스트</span></a-->
				</div>
				<div class="sweet_info_box border_tb">
					<p class="shop_price">제작방법<span>자동생성</span></p>
					<p class="shop_price">보관기간<span>자동 생성일부터 예식일 30일 후</p>
				</div>
				<div class="sweet_info_box">
					<p class="shop_price">QR코드</p>
					<p><img src="/theme/cosmetic/img/qr_img.png" alt=""/>
					<br/><span>QR코드로 모바일에서 직접 확인하세요</span>모바일 환경에서 가장 쾌적하게 보실 수 있습니다.
PC에서는 일부기능이 작동하지 않을 수 있습니다.</p>
				</div>
			</div>
		</div>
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
function goto_login_page()
{
	var x = confirm("로그인이 필요한 서비스입니다.\n\n로그인 페이지로 이동합니다.");

	if(x==false){
		return false;
	}

	location.href="/bbs/login.php";
}
</script>