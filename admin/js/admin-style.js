/* When the user clicks on the button, 
toggle between hiding and showing the dropdown content */
function myFunction() {
  if (document.getElementById("dropnavi").classList.contains('dropnav')) {
    document.getElementById("dropnavi").classList.replace('dropnav', 'dropnavhide');
  } else {
    document.getElementById("dropnavi").classList.replace('dropnavhide', 'dropnav');
  }
}

function myFunction2() {
  if (document.getElementById("dropnavi2").classList.contains('dropnav')) {
    document.getElementById("dropnavi2").classList.replace('dropnav', 'dropnavhide');
  } else {
    document.getElementById("dropnavi2").classList.replace('dropnavhide', 'dropnav');
  }
}

function myFunction3() {
  if (document.getElementById("col1").style.width == '0px') {
    document.getElementById("col1").style.width = '';
    document.getElementById("col2").style.width = '';
  } else {
    document.getElementById("col1").style.width = '0px';
    document.getElementById("col2").style.width = '100%';
  }
}

function myFunction4() {
  if (document.getElementById("dropnavi4").classList.contains('dropnav')) {
    document.getElementById("dropnavi4").classList.replace('dropnav', 'dropnavhide');
  } else {
    document.getElementById("dropnavi4").classList.replace('dropnavhide', 'dropnav');
  }
}

// Modal Button


// Get modal element
const modal = document.getElementById('simpleModal');
// All page modals
var modals = document.querySelectorAll('.modal');
// Get open modal button
const modalBtn = document.querySelectorAll('.modal-btn');
// Get close button
const closeBtn = document.getElementsByClassName('closeBtn')[0];

// Listen 	for OPEN Click
modalBtn.forEach(function(e) {
e.addEventListener('click', openModal);
})
// Listen for CLOSE Click
closeBtn.addEventListener('click', closeModal);
// Listen for OUTSIDE Click
window.addEventListener('click', outsideClick);

// Function to OPEN modal
function openModal() {
  modal.style.display = "block";
}

// Function to CLOSE modal
function closeModal() {
  modal.style.display = "none";
}
// Function to CLOSE modal
function outsideClick(e) {
  if(e.target == modal) {
    modal.style.display = "none";
  }
}

$(".modalBtn").click(function(){
  var name = this.id;
  document.getElementById("cunny").href = "index.php?page=delete_user&id="+name;
});

$(".modalBtnCate").click(function(){
  var cat = this.id;
  document.getElementById("cunny").href = "index.php?page=delete_category&id="+cat;
});

$(".modalBtnPrd").click(function(){
  var prd = this.id;
  document.getElementById("cunny").href = "index.php?page=delete_product&id="+prd;
});

$(".modalBtnFixImg").click(function(){
  var img = this.id;
  document.getElementById("uoghh").href = "index.php?page=edit_product_delete_img&id="+img;
});

$(".modalBtnDeleteAuthor").click(function(){
  var au = this.id;
  document.getElementById("seggs").href = "index.php?page=delete_author&id="+au;
});

$(".modalBtnRestoreProduct").click(function(){
  var reprd = this.id;
  document.getElementById("cunningham").href = "index.php?page=trash-bin-restore&a=products&id="+reprd;
});

$(".modalBtnCustomy").click(function(){
  var cus = this.id;
  document.getElementById("oi").href = "index.php?page=delete_customer&id="+cus;
});

$(".modalBtnRestoreAuthor").click(function(){
  var reprd = this.id;
  document.getElementById("trashauthor").href = "index.php?page=trash-bin-restore&a=author&id="+reprd;
});

$(".modalBtnRestoreCustomer").click(function(){
  var cussy = this.id;
  document.getElementById("trashtomer").href = "index.php?page=trash-bin-restore&a=customer&id="+cussy;
});

$(".modalBtnRestoreCat").click(function(){
  var cowussy = this.id;
  document.getElementById("trashycate").href = "index.php?page=trash-bin-restore&a=category&id="+cowussy;
});

$(".modalBtnCommunist").click(function(){
  var communism = this.id;
  document.getElementById("communist").href = "index.php?page=delete_comment&id="+communism;
});


