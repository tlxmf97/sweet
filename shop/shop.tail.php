<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
    return;
}

$admin = get_admin("super");

// 사용자 화면 우측과 하단을 담당하는 페이지입니다.
// 우측, 하단 화면을 꾸미려면 이 파일을 수정합니다.

$que = " SELECT * from g5_footer_mng WHERE f_id=1";
$foo = sql_fetch($que);
?>

    </div>
    <!-- } 콘텐츠 끝 -->
  
        
<!-- 하단 시작 { -->
</div>


<div id="ft">
    <div class="ft_payment bg_f6 p100">
		<div class="cont_width cont_wrap">
			<div class="ft_flex ft_contact">
				<p>CONTENT</p>
				<ul>
					<li><a href="">Instagram</a></li>
					<li><a href="">Tokopedia</a></li>
					<li><a href="">Shopee</a></li>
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
				<?php if(!empty($foo['f_representative'])){?>
				<li>REPRESENTATIVE : <?php echo $foo['f_representative'];?></li>
				<?php }?>
				<?php if(!empty($foo['f_address'])){?>
				<li>ADDR : <?php echo $foo['f_address'];?></li>
				<?php }?>
				<?php if(!empty($foo['f_bussiness_number'])){?>
				<li>BUSINESS NUMBER : <?php echo $foo['f_bussiness_number'];?></li>
				<?php }?>
				<?php if(!empty($foo['f_tele_number'])){?>
				<li>TELECOMUNICATION : <?php echo $foo['f_tele_number'];?></li>
				<?php }?>
				<?php if(!empty($foo['f_cs_tel'])){?>
				<li>C/S CENTER : <?php echo $foo['f_cs_tel'];?></li>
				<?php }?>
				<?php if(!empty($foo['f_fax'])){?>
				<li>FAX : <?php echo $foo['f_fax'];?></li>
				<?php }?>
				<?php if(!empty($foo['f_email'])){?>
				<li>E-Mail : <?php echo $foo['f_email'];?></li>
				<?php }?>
			</ul>
			<span>Copyright sweetcard.  All rights reserved.</span>
		</div>
		
		<div class="customer">
			<p class="title">C/S CENTER</p>
			<p class="tel"><?php echo $foo['f_cs_tel'];?></p>
			<p class="text">OPENING HOURS<br/><?php echo $foo['f_open'];?></p>
		</div>
	</div>

    <div class="top_btn_wr">
        <button type="button" class="top_btn"><i class="fa fa-arrow-up"></i><span class="sound_only">TOP</span></button>
    </div>
</div>

<script>

$(function() {
    $(".top_btn").on("click", function() {
        $("html, body").animate({scrollTop:0}, '500');
        return false;
    });

});
</script>
<script src="<?php echo G5_JS_URL; ?>/sns.js"></script>
<!-- } 하단 끝 -->

<?php
include_once(G5_THEME_PATH.'/tail.sub.php');
?>
