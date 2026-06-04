let i = 1;
const totalSlides = 3;

function updateSlider() {
    document.getElementById('slider').innerHTML = `
        <button onclick='slidedown()'><</button>
        <img src='./img/${i}.jpg' alt='slide${i}'>
        <button onclick='slideup()'>></button>
    `;
}

function slidedown() {
    i--;
    if (i < 1) {
        i = totalSlides;
    }
    updateSlider();
}

function slideup() {
    i++;
    if (i > totalSlides) {
        i = 1;
    }
    updateSlider();
}

setInterval(function slider() {
    slideup();
}, 3000);

updateSlider();