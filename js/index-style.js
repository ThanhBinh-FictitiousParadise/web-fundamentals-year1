
 
// When the user scrolls down 20px from the top of the document, slide down the navbar
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    document.getElementById("navbar").style.top = "0";
  } else {
    document.getElementById("navbar").style.top = "-100px";
  }
}

function myFunctionBell() {
  if( document.getElementById("bell").classList.contains('fa-shake') ){
    document.getElementById("bell").classList.remove('fa-shake');
   }else{
    document.getElementById("bell").classList.add('fa-shake');
   }
}

function myFunctionLogin() {
  if( document.getElementById("dropdown-login").classList.contains('testy') ){
    document.getElementById("dropdown-login").classList.remove('testy');
   }else{
    document.getElementById("dropdown-login").classList.add('testy');
   }
}
// 
const change = src => {
  document.getElementById('main').src = src
}

