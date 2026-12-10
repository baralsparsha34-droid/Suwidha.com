<?php include("base.php")?>

<main>

    <div class="form_content flex col ">

        <h1 class="sub_text form_text">Update Your Details</h1>

        <form action="index.php" method="POST" class="form flex col">

            <label for="location">Location</label>
            <input type="text" name="location" id="location" class="form_input" required placeholder="State-City">
            <label for="favourite">Favourite Platforms</label>
            <input type="text" name="favourite" id="favourite" class="form_input" requi
            red placeholder="a.com">
            <button type="submit" class="form_button fly_hover" name="submit_update">Update</button>

        </form>

    </div>

</main>

<script src="../script/script.js"></script>
<script src="https://kit.fontawesome.com/452e535c78.js" crossorigin="anonymous"></script>