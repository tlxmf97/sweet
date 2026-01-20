<?php
include_once("header.php");
include_once("../../config.php");
$sesskey = sesskey();
?>
<div class="log_box">
    <div class="inner">
        <!--a href="#" class="back-link">← 홈으로 돌아가기</a-->
        <div class="logo_area">
            <h1><a href="/"><img src="img/logo_h.svg" alt="logo"></a></h1>
        </div>
        <div class="form_box">
			<form name="lform" id="lform" action="/local/frontpages/login_process.php" method="POST">
			    <input type="hidden" name="sesskey" value="<?php echo $sesskey; ?>">
				<div class="inputs_box">
					<div class="inp_box">
						<label for="id">아이디</label>
						<input type="text" id="username" name="username" placeholder="아이디를 입력하세요" required>
					</div>
					<div class="inp_box">
						<label for="password">비밀번호</label>
						<input type="password" id="password" name="password" placeholder="비밀번호를 입력하세요" required>
					</div>
				</div>
			</form>
            <button class="submit" type="button" onclick="validation_lform();">로그인</button>
            <div class="links">
                <a href="">아이디 찾기</a><a href="">비밀번호 찾기</a>
            </div>
            <button class="join" type="button" onclick="location.href='/local/frontpages/register.php'">회원가입</button>
            <span class="social_tit">또는 소셜 계정으로 로그인하기</span>
            <div class="social">
                <div class="item">
                    <img src="img/google_sc.svg" alt="Google"><span>Google</span> 
                </div>
                <div class="item">
                    <img src="img/apple_sc.svg" alt="Apple"><span>Apple</span> 
                </div>
                <div class="item">
                    <img src="img/naver_sc.svg" alt="Naver"><span>Naver</span> 
                </div>
                <div class="item">
                    <img src="img/kakao_sc.svg" alt="Kakao"><span>Kakao</span> 
                </div>
                <div class="item">
                    <img src="img/facebook_sc.svg" alt="Facebook"><span>Facebook</span> 
                </div>
                <div class="item">
                    <img src="img/zalo_sc.svg" alt="Zalo"><span>Zalo</span> 
                </div>
            </div>
        </div>
        <p class="stext">Kream Edu와 함께 새로운 배움을 시작하세요.</p>
    </div>
</div>
<?php
	include_once("footer.php"); 
?>
<script>
function validation_lform()
{ 
	var username = $("#username").val();

	if( username == '' ){
		alert("<?php echo $word['please_enter_username']; ?>");
		$("#username").focus();
		return false;
	}

	var password = $("#password").val();
	if( password == '' ){
		alert("<?php echo $word['please_enter_password']; ?>");
		$("#password").focus();
		return false;
	}

	$("#lform").submit();
}
</script>