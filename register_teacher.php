<?php
include_once("header.php");
?>
<div class="log_box register">
    <div class="inner scroll">
        <div class="form_box">
            <div class="logo_area">
                <h1>강사 회원가입</h1>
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
                <div class="inp_box">
                    <label for="email">이메일 <span class="req">*</span></label>
                    <div class="inp row">
                        <input type="text" id="email" name="email" placeholder="이메일을 입력해주세요.">
                        <input type="button" value="인증">
                    </div>
                </div>

                <div class="inp_box">
                    <label for="email">사업자등록증 업로드</label>
                    <input type="file">
                    <p>PDF, JPG, PNG 파일 (최대 10MB)</p>
                </div>

                <div class="twins">
                    <div class="inp_box">
                        <label for="channel_url">비디오 채널 URL</label>
                        <input type="text" id="channel_url" name="channel_url" placeholder="url를 입력하세요">
                    </div>
                    <div class="inp_box">
                        <label for="lecture_topic">대표 강의 주제 <span class="req">*</span></label>
                        <input type="text" id="lecture_topic" name="lecture_topic" placeholder="ex) 웹 개발, 디지털 마케팅">
                    </div>
                </div>


                <div class="inp_box">
                    <label for="about_textarea">자기소개 <span class="req">*</span></label>
                    <div class="textarea">
                        <textarea id="about_textarea" name="about_textarea" placeholder="자신의 경력과 강의 철학을 소개해주세요"></textarea>
                        <span>0/200자</span>
                    </div>
                </div>

                <div class="twins">
                    <div class="inp_box">
                        <label for="channel_url">SNS 계정 URL (선택)</label>
                        <input type="text" id="channel_url" name="channel_url" placeholder="ex) Instagram, Youtube, Facebook">
                    </div>
                    <div class="inp_box">
                        <label for="lecture_lang">강의 언어</label>
                        <select id="lecture_lang">
                            <option value="">강의 진행 언어를 선택해주세요</option>
                            <option value="영어">영어</option>
                            <option value="한국어">한국어</option>
                            <option value="일본어">일본어</option>
                        </select>
                    </div>
                </div>

                <div class="inp_box">
                    <label>강사 등급</label>
                    <div class="inp grid">
                        <div class="chk text">
                            <div class="flx">
                                <input type="radio" id="grade1" name="teacher_grade" value="Basic">
                                <label for="grade1">Basic</label>
                            </div>
                            <span>기본 강의 운영 (무료)</span>
                        </div>
                        <div class="chk text">
                            <div class="flx">
                                <input type="radio" id="grade2" name="teacher_grade" value="Premium">
                                <label for="grade2">Premium</label>
                            </div>
                            <span>프리미엄 기능 및 마케팅 지원</span>
                        </div>
                        <div class="chk text">
                            <div class="flx">
                                <input type="radio" id="grade3" name="teacher_grade" value="Enterprise">
                                <label for="grade3">Enterprise</label>
                            </div>
                            <span>전담 매니저 및 맞춤형 지원</span>
                        </div>
                    </div>
                </div>

                <div class="inp_box">
                    <label for="other_notes">기타 메모</label>
                    <textarea id="other_notes" name="other_notes" placeholder="추가로 전달하고 싶은 내용을 작성해주세요"></textarea>
                </div>

                <div class="inp_box">
                    <label for="agree_chk">약관 동의</label>
                    <div class="agree">
                        <ul>
                            <li class="flx_cen">
                                <input type="checkbox" id="chk1" name="agree">
                                <div>
                                    <label for="chk1">강사 이용약관 동의<span class="req">*</span></label>
                                    <p>Kream Edu 강사 서비스 이용약관에 동의합니다.</p>
                                </div>
                            </li>
                            <li class="flx_cen">
                                <input type="checkbox" id="chk2" name="agree">
                                <div>
                                    <label for="chk2">정산 정책 동의<span class="req">*</span></label>
                                    <p>강의 수익 정산 정책에 동의합니다.</p>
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
