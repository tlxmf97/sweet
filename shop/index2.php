<?php
include_once('./_common.php');

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/index.php');
    return;
}

define("_INDEX_", TRUE);

include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
?>
<!-- 테스트 배너 관련-->
<link rel="stylesheet" type="text/css" href="../css/demo.css" />
<link rel="stylesheet" type="text/css" href="../css/style2.css" />
<script type="text/javascript" src="/js/modernizr.custom.28468.js"></script>
<!-- 테스트 배너 관련-->

<!-- 메인이미지 시작 { -->
<?php //echo display_banner('메인', 'mainbanner.10.skin.php'); ?>
<div id="main_visual">
	<ul>
		<li class="visual_01">
			<div class="visual_inner">
				<div class="visual_text">
					<h2>내손에 감성 그대로<span>전하는 모바일 청첩장</apsn></h2>
					<p>인생에 한번 뿐인 소중한 날을 위해,<br/>정성이 담긴 모바일 청첩장을 만나보세요..</p>
					<a class="go_button">MORE</a>
				</div>
				<div class="visual_img">
					<img src="/theme/cosmetic/img/main_img.png" alt="메인이미지"/>
				</div>
			</div>
		</li>
	</ul>
</div>
<!-- } 메인이미지 끝 -->

<!-- 테스트 배너-->

<div id="da-slider" class="da-slider">
	<div class="da-slide">
		<h2>Easy management</h2>
		<p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
		<a href="#" class="da-link">Read more</a>
		<div class="da-img"><img src="images/2.png" alt="image01" /></div>
	</div>
	<div class="da-slide">
		<h2>Revolution</h2>
		<p>A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p>
		<a href="#" class="da-link">Read more</a>
		<div class="da-img"><img src="images/3.png" alt="image01" /></div>
	</div>
	<div class="da-slide">
		<h2>Warm welcome</h2>
		<p>When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove, the headline of Alphabet Village and the subline of her own road, the Line Lane.</p>
		<a href="#" class="da-link">Read more</a>
		<div class="da-img"><img src="images/1.png" alt="image01" /></div>
	</div>
	<div class="da-slide">
		<h2>Quality Control</h2>
		<p>Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name of Lorem Ipsum decided to leave for the far World of Grammar.</p>
		<a href="#" class="da-link">Read more</a>
		<div class="da-img"><img src="images/4.png" alt="image01" /></div>
	</div>
	<nav class="da-arrows">
		<span class="da-arrows-prev"></span>
		<span class="da-arrows-next"></span>
	</nav>
</div>

<script type="text/javascript" src="/js/jquery.cslider.js"></script>
<script type="text/javascript">
	$(function() {
	
		$('#da-slider').cslider({
			autoplay	: true,
			bgincrement	: 450
		});
	
	});
</script>	
<!-- 테스트 배너 끝-->

<!-- 추천하는 시작 { -->
<section id="sw_sect" class="best_item">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드에서 추천하는 청첩장</h2>
		<ul class="item_list">
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		<li>
			<a href="">
			<div class="img_box">
				<img src="/theme/cosmetic/img/item_img.png" alt=""/>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
			</a>
		</li>
		</ul>
		<div class="mor_btn"><a class="more_btn" href=""></a></div>
	</div>
</section>
<!-- } 추천하는 끝 -->


 <!-- 추천상품 시작 { -->
        <section class="sct_wrap">
            <h2><a href="<?php echo G5_SHOP_URL; ?>/listtype.php?type=2">추천상품</a></h2>
            <?php
            $list = new item_list();
            $list->set_type(2);
            $list->set_view('it_id', false);
            $list->set_view('it_name', true);
            $list->set_view('it_basic', true);
            $list->set_view('it_cust_price', true);
            $list->set_view('it_price', true);
            $list->set_view('it_icon', true);
            $list->set_view('sns', true);
            echo $list->run();
            ?>
        </section>
        <!-- } 추천상품 끝 -->


<section class="sct_wrap sct_best">
    <h2><a href="<?php echo G5_SHOP_URL; ?>/listtype.php?type=4">인기상품</a></h2>
    <?php
    $list = new item_list();
    $list->set_type(4);
    $list->set_view('it_id', false);
    $list->set_view('it_name', true);
    $list->set_view('it_basic', false);
    $list->set_view('it_cust_price', false);
    $list->set_view('it_price', true);
    $list->set_view('it_icon', false);
    $list->set_view('sns', false);
    echo $list->run();
    ?>
</section>




<?php echo display_banner( '왼쪽'); ?>

<?php if($default['de_type3_list_use']) { ?>
<!-- 최신상품 시작 { -->
<section class="sct_wrap">
    <h2><a href="<?php echo G5_SHOP_URL; ?>/listtype.php?type=3">최신상품</a></h2>
    <?php
    $list = new item_list();
    $list->set_type(3);
    $list->set_view('it_id', false);
    $list->set_view('it_name', true);
    $list->set_view('it_basic', true);
    $list->set_view('it_cust_price', true);
    $list->set_view('it_price', true);
    $list->set_view('it_icon', true);
    $list->set_view('sns', true);
    echo $list->run();
    ?>
</section>
<!-- } 최신상품 끝 -->
<?php } ?>


<div class="idx_prd_wr">
    <div class="idx_prd">

        <?php if($default['de_type1_list_use']) { ?>
        <!-- 히트상품 시작 { -->
        <section class="sct_wrap">
            <h2><a href="<?php echo G5_SHOP_URL; ?>/listtype.php?type=1">히트상품</a></h2>
            <?php
            $list = new item_list();
            $list->set_type(1);
            $list->set_view('it_img', true);
            $list->set_view('it_id', false);
            $list->set_view('it_name', true);
            $list->set_view('it_basic', true);
            $list->set_view('it_cust_price', true);
            $list->set_view('it_price', true);
            $list->set_view('it_icon', true);
            $list->set_view('sns', true);
            echo $list->run();
            ?>
        </section>
        <!-- } 히트상품 끝 -->
        <?php } ?>

        <?php if($default['de_type2_list_use']) { ?>
        <!-- 추천상품 시작 { -->
        <section class="sct_wrap">
            <h2><a href="<?php echo G5_SHOP_URL; ?>/listtype.php?type=2">추천상품</a></h2>
            <?php
            $list = new item_list();
            $list->set_type(2);
            $list->set_view('it_id', false);
            $list->set_view('it_name', true);
            $list->set_view('it_basic', true);
            $list->set_view('it_cust_price', true);
            $list->set_view('it_price', true);
            $list->set_view('it_icon', true);
            $list->set_view('sns', true);
            echo $list->run();
            ?>
        </section>
        <!-- } 추천상품 끝 -->
        <?php } ?>

        <?php if($default['de_type5_list_use']) { ?>
        <!-- 할인상품 시작 { -->
        <section class="sct_wrap">
            <h2><a href="<?php echo G5_SHOP_URL; ?>/listtype.php?type=5">할인상품</a></h2>
            <?php
            $list = new item_list();
            $list->set_type(5);
            $list->set_view('it_id', false);
            $list->set_view('it_name', true);
            $list->set_view('it_basic', true);
            $list->set_view('it_cust_price', true);
            $list->set_view('it_price', true);
            $list->set_view('it_icon', true);
            $list->set_view('sns', true);
            echo $list->run();
            ?>
        </section>
        <!-- } 할인상품 끝 -->
        <?php } ?>
    </div>
</div>

<?php include_once(G5_SHOP_SKIN_PATH.'/boxevent.skin.php'); // 이벤트 ?>

<script>
$("#container").removeClass("container").addClass("idx-container");
</script>

<?php
include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
?>