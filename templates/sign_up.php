<?php 
    include("base.php");
?>

<main>

    <div class="form_content flex col">

        <h1 class="sub_text form_text">SIGN UP</h1>

        <form action="index.php" method="POST" class="form flex col">

            <div class="form_input_div flex col">
                <label for="username">Email</label>
                <input type="email" name="email" id="email" class="form_input" required placeholder="Enter Your Email">
            </div>

            <div class="form_input_div flex col">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form_input" required autocomplete="off" placeholder="Enter Your Username">
            </div>

            <div class="form_input_div flex col">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form_input" required placeholder="****">
            </div>

            <div class="form_input_div">
                <b class="norm_text"><a href="login.php" style="text-decoration:none">Already Have an account?</a></b>
            </div>

        <div class="form_input_div">
            <button type="submit" class="form_button fly_hover form_input" name="submit_sign">Submit</button>
        </div>

        </form>

    </div>


</main>

<?php include("footer.php")?>