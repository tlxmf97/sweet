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
			<?php
				$reco = get_recommend_item();
				while($data = sql_fetch_array($reco)){
			?>
			<li>
				<div class="img_box">
					<div class="img_item">
						<a href="/shop/item.php?it_id=<?php echo $data['it_id'];?>"><img src="/data/item/<?php echo $data['it_img1'];?>" alt=""/></a>
					</div>
					<div class="go_icons">
						<a href="/shop/item.php?it_id=<?php echo $data['it_id'];?>"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
						<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
						<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					</div>
				</div>
				<div class="price_box">
					<?php if($lang=='ko'){$after = "";}else{$after="_".$lang;}?>
					<p><?php echo $data['it_name'.$after];?></p>
					<span class="price"><?php echo number_format($data['it_price']);?>원</span><!--span class="sale">30%</span--><!--span class="unmea">(300ea)</span-->
				</div>
			</li>	
			<?php }?>
		</ul>
		<div class="mor_btn"><a class="more_btn" href="/shop/list_invitation.php?it_type2=1"></a></div>
	</div>
</section>
<!-- } 추천하는 끝 -->

<!--소식 시작 { -->
<section id="sw_sect" class="pb100">
	<div class="cont_width">
		<h2 class="sw_title"><?php echo $word[14];?></h2>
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
		<h2 class="sw_title"><?php echo $word[15];?></h2>
		<ul class="item_list">
			<?php
				$reco = get_new_item();
				while($data = sql_fetch_array($reco)){
			?>
			<li>
				<div class="img_box">
					<div class="img_item">
						<a href="/shop/item.php?it_id=<?php echo $data['it_id'];?>"><img src="/data/item/<?php echo $data['it_img1'];?>" alt=""/></a>
					</div>
					<div class="go_icons">
						<a href="/shop/item.php?it_id=<?php echo $data['it_id'];?>"><img src="/theme/cosmetic/img/more_btn.png" alt="more"/></a>
						<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
						<a href="/"><img src="/theme/cosmetic/img/cart_fff.png" alt="cart"/></a>
					</div>
				</div>
				<div class="price_box">
					<?php if($lang=='ko'){$after = "";}else{$after="_".$lang;}?>
					<p><?php echo $data['it_name'.$after];?></p>
					<span class="price"><?php echo number_format($data['it_price']);?>원</span><!--span class="sale">30%</span--><!--span class="unmea">(300ea)</span-->
				</div>
			</li>	
			<?php }?>
		</ul>
		<div class="mor_btn"><a class="more_btn" href="/shop/list_invitation.php?it_type3=1"></a></div>
	</div>
</section>
<!-- } 새로운 끝 -->

<!--소식 시작 { -->
<?php 
	$beloved = get_beloved_list();
?>
<section id="sw_sect" class="bg_f6 p100 pt_bg">
	<div class="cont_width">
		<h2 class="sw_title"><?php echo $word[16];?></h2>
		<a class="more_text" href="/">더보기+</a>
		<div class="love_wrap">
		<?php $i=1;?>
			<?php foreach($beloved as $bl){?>
			
			<div class="box box0<?php echo $i;?>">
				<a href="/">
					<?php if($i==1){?><div class="imgbox">
					<?php }else if($i==2){?><div class="item_box img">
					<?php }else if($i>2){?><div class="img"><?php }?>
						<img src="/data/beloved/<?php echo $bl['wr_id'];?>_h" alt=""/>
					<?php if($i>1){?>
					</div><?php }?>
					<?php if($i==2){?><div class="item_box info">
					<?php }else{?><div class="info"><?php }?>
							<p class="tit"><?php echo $bl['wr_subject'];?></p>
							<p class="<?php if($i>1){echo "font_cut ";}?>txt"><?php echo strip_tags($bl['wr_content']);?></p>
					<?php if($i==1){?></div><?php }?>
					</div>
				</a>
			</div>
			<?php $i++;}?>
			<!--div class="box box02">
				<a href="/">
					<div class="item_box img">
						<img src="/theme/cosmetic/img/imgbox_ss.png" alt=""/>
					</div>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="font_cut txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
					</div>
				</a>
			</div-->
		</div>
	</div>
</section>
<!-- } 소식 끝 -->
<!--혜택 시작 { -->
<?php 
	$benefit = get_benefit_list();
?>
<section id="sw_sect" class="p100 bg_pink">
	<div class="cont_width">
		<h2 class="sw_title sw_title2">당신만을 위한 또 다른 혜택</h2>
		<div class="you_list_wrap">
		<div class="you_list cusor_poin">
			<?php foreach($benefit as $bn){?>
			<div class="you_item">
				<div class="item_img">
					<img src="/data/benefit/<?php echo $bn['wr_id'];?>_h" alt=""/>
				</div>
				<p><?php echo $bn['wr_subject'];?></p>
			</div>
			<?php }?>
			<!--div class="you_item">
				<img src="/theme/cosmetic/img/you_img1.png" alt=""/>
				<p>M-invitation B</p>
			</div-->
		</div>
		</div>
	</div>
</section>
<!-- } 리뷰 끝 -->
<!--리뷰 시작 { -->
<?php 
	$review_list = get_review_list();
?>
<section id="sw_sect" class="p100">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드의 솔직한 리뷰</h2>
		<a class="more_text" href="/bbs/board.php?bo_table=review">더보기+</a>
		<div class="review_wrap">
			<?php foreach($review_list as $rl){?>
			<?php $img_src=get_review_image($rl['wr_id']);?>
			<div class="review_item" onclick="javascript:location.href='/bbs/board.php?bo_table=review&wr_id=<?php echo $rl['wr_id'];?>';">
				<div class="img_area">
					<img src="/data/file/review/<?php echo $img_src['bf_file'];?>" alt=""/>
				</div>
				<div class="review_text">
					<span><?php echo $rl['wr_name'];?></span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3><?php echo $rl['wr_subject'];?></h3>
					<p><?php echo strip_tags($rl['wr_content']);?></p>
				</div>
			</div>
			<?php }?>
			<!--div class="review_item">
				<div class="img_area">
					<img src="/theme/cosmetic/img/review_img.png" alt=""/>
				</div>
				<div class="review_text">
					<span>sweetc***</span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3>청첩장 실물을 보니까 너무 깔끔하고 예뻐요</h3>
					<p>흰색 깔끔한 청첩장은 이쁘긴 한데 기억에 오래남지 않아 독특한 걸 찾고 있었어요. 시댁에선 어른들 양복 주머니에...</p>
				</div>
			</div-->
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