//메인 - 토글버튼
const tabs = document.querySelectorAll(".toggle > .tab");
const contents = document.querySelectorAll(".tab_content");
tabs.forEach(function(tab,i){
    tab.addEventListener("click",function(){
        tabs.forEach(function(item,index){
            item.classList.remove("active");
            contents[index].classList.remove("active_content")
        });
        tab.classList.add("active");
        contents[i].classList.add("active_content");
    });
});

//메인 - 강좌리스트 오버효과
const items = document.querySelectorAll(".lecture > li");
items.forEach(function(item) {
    const img = item.querySelector(".lecture > li .img > img");
    const goBtn = item.querySelector(".play_box");

    item.addEventListener("mouseover", function() {                       
        img.style.transform = "scale(1.08)";
        goBtn.classList.add("active");
    });
    item.addEventListener("mouseout", function() { 
        img.style.transform = "scale(1)";
        goBtn.classList.remove("active");
    });
});

//강의상세페이지 - 토글
const lists = document.querySelectorAll(".list_box .tit_box");

lists.forEach(list => {
  list.addEventListener("click", function () {
    const item = this.closest("li").querySelector(".cnt_box_wrap");
    item.classList.toggle("active");

    const arrow = this.querySelector("span"); 
    if (item.classList.contains("active")) {
      arrow.innerText = "keyboard_arrow_up";
    } else {
      arrow.innerText = "keyboard_arrow_down";
    }
  });
});



//셀렉터박스
const selectBox = document.querySelector(".custom-select");
const btn = selectBox.querySelector(".select-btn");
const options = selectBox.querySelectorAll(".options li");

btn.addEventListener("click", () => {
selectBox.classList.toggle("active");
});

options.forEach(option => {
option.addEventListener("click", () => {
    btn.innerHTML = option.textContent + ' <span class="material-symbols-outlined">keyboard_arrow_down</span>';
    options.forEach(opt => opt.classList.remove("selected"));
    option.classList.add("selected");
    selectBox.classList.remove("active");
});
});

document.addEventListener("click", (e) => {
if (!selectBox.contains(e.target)) {
    selectBox.classList.remove("active");
}
});

//좋아요 토글
const likeSpans = document.querySelectorAll("span.good");

likeSpans.forEach(function(likeSpan) {
    likeSpan.addEventListener("click", function () {
        if (likeSpan.innerText === "favorite") {
            likeSpan.innerText = "favorite_border";
        } else if (likeSpan.innerText === "favorite_border") {
            likeSpan.innerText = "favorite";
        }
    });
});

/*
const likeSpan = document.querySelector("span.good");   

likeSpan.addEventListener("click",function(){
    if(likeSpan.innerText === "favorite"){
        likeSpan.innerText = "favorite_border";
    }else if(likeSpan.innerText === "favorite_border"){
        likeSpan.innerText = "favorite";
    }
});
*/