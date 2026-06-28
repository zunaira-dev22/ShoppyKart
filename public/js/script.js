document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {

      document.getElementById('modalProductEmoji').textContent = this.dataset.emoji;
      document.getElementById('modalProductEmoji').style.backgroundColor = this.dataset.bgcolor;
      document.getElementById('modalBrand').textContent        = this.dataset.name;
      document.getElementById('modalProductName').textContent  = this.dataset.name;
      document.getElementById('modalProductPrice').textContent = '$' + this.dataset.price;

      const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

      fetch('/cart/add', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
          product_id: this.dataset.id,
          name:       this.dataset.name,
          brand:      this.dataset.brand,
          price:      this.dataset.price,
          emoji:      this.dataset.emoji,
          bg_color:   this.dataset.bgcolor,
        })
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          const badge = document.getElementById('cart-badge');
          if (badge) badge.textContent = data.count;

          document.getElementById('modal-cart-count').textContent = data.count;

          new bootstrap.Modal(document.getElementById('cartModal')).show();
        }
      });
    });
  });
});