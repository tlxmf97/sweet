<?php
include_once('./_common.php');

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/index.php');
    return;
}

define("_INDEX_", TRUE);

include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
?>

<!-- 메인이미지 시작 { -->
<?php echo display_banner('메인', 'mainbanner.10.skin.php'); ?>
<div id="main_visual" class="none">
	<ul>
		<li class="visual_01">
			<div class="visual_inner">
				<div class="visual_text">
					<h2>내손에 감성 그대로<span>전하는 모바일 청첩장</span></h2>
					<p>인생에 한번 뿐인 소중한 날을 위해,<br/>정성이 담긴 모바일 청첩장을 만나보세요.</p>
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

<!-- 추천하는 시작 { -->
<section id="sw_sect" class="p100">
	<div class="cont_width">
		<h2 class="sw_title"><?php echo $word[11];?></h2>
		<ul class="item_list">
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img2.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img2.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img2.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		</ul>
		<div class="mor_btn"><a class="more_btn" href=""></a></div>
	</div>
</section>
<!-- } 추천하는 끝 -->

<!--소식 시작 { -->
<section id="sw_sect" class="pb100">
	<div class="cont_width">
		<h2 class="sw_title">사진으로 보는 따끈한 소식</h2>
	</div>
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
<!-- } 소식 끝 -->

<?php echo display_banner( '왼쪽'); ?>

<!-- 새로운 시작 { -->
<section id="sw_sect" class="p100">
	<div class="cont_width">
		<h2 class="sw_title">따끈따끈한 새로운 청첩장</h2>
		<ul class="item_list">
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img2.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img2.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img2.png" alt=""/></a>
				</div>
				<div class="go_icons">
					<a href="/"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		</ul>
		<div class="mor_btn"><a class="more_btn" href=""></a></div>
	</div>
</section>
<!-- } 새로운 끝 -->

<!--소식 시작 { -->
<section id="sw_sect" class="bg_f6 p100 pt_bg">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드에서 사랑받는 카드를 만나보세요</h2>
		<a class="more_text" href="">더보기+</a>
		<div class="love_wrap">
			<div class="box box01">
				<a href="/">
					<div class="imgbox">
						<img src="/theme/cosmetic/img/imgbox_img.png" alt=""/>
						<div class="info">
							<p class="tit">꽃밭에서</p>
							<p class="txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
						</div>
					</div>
				</a>
			</div>
			<div class="box box02">
				<a href="/">
					<div class="item_box img">
						<img src="/theme/cosmetic/img/imgbox_ss.png" alt=""/>
					</div>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="font_cut txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>	
			<div class="box box03">
				<a href="/">
					<div class="img">
						<img src="/theme/cosmetic/img/imgbox_ss.png" alt=""/>
					</div>
					<div class="info">
						<p class="tit">꽃밭에서</p>
						<p class="font_cut txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>	
			<div class="box box04">
				<a href="/">
					<div class="img">
						<img src="/theme/cosmetic/img/imgbox_s.png" alt=""/>
					</div>
					<div class="info">
						<p class="tit">꽃밭에서</p>
						<p class="font_cut txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>	
		</div>
	</div>
</section>
<!-- } 소식 끝 -->
<!--리뷰 시작 { -->
<section id="sw_sect" class="p100 bg_pink">
	<div class="cont_width">
		<h2 class="sw_title sw_title2">당신만을 위한 또 다른 혜택</h2>
		<div class="you_list">
			<div class="you_item">
				<img src="/theme/cosmetic/img/you_img.png" alt=""/>
				<p>M-invitation B</p>
			</div>
			<div class="you_item">
				<img src="/theme/cosmetic/img/you_img1.png" alt=""/>
				<p>M-invitation B</p>
			</div>
			<div class="you_item">
				<img src="/theme/cosmetic/img/you_img.png" alt=""/>
				<p>M-invitation B</p>
			</div>
			<div class="you_item">
				<img src="/theme/cosmetic/img/you_img1.png" alt=""/>
				<p>M-invitation B</p>
			</div>
			<div class="you_item">
				<img src="/theme/cosmetic/img/you_img.png" alt=""/>
				<p>M-invitation B</p>
			</div>
		</div>
	</div>
</section>
<!-- } 리뷰 끝 -->
<!--리뷰 시작 { -->
<section id="sw_sect" class="p100">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드의 솔직한 리뷰</h2>
		<a class="more_text" href="">더보기+</a>
		<div class="review_wrap">
			<div class="review_item">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요</h3>
					<p>흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</div>
			<div class="review_item">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요</h3>
					<p>흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</div>
			<div class="review_item">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요</h3>
					<p>흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- } 리뷰 끝 -->



<?php include_once(G5_SHOP_SKIN_PATH.'/boxevent.skin.php'); // 이벤트 ?>

<script>
$("#container").removeClass("container").addClass("idx-container");
</script>

<?php
include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
?>