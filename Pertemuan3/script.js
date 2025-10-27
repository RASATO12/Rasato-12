function filterProducts() {
    const input = document.getElementById('search').value.toLowerCase();
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        const name = card.querySelector('.product-name').textContent.toLowerCase();
        if (name.includes(input)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
