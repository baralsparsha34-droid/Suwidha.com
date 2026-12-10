<?php 
include("base.php");

?>

<main>

    <div class="todo_content flex col">

        <h1 class="showcase_text">List all Tasks</h1>

        <div class="todo_div flex">

            <form class="todo_form flex col" action="todo.php" method="POST">

                <label for="todo_task">Task</label><input type="text" name="todo_task" id="todo_task" placeholder="Enter your task" required autocomplete="off">
                <p>Current Datetime will be added !</p>
                <button type="submit" name="add_todo">Add Task</button>

            </form>

            <div class="todo_table_div flex col">

                <p class="sub_text">See your Tasks:</p>

                <?php show_todo();?>

            </div>

        </div>
        
        
    </div>

</main>
<?php include("footer.php")?>