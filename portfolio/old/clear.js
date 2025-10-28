const clear = document.getElementById('clear');
const title = document.getElementById('title');
const text = document.getElementById('textarea');
const form = document.querySelector('.addPostFourm');
const submit = document.getElementById('submit');

clear.addEventListener('click', function(e) {
    e.preventDefault();
    text.style.borderStyle = "none";
    title.style.borderStyle = "none";
    
    if (confirm('Are you sure you want to clear all inputs?')) {
        title.value = '';
        text.value = '';
    }
});

form.addEventListener("submit" , function(e){
   
    let checker = true;
    text.style.borderStyle = "none";
    title.style.borderStyle = "none";

    if (title.value.trim() === "") {
        title.style.borderStyle = "solid";
        title.style.borderColor = "red";
        checker = false;
    }

    if (text.value.trim() === "") {
        text.style.borderStyle = "solid";
        text.style.borderColor = "red";
        checker = false;
    }

    if(!checker){
        e.preventDefault();
    }

});


