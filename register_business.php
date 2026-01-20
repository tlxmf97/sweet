<?php
include_once("header.php");
?>
<div class="log_box register">
    <div class="inner scroll">
        <div class="form_box">
            <div class="logo_area">
                <h1>기업 회원가입</h1>
            </div>
            <div class="inputs_box">
                <div class="inp_box">
                    <label for="id">아이디 <span class="req">*</span></label>
                    <div class="inp row">
                        <input type="text" id="id" name="id" placeholder="4-20자 영문, 숫자 조합" require>
                        <input type="button" value="중복 확인">
                    </div>
                </div>

                <div class="twins">
                    <div class="inp_box">
                        <label for="password1">비밀번호 <span class="req">*</span></label>
                        <input type="password" id="password1" name="password1" placeholder="8자 이상 영문, 숫자, 특수문자 조합">
                    </div>
                    <div class="inp_box">
                        <label for="password2">비밀번호 확인<span class="req">*</span></label>
                        <input type="password" id="id" name="password2" placeholder="비밀번호를 다시 입력해주세요.">
                    </div>
                </div>

                <div class="inp_box">
                    <label for="company">기업명<span class="req">*</span></label>
                    <input type="text" id="company" name="company" placeholder="정식 회사명을 입력해주세요.">
                </div>

                <div class="inp_box">
                    <label for="email">사업자등록증 업로드</label>
                    <input type="file">
                    <p>PDF, JPG, PNG 파일 (최대 10MB)</p>
                </div>

                <div class="twins">
                    <div class="inp_box">
                        <label for="part_name">담당자 이름<span class="req">*</span></label>
                        <input type="text" id="part_name" name="part_name" placeholder="담당자 실명을 입력해주세요.">
                    </div>
                    <div class="inp_box">
                        <label for="part_tel">연락처<span class="req">*</span></label>
                        <input type="text" id="part_tel" name="part_tel" placeholder="연락처를 입력해주세요.">
                    </div>
                </div>

                <div class="inp_box">
                    <label for="email">이메일<span class="req">*</span></label>
                    <div class="inp row">
                        <input type="text" id="email" name="email" placeholder="이메일을 입력해주세요.">
                        <input type="button" value="인증">
                    </div>
                </div>

                <div class="inp_box">
                    <label for="addrees">주소<span class="req">*</span></label>
                    <div class="inp row">
                        <input type="text" id="addrees" name="addrees" placeholder="주소를 입력해주세요.">
                        <input type="button" value="검색">
                    </div>
                </div>
                
                <div class="inp_box">
                    <label for="part_name">상세 주소<span class="req">*</span></label>
                    <input type="text" id="part_name" name="part_name" placeholder="상세 주소를 입력해주세요.">
                </div>

                <div class="inp_box">
                    <label>가입 목적(복수 선택 가능)</label>
                    <div class="inp grid">
                        <div class="chk">
                            <input type="checkbox" id="join1" name="join_purpose" value="사내교육">
                            <label for="join1">사내교육</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join2" name="join_purpose" value="심포지엄 계획">
                            <label for="join2">심포지엄 계획</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join3" name="join_purpose" value="인재채용">
                            <label for="join3">인재채용</label>
                        </div>
                    </div>
                </div>

                <div class="twins">
                    <div class="inp_box">
                        <label for="industry">산업 분야</label>
                        <select id="industry">
                            <option value="" selected disabled>산업 분야를 선택해주세요</option>
                            <option value="sector">산업 분야</option>
                            <option value="sector">산업 분야</option>
                            <option value="sector">산업 분야</option>
                        </select>
                    </div>
                    <div class="inp_box">
                        <label for="business">기업 규모</label>
                        <select id="business">
                            <option value="" selected disabled>기업 규모를 선택해주세요</option>
                            <option value="scale">기업 규모</option>
                            <option value="scale">기업 규모</option>
                            <option value="scale">기업 규모</option>
                        </select>
                    </div>
                </div>
            
                <div class="inp_box">
                    <label for="edu">교육 담당 부서</label>
                    <input type="text" id="edu" name="edu" placeholder="예: 인사팀, HRD팀">
                </div>

                <div class="inp_box sym">
                    <label>심포지엄 개최 여부</label>
                    <div class="inp row">
                        <input type="checkbox" id="sympo" name="sympo">
                        <label for="sympo">심포지엄 또는 세미나 개최 계획이 있으신가요?</label>
                    </div>
                </div>

                <div class="inp_box">
                    <label for="free_input">기타</label>
                    <textarea id="free_input" name="free_input" placeholder="추가로 전달하고 싶은 내용이 있다면 자유롭게 작성해주세요"></textarea>
                </div>
                
            </div>

            <button class="submit sub" type="button">회원가입하기</button>
        </div>
    </div>
</div>
