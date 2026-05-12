const closeAlt = document.querySelector('.close-alert');
const alert = document.querySelector('.alert');

closeAlt.addEventListener('click', () => {
    const alert = closeAlt.parentElement;
    alert.style.display = 'none';
    console.log('Alert closed');
});
