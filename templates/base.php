<?php 
    session_start();


    $host = "infinityfree.com";
    $pass = "Suwidhafree2083";   
    $user = "if0_43665278";
    $db   = "if0_43665278_suwidha_db";
    
    $conn = mysqli_connect($host, $user, $pass, $db);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }


    function prevent_resubmission(){
        header("Location: " . $_SERVER['PHP_SELF']);
    };

    function check_acc_change(){

        if(isset($_POST['submit_sign'])){

            $email=filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
            $username=filter_input(INPUT_POST,'username',FILTER_SANITIZE_SPECIAL_CHARS);
            $password=$_POST['password'];

            if($email && $username &&$password){

                $_SESSION['email']=$email;
                $_SESSION['username']=$username;
                $_SESSION['password']=password_hash($password,PASSWORD_DEFAULT);
                $_SESSION['user_signed']='true';

            }

        }

        elseif(isset($_POST['submit_login'])){

            $email=filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
            $password=$_POST['password'];

            if($email && $password){

                if($_SESSION['email']===$email && password_verify($password,$_SESSION['password'])){
                    $_SESSION['user_logged']='true';
                    $_SESSION['joined_date']=date('Y H:i:s');
                    $_SESSION['location']='Asia';
                    $_SESSION['favourite']='Daraz.com';
                }
            }

        }

        elseif(isset($_POST["submit_logout"])){
            session_unset();
        }

        elseif(isset($_POST["submit_update"])){

            $_SESSION['location']=$_POST['location'];
            $_SESSION['favourite']=$_POST['favourite'];


        }

    };
    
    function give_acc_status(){

        if(isset($_SESSION['user_logged'])){
            return "user";
        }
        else if(isset($_SESSION['user_signed'])){
            return"login";
        }else{
            return "sign_up";
        };

    };

    function formated_acc_status($acc_status){
        if($acc_status==='user'){
            return "<i class='fa-solid fa-circle-user'></i>";
        }else if($acc_status==='login'){
            return "Login";
        }else{
            return "Sign Up";
        };

    };

    function get_app_json(){
        $JSON=file_get_contents('../backend/apps.json');
        return json_decode($JSON);
    };

    function get_software_json(){
        $JSON=file_get_contents('../backend/softwares.json');
        return json_decode($JSON);
    };

    function show_apps($selector=''){

        $Database=get_app_json();
        $data_count=count($Database);
        $data_idx=0;
        $addded=0;

        while(1){

            $lim = min(5, $data_count - $data_idx);
            if($lim===0 || $addded===50){
                break;
            };

            echo'<div class="app_row flex">';
            $i=0;

            while($i < $lim){

                if($data_idx===$data_count){
                    echo "</div>";
                    return;
                }
                $Data=$Database[$data_idx];

                if($selector){

                    if($Data->type===$selector){

                        print_r(
                            '<div class="app flex fly_hover" onclick="window.open(\''.$Data->web.'\')">
                            <img src="'.$Data->img.'" alt="'.$Data->name.'" class="app_img">
                            </div>'
                            )
                        ;
                        $i++;

                    }

                }
                else{
                    print_r(
                        '<div class="app flex fly_hover" onclick="window.open(\''.$Data->web.'\')">
                        <img src="'.$Data->img.'" alt="'.$Data->name.'" class="app_img">
                        </div>'
                        )
                    ;
                    $i++;
                };
                
                $data_idx++;
                
            };

            $addded+=$i;
            
            echo "</div>";

        };

            
    };

    function show_services(){

            $Database=get_software_json();
            $data_idx=0;
            $added=0;
            while(1){

                if($added==count($Database)){
                    return;
                }
                $Data=$Database[$data_idx];
                $target="_self";
                if(str_contains($Data->name,"Download")){

                    print_r(
                    '
                    <div class="software  flex col" >    
                        <div class="software_text">'.$Data->name.'</div>
                        <a href="files/doc_123.pdf" download="'.$Data->file.'"><img class="software_img" alt =" '.$Data->name.' " src="'.$Data->img.'"></img>  </a>
                        <p class="software_desc">'.$Data->desc.'</p>
                    </div>
                    '
                    );

                }else{
                print_r(
                    '
                    <div class="software  flex col" onclick="window.open(\''.$Data->web.'\',\''.$target.'\')" >    
                        <div class="software_text">'.$Data->name.'</div>
                        <img class="software_img" alt =" '.$Data->name.' " src="'.$Data->img.'"></img>  
                        <p class="software_desc">'.$Data->desc.'</p>
                    </div>
                    '
                );}
                $added+=1;
                $data_idx+=1;

                
            };

    };

    function update_graph(){

        if(isset($_POST['submit_indicator'])){

            $name=$_POST['indicator_name'];
            $value=$_POST['indicator_value'];
            $color=$_POST['indicator_color'];
            $point=$_POST['indicator_point'];
            $temp=[$name,$value,$color,$point];

            if($value>50 || $point >50){
                return;
            }

            if(isset($_SESSION['item_data'])){
                $_SESSION['item_data'][]=$temp;
            }
            else{
                $_SESSION['item_data']=[];
                $_SESSION['item_data'][]=$temp;
            }

            prevent_resubmission();

        };
    };

    function update_todo(){
            
        if(isset($_POST['add_todo'])){

            $task_name=$_POST['todo_task'];
            $host='localhost';
            $dbname='tasks';
            $user='root';
            $pass='';
            $pdo;

            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
                $insert = $pdo->prepare("INSERT INTO tasks (task_id, task_name) VALUES (:task_id, :task_name)");
                $insert->execute([
                    ':task_id'   => uniqid('TSK-'),
                    ':task_name' => $task_name
                ]);
                $stmt = $pdo->query("SELECT sn, task_id, task_name, task_date, task_status FROM tasks ORDER BY sn DESC");
                $tasks = $stmt->fetchAll();
                $_SESSION['todo_data']=$tasks;
            } catch (PDOException $e) {
                die("SQL Error: " . $e->getMessage());
                exit;
            }
            prevent_resubmission();
        };


    };

    function show_todo(){
        
        if(!isset($_SESSION['todo_data'])){
            print_r('<p class="error">No Task till now ! </p>');
            return;
        };
        $datacount=count($_SESSION['todo_data']);
        $shown=0;
        print_r(
            '<table class="todo_table" border="2">
                    <thead>
                        <tr>
                            <th>S.N</th>
                            <th>Task</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
            '
        );
        foreach ($_SESSION['todo_data'] as $data) {

            print_r( 
                '<tr align="center">
                    <td>'.($data['sn']).'</td>
                    <td>'.$data['task_name'].'</td>
                    <td>'.$data['task_date'].'</td>
                    <td><button type="button" class="cursor todo_status" data-task-status="'.$data['task_status'].'">'.$data['task_status'].'</button></td>
                </tr>
                '
            );
        };
        print_r('</tbody></table>');
        
    };

    check_acc_change();
    update_graph();
    update_todo();

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Meta Attributes  -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Service are the essetials and Suwidha.com is here to provide you">
    <meta name="author" content="Suwidha">
    <meta name="keywords" content="Buy Clothes , Accesories , travel , trade stocks , create graphs and get all services in a single platform.">

    <!-- Linking Styles  -->

    <link rel="stylesheet" href="../style/style.css">
    <link rel="icon" type="image/png" href="../images/logo.png">

    <!-- Title  -->

    <title>Suwidha | Service are the essentials</title>

