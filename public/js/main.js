// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

if(hamburger) {
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
    });
}

// Price Range Slider
const minSlider = document.getElementById('price-min');
const maxSlider = document.getElementById('price-max');
const minPrice = document.getElementById('min-price');
const maxPrice = document.getElementById('max-price');

if(minSlider && maxSlider) {
    minSlider.addEventListener('input', () => {
        minPrice.textContent = minSlider.value;
    });
    
    maxSlider.addEventListener('input', () => {
        maxPrice.textContent = maxSlider.value;
    });
}