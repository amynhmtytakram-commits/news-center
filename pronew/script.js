// کنترل اسلایدرهای اخبار


let positions = {

    war: 0,
    tech: 0,
    sport: 0

};



function moveSlider(id, direction){


    let slider = document.getElementById(id);


    if(!slider) return;



    let step = 290;



    positions[id] += direction * step;



    let maxMove = 
    slider.scrollWidth - slider.parentElement.clientWidth;



    if(positions[id] < -maxMove){

        positions[id] = -maxMove;

    }



    if(positions[id] > 0){

        positions[id] = 0;

    }



    slider.style.transform =
    "translateX(" + positions[id] + "px)";

}






// ثبت نظر سنجی


let surveyForm = document.getElementById("surveyForm");



if(surveyForm){


surveyForm.addEventListener("submit",function(e){


e.preventDefault();



let message =
document.getElementById("message");



if(message){


message.innerHTML =
"✅ نظر شما با موفقیت ثبت شد";


message.style.color="#38bdf8";


}



});
let sliderMove = {

war:0,

tech:0,

sport:0

};



function slide(id,value){


let slider=document.getElementById(id);


let max =
slider.scrollWidth -
slider.parentElement.clientWidth;



sliderMove[id]+=value;



if(sliderMove[id]>0){

sliderMove[id]=0;

}



if(Math.abs(sliderMove[id])>max){

sliderMove[id]=-max;

}



slider.style.transform =
"translateX("+sliderMove[id]+"px)";


}



}