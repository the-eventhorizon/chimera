const addElementButton = document.getElementById('add-element-button');
const newElements = document.getElementById('new-elements');
let elementCount = 0;

addElementButton.addEventListener('click', () => {
    fetch(`/new-element?elementCount=${elementCount}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
        .then(response => response.text())
        .then(html => {
            const newElement = document.createElement('div');
            newElement.classList.add('grid', 'grid-cols-12', 'gap-x-8');
            newElement.setAttribute('data-order', elementCount.toString());
            newElement.id = `element-${elementCount}`;
            newElement.innerHTML = html;
            newElements.appendChild(newElement);
            elementCount++;

            newElement.querySelector('.remove-element-button').addEventListener('click', () => {
                newElement.remove();
            });

            const select = newElement.querySelector(`select`);
            select.addEventListener('change', () => {
                const selectedType = select.value;
                const options = [];
                for (let i = 1; i < select.options.length; i++) {
                    options.push(select.options[i].value);
                }
                options.forEach(type => {
                    const element = newElement.querySelector(`[data-type="${type}"]`);
                    if (type === selectedType) {
                        element.classList.remove('hidden');
                        element.querySelector('.form-input').removeAttribute('disabled');
                    } else {
                        element.classList.add('hidden');
                        element.querySelector('.form-input').setAttribute('disabled', 'disabled');
                    }
                });
            });
            newElement.querySelector('#order-up').addEventListener('click', () => {
                const prevElement = newElement.previousElementSibling;
                if (prevElement) {
                    newElements.insertBefore(newElement, prevElement);
                    updateElementOrder();
                }
            });

            newElement.querySelector('#order-down').addEventListener('click', () => {
                const nextElement = newElement.nextElementSibling;
                if (nextElement) {
                    newElements.insertBefore(nextElement, newElement);
                    updateElementOrder();
                }
            });
        });
});

function updateElementOrder() {
    Array.from(newElements.children).forEach((element, index) => {
        element.setAttribute('data-order', index.toString());
        element.id = `element-${index}`;
        const nameInput = element.querySelector(`input[name^="elements["]`);
        const typeSelect = element.querySelector(`select[name^="elements["]`);
        const labels = element.querySelectorAll(`label[for^="elements["]`);
        const contentInputs = element.querySelectorAll(`textarea[name^="elements["], input[name^="elements["], input[type="file"][name^="elements["]`);

        labels.forEach(label => {
            const forAttr = label.getAttribute('for').replace(/\[\d+]/, `[${index}]`);
            label.setAttribute('for', forAttr);
        });

        if (nameInput) {
            nameInput.name= `elements[${index}][name]`;
            nameInput.id = `elements[${index}][name]`;
        }
        if (typeSelect) {
            typeSelect.name = `elements[${index}][type]`;
            typeSelect.id = `elements[${index}][type]`;
        }
        contentInputs.forEach(input => {
            const name = input.name.replace(/\[\d+]/, `[${index}]`);
            input.name = name;
            input.id = name;
        });
    });
}
