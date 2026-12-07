document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-dismiss]');

    button?.closest('.status')?.remove();
});
