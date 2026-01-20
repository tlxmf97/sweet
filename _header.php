<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta property="og:image" content="">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <title>kreamedu</title>
</head>
<body>
    <div id="wrap"><!-- style="display:none"--->
        <div id="header">
            <div class="header_bar width flx_cen">
                <h1><a href="/"><img src="img/logo_h.svg"/></a></h1>
                <div class="media_non">
                    <ul class="menu flx_cen">
                        <?php include("_menu.php"); ?>
                    </ul>
                </div>
                <div class="right flx_cen">
                    <div class="trans flx_cen">
                        <span class="material-symbols-outlined">language</span>
                        <select>
                            <option value="KOR">KOR</option>
                            <option value="ENG">ENG</option>
                            <option value="JPN">JPN</option>
                            <option value="IND">IND</option>
                        </select>
                    </div>
                    <!--div class="trans custom-select">
                        <button class="select-btn"><span class="material-symbols-outlined">language</span>인기순</button>
                        <ul class="options">
                            <li class="selected">KOR</li>
                            <li>KOR</li>
                            <li>ENG</li>
                            <li>JPN</li>
                            <li>IND</li>
                        </ul>
                    </div-->

                    <div class="search flx_cen">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    
                    <div class="user_link flx_cen">
                        <a href="/local/frontpages/login.php">로그인</a>
                        <a class="join main_col" href="/local/frontpages/register.php">회원가입</a>
                    </div>
                </div>
            </div>
            <div class="media_blo">
                <ul class="menu flx_cen">
                    <?php include("_menu.php"); ?>
                </ul>
            </div>

            <div class="mob_menu">
                <input type="checkbox" id="overlay-input" />
                <label for="overlay-input" id="overlay-button"><span></span></label>
                <div id="overlay">
                    <ul class="menu flx_cen">
                        <?php include("_menu.php"); ?>
                    </ul>
                </div>
            </div>
        </div><!--header-->
