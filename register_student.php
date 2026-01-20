<?php
include_once("header.php");
?>
<div class="log_box register">
    <div class="inner scroll">
        <div class="form_box">
            <div class="logo_area">
                <h1>학생 회원가입</h1>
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
                        <label for="password2">비밀번호 확인 <span class="req">*</span></label>
                        <input type="password" id="id" name="password2" placeholder="비밀번호를 다시 입력해주세요.">
                    </div>
                </div>

                <div class="twins">
                    <div class="inp_box">
                        <label for="name">이름 <span class="req">*</span></label>
                        <input type="text" id="name" name="name" placeholder="실명을 입력해주세요.">
                    </div>
                    <div class="inp_box">
                        <label for="tel">연락처 <span class="req">*</span></label>
                        <input type="text" id="tel" name="tel" placeholder="연락처를 입력해주세요.">
                    </div>
                </div>
                <div class="twins">
                    <div class="inp_box">
                        <label for="email">이메일 <span class="req">*</span></label>
                        <div class="inp row">
                            <input type="text" id="email" name="email" placeholder="이메일을 입력해주세요.">
                            <input type="button" value="인증">
                        </div>
                    </div>
                    <div class="inp_box">
                        <label for="nationality">국적</label>
                        <select id="nationality">
                            <option value="" selected disabled>국적을 선택해주세요</option>
                            <option value="korea">대한민국</option>
                            <option value="usa">미국</option>
                            <option value="japan">일본</option>
                        </select>
                    </div>
                </div>
                
                <div class="twins">
                    <div class="inp_box">
                        <label for="level">언어 수준</label>
                        <select id="level">
                            <option value="" selected disabled>한국어 능력을 선택해주세요</option>
                            <option value="basic">기초</option>
                            <option value="intermediate">중급</option>
                            <option value="advanced">고급</option>
                        </select>
                    </div>
                    <div class="inp_box">
                        <label for="name">추천인 코드(선택)</label>
                        <input type="text" id="id" name="name" placeholder="추천인 코드를 입력해주세요.">
                    </div>
                </div>

                <div class="inp_box">
                    <label>가입 목적(복수 선택 가능)</label>
                    <div class="inp grid">
                        <div class="chk">
                            <input type="checkbox" id="join1" name="join_purpose" value="구직">
                            <label for="join1">구직</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join2" name="join_purpose" value="취미">
                            <label for="join2">취미</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join3" name="join_purpose" value="자기계발">
                            <label for="join3">자기계발</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join4" name="join_purpose" value="한국생활 적응">
                            <label for="join4">한국생활 적응</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join5" name="join_purpose" value="자격증 취득">
                            <label for="join5">자격증 취득</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="join6" name="join_purpose" value="기타">
                            <label for="join6">기타</label>
                        </div>
                    </div>
                </div>

                <div class="inp_box">
                    <label>관심 직종(복수 선택 가능)</label>
                    <div class="inp grid">
                        <div class="chk">
                            <input type="checkbox" id="job1" name="interest_job" value="IT/개발">
                            <label for="job1">IT/개발</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job2" name="interest_job" value="디자인">
                            <label for="job2">디자인</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job3" name="interest_job" value="마케팅">
                            <label for="job3">마케팅</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job4" name="interest_job" value="영업">
                            <label for="job4">영업</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job5" name="interest_job" value="제조/생산">
                            <label for="job5">제조/생산</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job6" name="interest_job" value="서비스업">
                            <label for="job6">서비스업</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job7" name="interest_job" value="교육">
                            <label for="job7">교육</label>
                        </div>
                        <div class="chk">
                            <input type="checkbox" id="job8" name="interest_job" value="기타">
                            <label for="job8">기타</label>
                        </div>
                    </div>
                </div>


                <div class="inp_box">
                    <label for="hope_region">희망 근무 지역</label>
                    <input type="text" id="hope_region" name="hope_region" placeholder="ex) 서울 강서구">
                </div>
                <div class="inp_box">
                    <label for="free_input">기타(자유입력)</label>
                    <textarea id="free_input" name="free_input" placeholder="추가로 전달하고 싶은 내용이 있다면 자유롭게 작성해주세요"></textarea>
                </div>
                <div class="inp_box">
                    <label for="agree_chk">약관 동의</label>
                    <div class="agree">
                        <ul>
                            <li class="flx_cen">
                                <input type="checkbox" id="chk1" name="agree">
                                <div>
                                    <label for="chk1">이용약관 동의 <span class="req">*</span></label>
                                    <p>Kream Edu 서비스 이용약관에 동의합니다.</p>
                                </div>
                            </li>
                            <li class="flx_cen">
                                <input type="checkbox" id="chk2" name="agree">
                                <div>
                                    <label for="chk2">개인정보 처리방침 동의 <span class="req">*</span></label>
                                    <p>개인정보 수집 및 이용에 동의합니다.</p>
                                </div>
                            </li>
                            <li class="flx_cen">
                                <input type="checkbox" id="chk3" name="agree">
                                <div>
                                    <label for="chk3">마케팅 수신 동의(선택)</label>
                                    <p>이벤트, 프로모션 정보를 받아보실 수 있습니다.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <button class="submit sub" type="button">회원가입하기</button>
        </div>
    </div>
</div>
