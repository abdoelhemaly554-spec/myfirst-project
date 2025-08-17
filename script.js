var countDownDate = new Date("Dec 31, 2025 12:58:50").getTime();

var x = setInterval(function() {
  var counter = document.querySelector("#count-down");
  var now = new Date().getTime();
  var distance = countDownDate - now;

  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  counter.innerHTML = days + " يوم " + hours + " ساعه " + minutes + " دقيقه " + seconds + " ثانيه ";

  if (distance < 0) {
    clearInterval(x);
    counter.innerHTML = "لقد وصلت متأخرا";
  }
}, 1000);


// برمجيه اختيار الرابح
const win = document.querySelector('#winner');

var myModal = new bootstrap.Modal(document.getElementById('modal'), {
  Keyboard: false
})

win.addEventListener('click', function(){
  setTimeout(function(){
    myModal.show();
  },3000);
})



 