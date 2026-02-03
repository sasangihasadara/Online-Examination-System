var input = document.getElementById('pass');
var capital = document.getElementById('upper');
var simple = document.getElementById('lower');
var number = document.getElementById('num');
var special = document.getElementById('spec');
var length = document.getElementById('len');

input.onfocus = function() {
    document.getElementById('msg').style.display = "block";
}

input.onblur = function() {
    document.getElementById('msg').style.display = "none";
}

input.onkeyup = function() {
    var uppercase = /[A-Z]/g;
    if (input.value.match(uppercase)) {
        capital.classList.remove('prevent');
        capital.classList.add('access');
    } else {
        capital.classList.remove('access');
        capital.classList.add('prevent');
    }

    var lowercase = /[a-z]/g;
    if (input.value.match(lowercase)) {
        simple.classList.remove('prevent');
        simple.classList.add('access');
    } else {
        simple.classList.remove('access');
        simple.classList.add('prevent');
    }

    var numbers = /[0-9]/g;
    if (input.value.match(numbers)) {
        number.classList.remove('prevent');
        number.classList.add('access');
    } else {
        number.classList.remove('access');
        number.classList.add('prevent');
    }

    var spchar = /[^\w]/g;
    if (input.value.match(spchar)) {
        special.classList.remove('prevent');
        special.classList.add('access');
    } else {
        special.classList.remove('access');
        special.classList.add('prevent');
    }

    if (input.value.length >= 8) {
        length.classList.remove('prevent');
        length.classList.add('access');
    } else {
        length.classList.remove('access');
        length.classList.add('prevent');
    }
}