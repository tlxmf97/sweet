<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,minimum-scale=1.0,user-scalable=0,target-densitydpi=medium-dpi">
	<script src="http://www.sweetcard.wpj.kr/js/jquery-1.8.3.min.js"></script>
	<link rel="stylesheet" type="text/css" href="/theme/cosmetic/css/mob_invite.css">
	<title>청첩장모바일</title>
</head>
<body>
			<section id="account_wrap">
				<div class="vi_bottom">
					<p class="m_gray">마음 담아 축하 메시지를 남겨주세요</p>
					<div class="form">
						<form action="/">
							<div class="group first">
								<div class="first_input">
									<input type="text" name="name" id="name" class="input" placeholder="이름">
								</div>
								<div class="last_input mr0">
									<input type="password" name="ipwd" id="ipwd" class="input" placeholder="비밀번호">
								</div>
							</div>
							<div class="group">
								<div>
									<textarea name="" id="" class="textarea"></textarea>
								</div>
							</div>
							<div class="buttons">
								<button type="button" class="btn submit">등록하기</button>
							</div>
						</form>
					</div>
				</div>
				<div class="comment">
					<ul class="comment-list">
						<li class="list">
							<div class="tit">
								<span class="name">홍진경</span>
								<span class="date">2022.01.01.13:13:10</span>
							</div>
							<p class="txt">
								결혼축하해~결혼식에서 보자!!ㅎㅎ
							</p>
							<a href="javascript:void(0);" class="delete-btn" onclick="popOpen('0 1rem','messageDelete')">댓글삭제</a>
						</li>
						<li class="list">
							<div class="tit">
								<span class="name">이진아</span>
								<span class="date">2022.01.01.13:13:10</span>
							</div>
							<p class="txt">
								사진 너무 예쁘다! 행복하게 살아야해 :)
							</p>
							<a href="javascript:void(0);" class="delete-btn" onclick="popOpen('0 1rem','messageDelete')">댓글삭제</a>
						</li>
						<li class="list">
							<div class="tit">
								<span class="name">이이경</span>
								<span class="date">2022.01.01.13:13:10</span>
							</div>
							<p class="txt">
								축의금은 미리 보내요^^
							</p>
							<a href="javascript:void(0);" class="delete-btn" onclick="popOpen('0 1rem','messageDelete')">댓글삭제</a>
						</li>
					</ul>
					<span class="message">메시지가 없습니다.</span>
					<div class="paging">
						<a href="javascript:;" class="prev" onclick="goPrePage();">&lt;</a>
						<a href="javascript:void(0);" class="on">1</a>
						<a href="javascript:void(0);">2</a>
						<a href="javascript:void(0);">3</a>
						<a href="javascript:void(0);">4</a>
						<a href="javascript:void(0);">5</a>
						<a href="javascript:;" class="next" onclick="goNextPage();">&gt;</a>
					</div>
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

