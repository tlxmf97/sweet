<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

$admin = get_admin("super");

// 사용자 화면 우측과 하단을 담당하는 페이지입니다.
// 우측, 하단 화면을 꾸미려면 이 파일을 수정합니다.
?>
    <?php include_once(G5_THEME_MSHOP_PATH.'/category.php'); // 분류 ?>
    <?php include_once(G5_THEME_MSHOP_PATH.'/myinfo.php'); // 분류 ?>
</div><!-- container End -->

<div id="ft">
    <div class="ft_payment bg_f6 p100 plr20">
		<div class="cont_wrap">
			<div class="ft_flex ft_contact">
				<p>CONTENT</p>
				<ul>
					<li><a href="">Instagram</a></li>
					<li><a href="">Tokopedia</a></li>
					<li><a href="">Shopee</a></li>
					<!--li><a href="">Whatsapp(Custom Order)</a></li-->
					<li><a href="">Customer Service</a></li>
				</ul>
			</div>
			
			<div class="ft_flex ft_metode">
				<p>METODE PEMBAYARAN</p>
				<img src="/theme/cosmetic/img/pay_img.png" alt=""/>
			</div>
			
			<div class="ft_flex ft_metode">
				<p>TERMS &#38; CONDITIONS</p>
				
			</div>
		</div>
    </div>

	
	<div class="ft_section">
		<div class="ft_front">
			<h1><a href="index.php"><img src="/theme/cosmetic/img/sweet_logo_ft.svg" alt="sweet_logo"/></a></h1>
			<ul class="front_info">
				<li>대표자 : 홍길동</li>
				<li>주소 : 서울특별시 종로구 돈화문로 5858</li>
				<li>사업자등록번호 : 000-00-00000</li>
				<li>통신판매업신고번호 : 제 0000- 0000 - 0000호</li>
				<li>쇼핑몰 고객센터 : 0000-0000</li>
				<li>팩스 : 00-000-0000</li>
				<li>E-Mail : weetcard@card.co.kr</li>
			</ul>
			<span>Copyright sweetcard.  All rights reserved.</span>
		</div>
		
		<div class="customer">
			<p class="title">고객센터</p>
			<p class="tel">0000-0000</p>
			<p class="text">쇼핑몰 고객센터 운영시간<br/>월-금 : 10:00~17:00(점심시간 12:00~13:00)</p>
		</div>
	</div>

    <div class="top_btn_wr">
        <button type="button" class="top_btn"><i class="fa fa-arrow-up"></i><span class="sound_only">TOP</span></button>
    </div>
</div>



<?php
include_once(G5_THEME_PATH.'/tail.sub.php');
?>
