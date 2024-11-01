import {Modal} from "flowbite";

const target = document.getElementById('new-setting-modal');

const modalOptions = {
    backdrop: 'dynamic',
    backdropClasses: 'bg-redshift-100/50 fixed inset-0 z-40',
}
const modal = new Modal(target, modalOptions);
document.getElementById('new-setting').addEventListener('click', () => {
    modal.toggle();
});
