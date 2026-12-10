<?php include("base.php")?>

<main>

    <div class="graph_content flex col">

        <h1 class="showcase_text">Classify The Graph</h1>

        <table class="graph" border="1" align="center">

            <caption>BAR GRAPH OF CONTENTS</caption>

            <?php 
                for($i=50;$i>=0;$i--){
                    print("<tr class='graph_row'><th class='graph_cell graph_no'>{$i}</th>");
                    for($j=1;$j<=50;$j++){

                        if($i==0){
                            print("<th class='graph_cell'>{$j}</th>");
                        }
                        else{

                            $check=false;
                            if(isset($_SESSION['item_data'])){

                                foreach ($_SESSION['item_data'] as $item) {
                                    if($j==$item[3] && $i<=$item[1]){
                                        print("<td class='graph_cell activating_cell' data-set-x={$j} data-set-y={$i} style='background-color:{$item[2]}'></td>");
                                        $check=true;
                                        break;
                                    }
                                }

                            }
                            
                            if(!$check){
                                print("<td class='graph_cell activating_cell' data-set-x={$j} data-set-y={$i}></td>");
                            }
                        }
                    }
                    print('</tr>') ;
                }
            ?>

        </table>

        <div class="graph_indicator_div">

            <p class="sub_text">Indicators:</p>

            <ul class="graph_indicator_list" type="square">

                <?php 

                    if(isset($_SESSION['item_data'])){

                        foreach ($_SESSION['item_data'] as $item) {
                            $name=$item[0];
                            $value=$item[1];
                            $color=$item[2];
                            print("<li class='graph_indicator'><span class='color_indicator_sapn' style='background-color:{$color};height:20px;width:20px;display:inline-block;border-radius:50%'></span> => {$name} => {$value}</li>");
                        }
                    }
                    else{
                        print("<li class='graph_indicator'>No Items To show</li>");
                    }
                
                ?>

            </ul>

        </div>

        <p class="sub_text">Add new Indicators</p>

        <form action="graph.php" class="flex col graph_form" method="POST">

            <label for="indicator_name">
                Enter Name
            </label>
            <input type="text" placeholder="Enter name of Indicator" id="indicator_name" name="indicator_name" class="graph_input" required autocomplete="off">

            <label for="indicator_value">
                Enter Value
            </label>
            <input type="number" placeholder="Enter value (1-50)" id="indicator_value" name="indicator_value" class="graph_input" required>

             <label for="indicator_point">
                Enter X-axis point
            </label>
            <input type="number" placeholder="Enter x-axis point (1-50)" id="indicator_point" name="indicator_point" class="graph_input" required>

            <label for="indicator_color">
                Enter Color
            </label>
            <input type="color" placeholder="Enter color" id="indicator_color" name="indicator_color" class="graph_input" required>

            <button type="submit" name="submit_indicator" class="graph_input fly_hover">Add</button>
        </form>

    </div>

</main>

<?php include("footer.php")?>