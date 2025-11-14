setTimeout(() => {
    const popup = document.getElementById('popup');
    if (popup && popup.classList.contains('show')) {
        popup.classList.remove('show');
    }
}, 3000);