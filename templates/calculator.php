<?php include("base.php")?>
<main>
    <div class="calculator_showcase project flex">

        <div class="calculator_content flex col">
            <h1 class="showcase_text">Solve it!</h1>
            <div class="calculator_div flex col">
                <div class="calculator_screen_div">
                    <input type="text" name="result" id="result" class="calculator_screen" readonly placeholder="0">
                </div>
                <div class="calculator_box flex col">
                    <div class="calculator_row flex">
                        <button class="calculator_button" value="7">7</button>
                        <button class="calculator_button" value="8">8</button>
                        <button class="calculator_button" value="9">9</button>
                        <button class="calculator_button func_button">Del</button>
                        <button class="calculator_button func_button">AC</button>
                    </div>
                    <div class="calculator_row flex">
                        <button class="calculator_button" value="4">4</button>
                        <button class="calculator_button" value="5">5</button>
                        <button class="calculator_button" value="6">6</button>
                        <button class="calculator_button operator_button" value="*">X</button>
                        <button class="calculator_button operator_button" value="/">÷</button>
                    </div>
                    <div class="calculator_row flex">
                        <button class="calculator_button" value="1">1</button>
                        <button class="calculator_button" value="2">2</button>
                        <button class="calculator_button" value="3">3</button>
                        <button class="calculator_button operator_button" value="+">+</button>
                        <button class="calculator_button operator_button" value="-">-</button>
                    </div>
                    <div class="calculator_row flex">
                        <button class="calculator_button" value="0">0</button>
                        <button class="calculator_button" value=".">.</button>
                        <button class="calculator_button" value="%">%</button>
                        <button class="calculator_button func_button" value="Ans">Ans</button>
                        <button class="calculator_button func_button" value="=">=</button>
                    </div>
                </div>
            </div>
            <b>% = modolus & &nbsp; Ans = latest answer</b>
        </div>
        
        <div class="formulae_div">
            <big><b>Formulae:</b></big>
            <ul class="formulae_list">
                <li>(a + b)<sup>2</sup> = a<sup>2</sup> + 2ab + b<sup>2</sup></li>
                <li>(a - b)<sup>2</sup> = a<sup>2</sup> - 2ab + b<sup>2</sup></li>
                <li>a<sup>2</sup> - b<sup>2</sup> = (a + b)(a - b)</li>
                <li>(a + b)<sup>3</sup> = a<sup>3</sup> + 3a<sup>2</sup>b + 3ab<sup>2</sup> + b<sup>3</sup></li>
                <li>(a - b)<sup>3</sup> = a<sup>3</sup> - 3a<sup>2</sup>b + 3ab<sup>2</sup> - b<sup>3</sup></li>
                <li>a<sup>3</sup> + b<sup>3</sup> = (a + b)(a<sup>2</sup> - ab + b<sup>2</sup>)</li>
                <li>a<sup>3</sup> - b<sup>3</sup> = (a - b)(a<sup>2</sup> + ab + b<sup>2</sup>)</li>
                <li>(a + b + c)<sup>2</sup> = a<sup>2</sup> + b<sup>2</sup> + c<sup>2</sup> + 2ab + 2bc + 2ca</li>
                <li>a<sup>m</sup> &middot; a<sup>n</sup> = a<sup>m + n</sup></li>
                <li>x = [-b &plusmn; &radic;(b<sup>2</sup> - 4ac)] / 2a</li>
            </ul>
        </div>
    
</div>

</main>
<?php include("footer.php")?>