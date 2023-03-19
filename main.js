//this part of the code reads the user input in the registration page and renders the appropriate message.
//[starting point]
const submit = document.getElementById("submit");
const myForm = document.getElementById('Login-form-design');
const error = document.getElementById('error');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('passwordConfirm');

myForm.addEventListener('submit', e => {
  
    e.preventDefault();

    validateInputs();
});
const validateInputs = () => {  
    let errorMsg = " ";
    if(password.value === confirmPassword.value && password.value.length >= 8){
         errorMsg = " ";
      alert("Your account request was successful and now pending for approval");
      document.getElementById("Login-form-design").reset();
     
    }
   
    else if(password.value.length < 8){
        errorMsg ="password must be 8 characters or more";
        error.textContent = errorMsg;
    }
    else{ 
        errorMsg = "Passwords do not match"
        error.textContent = errorMsg;
       
    }
};    
//[endpoint]
//function allowing the opening and closing of the side bar
function openNav() {
    document.getElementById("mySidenav").style.width = "250px";
  }
  
  function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
  }

    // image slideshow for the homepage
  let i =0;
  let images =[ 'online banking.jpg','bank.jpg','exchangerate.jpg']
  let ImageRunTime= 6000;

  function changeImg(){
    document.slide.src = images[i];
    if(i < images.length - 1){
      i++;
    }else{
      i = 0;
    }
    setTimeout("changeImg()",ImageRunTime);
  }
  window.onload =changeImg;
