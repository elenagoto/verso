document.addEventListener("click", (event) => {
    const button = event.target.closest("[data-dismiss]");

    button?.closest(".status")?.remove();
});

document.addEventListener("submit", (event) => {
    const message = event.target.dataset.confirm;

    if (message && !confirm(message)) {
        event.preventDefault();
    }
});
