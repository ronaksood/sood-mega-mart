//SlideShowBackground
let slides = document.querySelectorAll('#slides .slide'); 
let currentSlide = 0;
let slideInterval = setInterval(nextSlide,2000);
let quantity=0;
function nextSlide() {
    slides[currentSlide].className = 'slide';
    currentSlide = (currentSlide+1)%slides.length;
    slides[currentSlide].className = 'slide showing';
}
//QUANTITIES

function test1(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value=document.getElementById("1").value;

    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("1").value = value;


}

function test(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("1").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("1").value = value;

};
function test2(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');

    let value=document.getElementById("2").value;

    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("2").value = value;



}

function tes2(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("2").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("2").value = value;

};
function test3(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value=document.getElementById("3").value;

    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("3").value = value;


}

function tes3(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("3").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("3").value = value;

};
function test4(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value=document.getElementById("4").value;
    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("4").value = value;


}

function tes4(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("4").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("4").value = value;

};
function test5(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value=document.getElementById("5").value;
    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("5").value = value;

 // document.getElementById("1").value = value;

}

function tes5(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("5").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("5").value = value;

};
function test6(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');

    let value=document.getElementById("6").value;

    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("6").value = value;


}

function tes6(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("6").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("6").value = value;

};
function test7(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');

    let value=document.getElementById("7").value;

    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("7").value = value;


}

function tes7(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("7").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("7").value = value;

};
function test8(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value=document.getElementById("8").value;
    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("8").value = value;


}

function tes8(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("8").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("8").value = value;

};
function test9(e) {
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value=document.getElementById("9").value;
    value++;
    if(value>=10)
        {
            value=10;
        }
      document.getElementById("9").value = value;

}

function tes9(e){
    let $this = $(this);
    let $input = $this.closest('div').find('input');
    let value = document.getElementById("9").value;

    if (value > 1) {
        value = value - 1;
    } else {
        value = 0;
    }
   document.getElementById("9").value = value;

};

function last()
{
    let price=document.querySelectorAll("p");
    let or=0;
    let is=0;
for(let i=0;i<document.querySelectorAll("p").length;i++)
    {
     let x = document.getElementsByName("name")[i].id;
    if(document.getElementsByName("name")[i].value !=0)
        {
            or = Price(document.getElementsByName("name")[i].value,parseInt(price[i].innerText));
            is=is+or;
        }

    }
   alert("Your Total Bill is Rs "+is);
}
function Price(val,pr)
{
    return (val*pr);
}