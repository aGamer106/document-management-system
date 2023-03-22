let burger = document.querySelector(".burger");
let nav = document.querySelector("nav");
let isOpen = 0;

burger.addEventListener("click", toggleMenu);

function toggleMenu() {
  if (isOpen == 0) {
    nav.classList.add("active");
    isOpen = 1;
  } else {
    nav.classList.remove("active");
    isOpen = 0;
  }
}