<?php include("base.php")?>

<main>

    <div class="User_div flex col">

        <div class="User_text">

            <h1 class="showcase_text">Welcome ,</h1>
            <p class="sub_text showcase_text"><?=htmlspecialchars($_SESSION['username'])?>  <i class='fa-solid fa-circle-user' style="color:black"></i></p>

        </div>
        
        <div class="User_showcase flex col">

            <p>Joined : <?=htmlspecialchars($_SESSION['joined_date'])?></p>
            <p>Experince : N/A</p>
            <p>Location : <?=htmlspecialchars($_SESSION['location'])?></p>
            <p>Password Changed : N/a</p>
            <p>Password Status : N/A</p>
            <p>Favourite : <?=htmlspecialchars($_SESSION['favourite'])?></p>

        </div>

        <form action="index.php" method="post" class="user_form">

            <div class="user_button_div flex">

                <button class="form_button fly_hover" type="submit" name="submit_logout">Log Out</button>
                <button type="button" class="form_button fly_hover" onclick="window.location.href='update.php'">Update</button>

            </div>

        </form>

    </div>

</main>

<?php include("footer.php")?>