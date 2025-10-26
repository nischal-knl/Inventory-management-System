document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('search-bar');
  const productCards = document.querySelectorAll('.product-card');

  searchInput.addEventListener('input', () => {
    const query = searchInput.value.trim().toLowerCase();

    productCards.forEach(card => {
      const name = card.querySelector('h2').textContent.toLowerCase();
      if (name.includes(query)) {
        card.style.display = 'flex'; // match found
      } else {
        card.style.display = 'none'; // no match
      }
    });
  });
});
