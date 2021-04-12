//use window.scrollY
var scrollpos = window.scrollY;
var header = document.getElementById("nav");

function add_class_on_scroll() {
    header.classList.add("active");
}

function remove_class_on_scroll() {
    header.classList.remove("active");
}

window.addEventListener('scroll', function(){
    scrollpos = window.scrollY;

    if(scrollpos > 60){
        add_class_on_scroll();
    }
    else {
        remove_class_on_scroll();
    }
});
