import './bootstrap';
import 'flowbite';
import '../css/app.css';

document.addEventListener('DOMContentLoaded', function () {
    //rotate arrow icons on click
    const arrowIcons = document.querySelectorAll('.arrow');
    arrowIcons.forEach(arrow => {
        arrow.addEventListener('click', function () {
            arrow.classList.toggle('rotate-180');
        });
    });
});
