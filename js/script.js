// =========================================================
// StepStyle - Global JS
// =========================================================

// Newsletter subscribe (front-end demo — connect to a real endpoint later)
function subscribeNewsletter(e) {
  e.preventDefault();
  const input = e.target.querySelector('input[type="email"]');
  if (input && input.value) {
    alert("Thank you for subscribing with " + input.value + "!");
    input.value = "";
  }
  return false;
}

// Update cart item quantity via AJAX (cart.php)
function updateCartQty(cartId, newQty) {
  if (newQty < 1) newQty = 1;
  fetch('update_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `cart_id=${cartId}&quantity=${newQty}`
  }).then(res => res.json()).then(data => {
    if (data.success) {
      location.reload();
    } else {
      alert(data.message || 'Could not update cart.');
    }
  });
}

// Remove item from cart via AJAX
function removeCartItem(cartId) {
  if (!confirm('Remove this item from your cart?')) return;
  fetch('remove_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `cart_id=${cartId}`
  }).then(res => res.json()).then(data => {
    if (data.success) {
      location.reload();
    } else {
      alert(data.message || 'Could not remove item.');
    }
  });
}

// Simple client-side form validation helper
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return true;
  let valid = true;
  form.querySelectorAll('[required]').forEach(field => {
    if (!field.value.trim()) {
      field.classList.add('is-invalid');
      valid = false;
    } else {
      field.classList.remove('is-invalid');
    }
  });
  return valid;
}

// Product gallery thumbnail switcher (product.php)
document.addEventListener('DOMContentLoaded', function () {
  const thumbs = document.querySelectorAll('.thumb-img');
  const mainImg = document.getElementById('mainProductImage');
  thumbs.forEach(thumb => {
    thumb.addEventListener('click', function () {
      if (mainImg) mainImg.src = this.src;
      thumbs.forEach(t => t.classList.remove('active-thumb'));
      this.classList.add('active-thumb');
    });
  });

  // Auto-dismiss alerts after 4s
  document.querySelectorAll('.alert').forEach(alertEl => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
      bsAlert.close();
    }, 4000);
  });

  // ---- Admin panel: mobile sidebar toggle (off-canvas drawer) ----
  const adminSidebar = document.getElementById('adminSidebar');
  if (adminSidebar) {
    const backdrop = document.getElementById('adminSidebarBackdrop');

    // Inject a hamburger button into this page's own top nav bar,
    // so every admin page gets the toggle without editing each file.
    const topNav = document.querySelector('.flex-grow-1 > .navbar');
    if (topNav) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'btn btn-dark btn-sm admin-toggle-btn me-2';
      btn.innerHTML = '<i class="bi bi-list fs-5"></i>';
      topNav.prepend(btn);

      function closeSidebar() {
        adminSidebar.classList.remove('show-mobile');
        backdrop?.classList.remove('show-mobile');
      }
      btn.addEventListener('click', function () {
        adminSidebar.classList.toggle('show-mobile');
        backdrop?.classList.toggle('show-mobile');
      });
      backdrop?.addEventListener('click', closeSidebar);
    }
  }
});
