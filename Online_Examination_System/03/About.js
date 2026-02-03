let number = document.getElementById("val");
let counter = 0;
setInterval(() => {
    if (counter == 100) {
        //clearInterval();
        window.open("About.php")

    } else {
        counter++;
        number.innerHTML = counter + "%";
    }
}, 15)



window.addEventListener("load",() => {
    const myloader = document.querySelector(".loader");
    myloader.classList.add("loader-hidden");
})