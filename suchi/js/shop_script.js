document.addEventListener('DOMContentLoaded', () => {
  const userMenu = document.querySelector('.user-menu');
  const dropdown = document.querySelector('.dropdown');

  userMenu.addEventListener('click', () => {
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  });

  document.addEventListener('click', e => {
    if (!userMenu.contains(e.target)) dropdown.style.display = 'none';
  });

  // Handle quantity buttons and card clicks
  const cards = document.querySelectorAll('.product-card');
  cards.forEach(card => {
    const id = card.dataset.id;
    const minus = card.querySelector('.minus');
    const plus = card.querySelector('.plus');
    const qtyInput = card.querySelector('.quantity');
    const max = parseInt(qtyInput.max);

    minus.addEventListener('click', e => {
      e.stopPropagation();
      qtyInput.value = Math.max(1, parseInt(qtyInput.value) - 1);
    });

    plus.addEventListener('click', e => {
      e.stopPropagation();
      qtyInput.value = Math.min(max, parseInt(qtyInput.value) + 1);
    });


    // Add click listener only on the product image
    const img = card.querySelector('img');
    img.addEventListener('click', e => {
      e.stopPropagation(); // prevent event bubbling
      window.location.href = `view_product_user.php?id=${id}`;
    });
  });

  // Add to cart button handler stays the same
  document.querySelectorAll('.add-cart').forEach(button => {
    button.addEventListener('click', function (e) {
      e.stopPropagation(); // prevent card click

      const card = this.closest('.product-card');
      const productId = card.getAttribute('data-id');
      const productName = card.querySelector('h2').textContent;
      const productPrice = parseFloat(
        card.querySelector('.price').textContent.replace('Rs', '').replace(/,/g, '').trim()
      );
      const quantity = parseInt(card.querySelector('.quantity').value);

      fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          product_id: productId,
          name: productName,
          price: productPrice,
          quantity: quantity
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Item added to cart!');
          document.querySelector('.cart-count').textContent = data.total_items;
        } else {
          alert(data.message || 'No more stock available.');
        }
      })
      .catch(() => alert('Network error. Please try again.'));
    });
  });
});
