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
		<h2 class="sw_title"><?php echo $word[12];?></h2>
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
				</div>
				<div class="price_box">
					<?php if($lang=='ko'){$after = "";}else{$after="_".$lang;}?>
					<p><?php echo $data['it_name'.$after];?></p>
					<span class="price"><?php echo number_format($data['it_price']);?>원</span><!--span class="sale">30%</span><span class="unmea">(300ea)</span-->
				</div>
			</li>
			<?php }?>
		</ul>
		<div class="mor_btn"><a class="more_btn" href="/shop/list_invitation.php?it_type2=1"></a></div>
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
		<h2 class="sw_title"><?php echo $word[13];?></h2>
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
				</div>
				<div class="price_box">
					<?php if($lang=='ko'){$after = "";}else{$after="_".$lang;}?>
					<p><?php echo $data['it_name'.$after];?></p>
					<span class="price"><?php echo number_format($data['it_price']);?>원</span><!--span class="sale">30%</span><span class="unmea">(300ea)</span-->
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
<section id="sw_sect" class="bg_f6 p100 pt_bg plr20">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드에서 사랑받는<br/>카드를 만나보세요</h2>
		<a class="more_text" href="">더보기+</a>
		<div class="love_wrap">
			<?php foreach($beloved as $bl){?>
			<div class="box box01">
				<a href="/">
					<img src="/data/beloved/<?php echo $bl['wr_id'];?>_h" alt=""/>
					<div class="item_box info">
						<p class="tit"><?php echo $bl['wr_subject'];?></p>
						<p class="txt"><?php echo strip_tags($bl['wr_content']);?></p>
					</div>
				</a>
			</div>
			<?php }?>
			<!--div class="box box01">
				<a href="/">
					<img src="/theme/cosmetic/img/imgbox_s.png" alt=""/>
					<div class="item_box info">
						<p class="tit">꽃밭에서</p>
						<p class="txt">노란색 바탕에 꽃과 나비, 신랑신부 일러스트가 사랑스러운 청첩장입니다.</p>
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
<section id="sw_sect" class="p100 bg_pink plr20">
	<div class="cont_width">
		<h2 class="sw_title sw_title2">당신만을 위한 또 다른 혜택</h2>
		<div class="you_list_wrap">
		<div class="you_list">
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
<section id="sw_sect" class="p100 plr20">
	<div class="cont_width">
		<h2 class="sw_title">스윗카드의</br/>솔직한 리뷰</h2>
		<a class="more_text" href="/bbs/board.php?bo_table=review">더보기+</a>
		<div class="review_wrap">
			<?php foreach($review_list as $rl){?>
			<?php $img_src=get_review_image($rl['wr_id']);?>
			<div class="review_item">
			<a href="/bbs/board.php?bo_table=review&wr_id=<?php echo $rl['wr_id'];?>">
				<div class="img_area">
					<img src="/data/file/review/<?php echo $img_src['bf_file'];?>" alt=""/>
				</div>
				<div class="review_text">
					<span><?php echo $rl['wr_name'];?></span>
					<img src="/theme/cosmetic/img/review_core.png" alt=""/>
					<h3><?php echo $rl['wr_subject'];?></h3>
					<p> <?php echo strip_tags($rl['wr_content']);?></p>
				</div>
			</a>
			</div>
			<?php }?>
			<!--div class="review_item">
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
			</div-->
		</div>
	</div>
</section>
<!-- } 리뷰 끝 -->


    

   

    
    
 
<?php
include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
?>