<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가


include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
include_once(G5_LIB_PATH.'/latest.lib.php');

// 언어셋팅
if($_SESSION['lang']=='')
{
	$lang = "en";
}else{
	$lang = $_SESSION['lang'];
}

include_once(G5_PATH."/lang/".$lang.".php");

add_javascript('<script src="'.G5_THEME_JS_URL.'/jquery.sidr.min.js"></script>', 0);
add_javascript('<script src="'.G5_JS_URL.'/jquery.bxslider.js"></script>', 10);

?>

<header id="hd">
    <div id="skip_to_container"><a href="#container">본문 바로가기</a></div>
	<div id="top_wrapper">
		<h1 class="logo"><a href="/">
		<img src="/theme/cosmetic/img/sweet_logo.svg" alt="sweet_logo"/></a>
		</h1>
		
		<div id="hd_btn">
			<select class="lang" id="lang">				
				<option value="en" <?php if($lang=='en'){echo "selected";}?>>USA</option>
				<option value="in" <?php if($lang=='in'){echo "selected";}?>>IND</option>
				<option value="ko" <?php if($lang=='ko'){echo "selected";}?>>KOR</option>
			</select>
			<button type="button" id="btn_hdsch">
				<i class="fa fa-search" aria-hidden="true"></i>
				<span class="sound_only">검색</span>
			</button>
            <!--a href="<?php echo G5_SHOP_URL; ?>/cart.php" class="btn_cart">
				<i class="fa fa-shopping-cart" aria-hidden="true"></i>
				<span class="sound_only">장바구니</span>
				<span class="cart-count"><?php echo get_boxcart_datas_count(); ?></span>
			</a-->
            <button type="button" class="btn_my">
				<i class="fa fa-user" aria-hidden="true"></i>
				<span class="sound_only">마이페이지</span>
			</button>
        </div>
	</div>
	<div id="hd_wrapper">
		<div class="momenu_box">
			<ul class="main_menu">
				<li><a href="/m_invitation.php"><?php echo $word[5];?></a></li>
				<li><a href="/shop/list_invitation.php?ca_id=20"><?php echo $word[6];?></a></li>
				<li><a href="/shop/list_invitation.php?ca_id=30"><?php echo $word[7];?></a></li>
				<li><a href="/bbs/board.php?bo_table=review"><?php echo $word[8];?></a></li>
				<li><a href=""><?php echo $word[9];?></a></li>
				<li><a href=""><?php echo $word[10];?></a></li>
			</ul>
		</div>
	</div>
	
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
    <div class="hd_sch_wrap">
    <div id="hd_sch">
        <form name="frmsearch1" action="<?php echo G5_SHOP_URL; ?>/search.php" onsubmit="return search_submit(this);">
        <div class="sch_inner">
            <h2>쇼핑몰 검색</h2>
            <label for="sch_str" class="sound_only">상품명<strong class="sound_only"> 필수</strong></label>
            <input type="text" name="q" value="<?php echo stripslashes(get_text(get_search_string($q))); ?>" id="sch_str" required class="frm_input" placeholder="검색어를 입력해주세요">
            <button type="submit" value="검색" class="sch_submit"><i class="fa fa-search" aria-hidden="true"></i></button>
        </div>
        </form>

        <?php
        $save_file = G5_DATA_PATH.'/cache/theme/cosmetic/keyword.php';
        if(is_file($save_file))
            include($save_file);

        if(!empty($keyword)) {
        ?>
        <div id="ppl_word">
            <h4>인기검색어</h4>
            <ol>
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
        <button type="button" class="btn_close"><i class="fa fa-times"></i><span class="sound_only">닫기</span></button>

    </div>
	</div>
    <script>
    $( document ).ready( function() {
        var jbOffset = $( '#hd_wr' ).offset();
        $( window ).scroll( function() {
            if ( $( document ).scrollTop() > jbOffset.top ) {
                $( '#hd_wr' ).addClass( 'fixed' );
            }
            else {
                $( '#hd_wr' ).removeClass( 'fixed' );
            }
        });
    });

    $("#btn_hdcate").on("click", function() {
        $("#category").show();
    });

	$("#lang").change(function(){
		var lang = $(this).val();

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
	});

    $(".menu_close").on("click", function() {
        $(".menu").hide();
    });
     $(".cate_bg").on("click", function() {
        $(".menu").hide();
    });

    $("#btn_hdsch").on("click", function() {
        $("#hd_sch").show();
    })

    $("#hd_sch .btn_close").on("click", function() {
        $("#hd_sch").hide();
    })
    $(document).ready(function() {
      $('#btn_hdcate').sidr();
    });

    $(document).ready(function() {
      $('.btn_my').sidr({
           name: 'my_info',
           side: 'right'
      });
    });
   </script>
</header>

<div id="container">
    <?php if (!defined("_INDEX_")) { ?><h1 id="container_title"><?php echo $g5['title'] ?></h1><a href="javascript:history.back()" class="btn_back"><i class="fa fa-chevron-left" aria-hidden="true"></i><span class="sound_only">뒤로</span></a><?php } ?>
