<?php 
    include("base.php");
?>
    
<main>

    <div class="app_showcase flex col">
        <h2 class="sub_text"><?=count(get_app_json())?>+ Platforms</h2>
        <div class="apps_div flex wrap"><?=show_apps()?></div>
        <label for="nav_search"><p class="more">Find More...</p></label>
    </div>
    
    <div class="app_showcase flex col" id="food">
        <h2 class="sub_text">For Foods</h2>
        <div class="apps_div flex wrap"><?=show_apps('food')?></div>
        <label for="nav_search"><p class="more">Find More...</p></label>
    </div>

    <div class="app_showcase flex col" id="costume">
        <h2 class="sub_text">For Costumes</h2>
        <div class="apps_div flex wrap"><?=show_apps('costume')?></div>
        <br>
        <label for="nav_search"><p class="more">Find More...</p></label>
    </div>

    <div class="app_showcase flex col" id="transportation">
        <h2 class="sub_text">For Transportation</h2>
        <div class="apps_div flex wrap"><?=show_apps('transportation')?></div>
        <label for="nav_search"><p class="more">Find More...</p></label>
    </div>

    <div class="app_showcase flex col" id="services">
        <h2 class="sub_text">For Services</h2>
        <div class="apps_div flex wrap"><?=show_apps('services')?></div>
        <label for="nav_search"><p class="more">Find More...</p></label>
    </div>

</main>

<?php include("footer.php")?>