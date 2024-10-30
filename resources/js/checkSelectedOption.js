document.addEventListener('DOMContentLoaded', () => {
    const newTemplate = document.getElementById('new-template');
    const name = document.getElementById('name');
    const templateSelect = document.getElementById('template');

    const checkSelectedOption = () => {
        if (templateSelect.value === '_new') {
            newTemplate.classList.remove('hidden');
            name.removeAttribute('disabled');
        } else {
            newTemplate.classList.add('hidden');
            name.setAttribute('disabled', 'disabled');
        }
    };
    checkSelectedOption();
    templateSelect.addEventListener('change', checkSelectedOption);
});
