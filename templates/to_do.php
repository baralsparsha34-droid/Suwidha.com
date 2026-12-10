<?php include("base.php")?>
<main>
    <div class="todo_div flex col">
        <h1 class="showcase_text">List all Tasks</h1>
        <form class="todo_form flex col" action="todo.php" method="POST">
            <label for="todo_task">Task:</label><input type="text" name="todo_task" id="todo_task" placeholder="Enter your task" required>
            <label for="todo_desc">Description:</label><textarea name="todo_desc" id="todo_desc">I should Do this task by today!</textarea>
            Datetime:<input type="datetime" name="todo_date">
            <button type="submit" name="add_todo">Add Task</button>
        </form>
    </div>
</main>
<?php include("footer.php")?>