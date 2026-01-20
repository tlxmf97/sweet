<?php
include_once('./_common.php');

define("_INDEX_", TRUE);

include_once(G5_THEME_MSHOP_PATH.'/shop.head.php');
?>

<script src="<?php echo G5_JS_URL; ?>/swipe.js"></script>
<script src="<?php echo G5_JS_URL; ?>/shop.mobile.main.js"></script>

<?php echo display_banner('메인', 'mainbanner.10.skin.php'); ?>
    
 <!-- 추천하는 시작 { -->
<section id="sw_sect" class="p100 plr20">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드에서<br/>추천하는 청첩장</h2>
		<ul class="item_list">
		<?php
			$reco = get_recommend_item();
			while($data = sql_fetch_array($reco)){
		?>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
				</div>
			</div>
			<div class="price_box">
				<p>M- invitation B</p>
				<span class="price">150,600원</span><span class="sale">30%</span><span class="unmea">(300ea)</span>
			</div>
		</li>
		<?php }?>
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img1.png" alt=""/></a>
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
<section id="sw_sect" class="plr20">
	<div class="cont_width">
		<h2 class="sw_title">사진으로 보는<br/>따끈한 소식</h2>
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

    <?php echo display_banner('왼쪽', 'boxbanner.skin.php'); ?>

<!-- 새로운 시작 { -->
<section id="sw_sect" class="p100 plr20">
	<div class="cont_width">
		<h2 class="sw_title">따끈따끈한<br/>새로운 청첩장</h2>
		<ul class="item_list">
		<li>
			<div class="img_box">
				<div class="img_item">
					<a href="/"><img src="/theme/cosmetic/img/item_img.png" alt=""/></a>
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
<section id="sw_sect" class="bg_f6 p100 pt_bg plr20">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드에서 사랑받는<br/>카드를 만나보세요</h2>
		<a class="more_text" href="">더보기+</a>
		<div class="love_wrap">
			<div class="box box01">
				<a href="/">
					<img src="/theme/cosmetic/img/imgbox_img.png" alt=""/>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>
			<div class="box box01">
				<a href="/">
					<img src="/theme/cosmetic/img/imgbox_s.png" alt=""/>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>
			<div class="box box01">
				<a href="/">
					<img src="/theme/cosmetic/img/imgbox_ss.png" alt=""/>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>
			<div class="box box01">
				<a href="/">
					<img src="/theme/cosmetic/img/imgbox_ss.png" alt=""/>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
<!-- } 소식 끝 -->
<!--리뷰 시작 { -->
<section id="sw_sect" class="p100 bg_pink plr20">
	<div class="cont_width">
		<h2 class="sw_title sw_title2">당신만을 위한 또 다른 혜택</h2>
		<div class="you_list_wrap">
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
	</div>
</section>
<!-- } 리뷰 끝 -->
<!--리뷰 시작 { -->
<section id="sw_sect" class="p100 plr20">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드의</br/>솔직한 리뷰</h2>
		<a class="more_text" href="">더보기+</a>
		<div class="review_wrap">
			<div class="review_item">
			<a href="/">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요 맘에 듭니다 맘에 듭니다 맘에 듭니다</h3>
					<p> 맘에 듭니다 맘에 듭니다 맘에 듭니다흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</a>
			</div>
			<div class="review_item">
			<a href="/">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요 맘에 듭니다 맘에 듭니다 맘에 듭니다</h3>
					<p> 맘에 듭니다 맘에 듭니다 맘에 듭니다흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</a>
			</div>
			<div class="review_item">
			<a href="/">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요 맘에 듭니다 맘에 듭니다 맘에 듭니다</h3>
					<p> 맘에 듭니다 맘에 듭니다 맘에 듭니다흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</a>
			</div>
		</div>
	</div>
</section>
<!-- } 리뷰 끝 -->


    

   

    
    
 
<?php
include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
?>