//
const navbar = document.getElementById("navbar");

window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
        navbar.classList.add(
            "bg-[#D0DC84]/80",
            "backdrop-blur-md",
            "shadow-lg"
        );

        navbar.classList.remove("bg-[#D0DC84]");
    } else {
        navbar.classList.remove(
            "bg-[#D0DC84]/80",
            "backdrop-blur-md",
            "shadow-lg"
        );

        navbar.classList.add("bg-[#D0DC84]");
    }
});