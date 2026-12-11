<?php 
    include("base.php");
?>

<main>

    <div class="hero_div flex col">

        <div class="hero_text_div">
            <h2 class="showcase_text ">Served any time , <br> Suwidha</h2>
        </div>

        <div class="hero_button_div flex col">
            <button class="hero_button cursor shadow_hover" onclick="window.open('software.php','_self')"><p>Get Started <i class="fa-solid fa-arrow-right"></i></p></button>
            <button class="hero_button cursor shadow_hover" onclick="window.open('about.php','_self')"><p>About US <i class="fa-solid fa-book-open"></i> </p></button>
        </div>

    </div>

    <div class="content_div flex col">

        <div class="content flex col">
            <h1 class="content_name">Shop</h1>
            <b class="content_desc">Access any Shopping platform with just a touch</b>
            <div class="content_photo_div flex cursor" onclick="window.open('shop.php','_self')">
                <img src="../images/shop.jpg" alt="shop photo" class="content_photo">
            </div>
        </div>

        <div class="content flex col">
            <h1 class="content_name">Softwares</h1>
            <b class="content_desc">Use many tools that make your life better.</b>
            <div class="content_photo_div flex cursor" onclick="window.open('software.php','_self')" >
                <img src="../images/software.jpg" alt="software photo" class="content_photo">
            </div>
        </div>

        <div class="content flex col">
            <h1 class="content_name">Info</h1>
            <b class="content_desc">
                Get Updated and informed about the activities throught out the day.
            </b>
            <div class="content_photo_div flex cursor" onclick="window.open('info.php','_self')">
                <img src="../images/info.jpg" alt="info photo" class="content_photo">
            </div>
        </div>

        <div class="content flex col">
            <h1 class="content_name">About</h1>
            <b class="content_desc">Know about us and get engaged using , Suwidha.com</b>
            <div class="content_photo_div flex cursor" onclick="window.open('about.php','_self')">
                <img src="../images/about.jpg" alt="about photo" class="content_photo">
            </div>
        </div>


    </div>

</main>

<?php include("footer.php")?>