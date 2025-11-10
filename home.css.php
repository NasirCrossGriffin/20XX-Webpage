<?php
    include "./variables.php"
?>

@font-face {
    font-family: GlitchFont;
    src: url(<?php echo $base_url . '/public/static/CfGlitchCityRegular-L1vZ.ttf' ?>);
}

html {
    width: 100vw;
    height: 100vh;
    overflow-x: hidden;
    overflow-y: hidden;
}

.background {
    position: fixed;
    top : 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: -1;
    background-color: black;
}

.background img {
    width: 100%;
    height: auto;
    object-fit: contain;
    animation: fade-in 1.2s forwards;
}

.portrait {
    position: absolute;
    bottom : -100px;
    left: 0;
    width: fit-content;
    height: 80%;
    z-index: 1;
}

.portrait img {
    width: auto;
    height: 100%;
    object-fit: contain;
    animation: slide-from-left 1.2s forwards;
}

.TextBox {
    position: absolute;
    display: flex;
    top: 1%;
    right: 5%;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-color: transparent;
    width: 60%;
    height: 400px;
}

.CreatorName, .CreatorTitle {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-size: 55px;
    font-family: GlitchFont;
    color: white;
    width: fit-content;
    text-wrap: none;
    z-index: 1;
    height: 100px;
    width : fit-content
}

.CreatorName p, .CreatorTitle p {
    animation: fade-in 1.8s forwards;
}

@keyframes fade-in {
    0% {
        opacity: 0;
    } 100% {
        opacity: 1;
    }
}

@keyframes slide-from-left {
    0% {
        transform: translateX(-500px);
    } 100% {
        transform: translateX(0);
    }
    
}

.HiddenSocials {
    display: none;
}

.Socials {
    position: absolute;
    right: 2%;
    bottom: 2%;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    animation: slide-up-and-fade-in 1.2s forwards;
    width: 500px;
    height: 120px;
}

.Socials a {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    width: 100px;
    height: 100px;
    margin-right: 20px;
    margin-left: 20px;
}

.Socials a:hover{
    width: 150px;
    height: 120px;
}


.Socials a img {
    object-fit: contain;
    width: 100%;
    height: 100%;
}

@keyframes slide-up-and-fade-in {
    0% {
        transform: translateY(100px);
        opacity: 0;
    } 100% {
        transform: translateY(0);
        opacity: 1;
    }
}