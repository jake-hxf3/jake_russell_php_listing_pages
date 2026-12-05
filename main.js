(() => {
    console.log("JS file connected");
    const burger = document.querySelector("#burger");
    const burgerMenu = document.querySelector("#burger-menu");

    let expanded = false;

    function toggleMobileMenu() {
        expanded = !expanded;
        console.log(expanded);
        burger.setAttribute("aria-expanded", expanded);
    }

    burger.addEventListener("click", toggleMobileMenu);
})();