</head>
<body  id="top">

    <header class="nav_header">

        <nav class="nav_bar flex" id="main_nav">

            <div class="left_nav flex nav_part">

                <span class="nav_span flex main_text cursor" id="logo_span">
                    <a href="index.php" class="norm_child  info_link" id="logo_link">Suwidha</a>
                </span>

                <span class="nav_span hidden  cursor" id="hamburger">
                    <button type="button" class="norm_child">☰</button>
                </span>
                
            </div>

            <ul class="nav_list flex nav_part">

                <li class="nav_list_item info_list_item flex" aria-label='Home page'><a href="index.php" class="nav_link info_link flex">Home</i></a></li>
                <li class="nav_list_item info_list_item flex" aria-label='Shop page'><a href="shop.php" class="nav_link info_link flex">Shop</a></li>
                <li class="nav_list_item info_list_item flex" aria-label='Software page'><a href="software.php" class="nav_link info_link flex">Software</a></li>
                <li class="nav_list_item info_list_item flex" aria-label='info page'><a href="info.php" class="nav_link info_link flex">Info</a></li>
                <li class="nav_list_item info_list_item flex" aria-label='About page'><a href="about.php" class="nav_link info_link flex">About</a></li>

            </ul>

            <div class="right_nav nav_part flex">

                <!-- <form class="nav_search_div flex" action="search.php" method="GET">
                    <input type="text" name="nav_search" class="nav_search" placeholder="Search..." id="nav_search" autocomplete="off">
                    <span class="nav_span flex" id="search_span"><i class="fa-solid fa-magnifying-glass"></i></span>
                </form>   -->

                <span class="nav_span cursor nav_button flex shadow_hover">
                    <a href="<?php echo give_acc_status()?>.php" class="info_link nav_link">
                        <?php echo formated_acc_status(give_acc_status())?>
                    </a>
                </span>

            </div>

        </nav>

    </header>
    
</body>
</html>