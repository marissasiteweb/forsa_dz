(function(){

    function applyTheme(){
        if(localStorage.getItem("theme") === "dark"){
            document.body.classList.add("dark");
        } else {
            document.body.classList.remove("dark");
        }
    }

    window.toggleTheme = function(){
        if(localStorage.getItem("theme") === "dark"){
            localStorage.setItem("theme","light");
        } else {
            localStorage.setItem("theme","dark");
        }
        applyTheme();
    }

    window.addEventListener("load", applyTheme);

})();