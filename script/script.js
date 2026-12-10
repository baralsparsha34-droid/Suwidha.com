function operatebyButton(button_selector,button_event,operate){
    button=document.querySelector(button_selector);
    button.addEventListener(button_event,()=>operate());
};

function scrollbyButtons(button_selector,button_event,scroll_amount){
    document.querySelector(button_selector).addEventListener(button_event,()=>scrollTo(0,scroll_amount));
};

function update_task_status(status_selector){
    status_buttons=document.querySelectorAll(status_selector);
    status_buttons.forEach(status_button => {
        status_button.addEventListener(
        'click',()=>{
            if(status_button.dataset.taskStatus == "pending"){
                status_button.style.backgroundColor ="green";
                status_button.innerText="done";
                status_button.dataset.taskStatus="done";
            }
            else if(status_button.dataset.taskStatus == "done"){
                status_button.style.backgroundColor ="red";
                status_button.innerText="Delete";
                status_button.dataset.taskStatus="delete";
            }
        }
        )
    }
    )
};

function update_calculator_screen(screen_selector,button_selector){
    screen=document.querySelector(screen_selector);
    document.querySelectorAll(button_selector).forEach(button => {
        button.addEventListener(
            'click',()=>{
                if(!button.classList.contains("func_button")){
                    screen.value=(screen.value+button.value);
                }
                else{
                    if(button.innerText=="="){
                        Ans=calculate_calculator(screen.value);
                        sessionStorage.setItem("calc_ans",Ans);
                        screen.value=sessionStorage.getItem("calc_ans");
                    }
                    else if(button.innerText=="AC"){
                        screen.value='';
                    }
                    else if(button.innerText=="Del"){
                        screen.value=screen.value.slice(0,-1);
                    }
                    else if(button.innerText=="Ans"){
                        screen.value=(screen.value+sessionStorage.getItem("calc_ans"));
                    }
                   
                }
            }

        )
    });

}

function calculate_calculator(expression){
    return eval(expression);
}

function show_qna(qna_shower_selector){
    document.querySelectorAll(qna_shower_selector).forEach(shower => {
        shower.addEventListener(
            'click',()=>{
                dataid=shower.dataset.qnaId;
                document.querySelectorAll(".web_a").forEach(ans => {
                    if(dataid===ans.dataset.qnaId){
                        ans.classList.toggle('shown');
                    }
                });
            }
        )
    });
}

class Mandi{

    #hamburger_method=()=>operatebyButton('#hamburger','click',()=>document.querySelector('.nav_list').classList.toggle('shown'));
    #scroll_method=()=>scrollbyButtons('.scroll_button','click',window.innerHeight);
    #task_status_method=()=>update_task_status('.todo_status');
    #calculator_method=()=>update_calculator_screen('.calculator_screen','.calculator_button');
    #qna_function=()=>show_qna('.web_a_shower');
    execute_method(){

        this.#hamburger_method();
        if(document.querySelector('.scroll_button')){
            this.#scroll_method();
        }
        if(document.querySelector('.todo_status')){
            this.#task_status_method();
        }
        if(document.querySelector('.calculator_box')){
            this.#calculator_method();
        }
        if(document.querySelector('.web_qna')){
            this.#qna_function();
        }

    };
    
};

my_mandi=new Mandi();
my_mandi.execute_method();