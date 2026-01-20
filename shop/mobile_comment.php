<?php
	include_once('./_common.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,minimum-scale=1.0,user-scalable=0,target-densitydpi=medium-dpi">
	<script src="/js/jquery-1.8.3.min.js"></script>
	<link rel="stylesheet" type="text/css" href="/theme/cosmetic/css/mob_invite.css">
	<title>청첩장모바일</title>
</head>
<?php $wr_id = $_GET['wr_id'];?>
<?php 
	$query = "SELECT * from g5_wedding_comment where wr_id=".$wr_id;
	$resul = sql_query($query);
	
	$query_cnt = " SELECT count(*) as cnt from g5_wedding_comment where wr_id=".$wr_id;
	$resul_cnt = sql_fetch($query_cnt);

	$total_count = $resul_cnt['cnt'] + 0;
?>

<body>
			<section id="account_wrap">
				<div class="vi_bottom">
					<p class="m_gray" style="text-align:center">마음 담아 축하 메시지를 남겨주세요</p>
					<div class="form">
						<form action="/">
							<div class="group first">
								<div class="first_input">
									<input type="text" name="wc_name" id="wc_name" class="input" placeholder="이름">
									<input type="hidden" name="wr_id" id="wr_id" class="input" value="<?php echo $wr_id;?>">
								</div>
								<div class="last_input mr0">
									<input type="password" name="wc_pass" id="wc_pass" class="input" placeholder="비밀번호">
								</div>
							</div>
							<div class="group">
								<div>
									<textarea name="wc_content" id="wc_content" class="textarea"></textarea>
								</div>
							</div>
							<div class="buttons">
								<button type="button" class="btn submit" onclick="javascript:add_an_msg();">등록하기</button>
							</div>
						</form>
					</div>
				</div>
				<div class="comment">
					<?php if($total_count==0){?>
					<span class="message">메시지가 없습니다.</span>
					<?php }else{?>
					<ul class="comment-list">
						<?php foreach($resul as $c){?>
						<li class="list">
							<div class="tit">
								<span class="name"><?php echo $c['wc_name'];?></span>
								<span class="date"><?php echo $c['wc_wdate'];?></span>
							</div>
							<p class="txt">
								<?php echo $c['wc_content'];?>
							</p>
							<a href="javascript:void(0);" class="delete-btn" onclick="popOpen('0 1rem','messageDelete')">댓글삭제</a>
						</li>
						<?php }?>
						<!--li class="list">
							<div class="tit">
								<span class="name">이진아</span>
								<span class="date">2022.01.01.13:13:10</span>
							</div>
							<p class="txt">
								사진 너무 예쁘다! 행복하게 살아야해 :)
							</p>
							<a href="javascript:void(0);" class="delete-btn" onclick="popOpen('0 1rem','messageDelete')">댓글삭제</a>
						</li-->
					</ul>
					<div class="paging">
						<a href="javascript:;" class="prev" onclick="goPrePage();">&lt;</a>
						<a href="javascript:void(0);" class="on">1</a>
						<a href="javascript:void(0);">2</a>
						<a href="javascript:void(0);">3</a>
						<a href="javascript:void(0);">4</a>
						<a href="javascript:void(0);">5</a>
						<a href="javascript:;" class="next" onclick="goNextPage();">&gt;</a>
					</div>
					<?php }?>
				</div>
				<!--------------------->
				<div class="pop pw_pop">
					<div class="pop-inner">
						<h1 class="pop-head">비밀번호를 입력하세요.</h1>
						<input class="pop_pw_box" type="password" placeholder="*****" name="ct_password" id="ct_password">
						<p class="alert">비밀번호가 일치하지 않습니다.</p>
						<div class="two_btn">
							<a onclick="javascript:check_pass();" class="btn_st01" style="cursor:pointer;">확인</a><a onclick="javascript:$('.pw_pop').hide();" class="btn_st01" style="cursor:pointer;">취소</a>
						</div>
					</div>
				</div>
				<!--------------------->
			</div>
		</section>
</body>
</html>
<script>
function add_an_msg()
{
	var wc_name = $("#wc_name").val();
	if(wc_name==''){
		alert("작성자 성함을 입력해주세요");
		$("#wc_name").focus();
		return false;
	}

	var wc_pass = $("#wc_pass").val();
	if(wc_pass==''){
		alert("비밀번호를 입력해주세요");
		$("#wc_pass").focus();
		return false;
	}

	var wc_content = $("#wc_content").val();
	if(wc_content==''){
		alert("축하 메시지를 입력해주세요");
		$("#wc_content").focus();
		return false;
	}

	var wr_id = $("#wr_id").val();

	$.ajax({
		url: "/bbs/ajax.add_a_msg.php",
		type: "POST",
		data: {
			"check_ajax": "sweetcard",
			"wc_name" : wc_name,
			"wc_pass" : wc_pass,
			"wc_content" : wc_content,
			"wr_id" : wr_id
		},
		dataType: "json",
		success: function(data) {
			location.reload();
			//console.log(data);
		}
	});
}
</script>
