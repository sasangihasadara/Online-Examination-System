// Side Bar Tabs Expand
const btns = document.querySelectorAll(".side_bar_btn");
btns.forEach(btn => {
    btn.addEventListener('click', () =>{
        const content = btn.nextElementSibling;
        btn.classList.toggle('active')

        if(content.style.maxHeight) {
            content.style.maxHeight = null;
        
        } else {
           content.style.maxHeight = content.scrollHeight + "px"; 
        }
    })
})