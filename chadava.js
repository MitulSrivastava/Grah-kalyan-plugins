/**
 * ============================================================
 *  Grah Kalyan — Chadava Page JavaScript (FINAL)
 *  Paste inside <script> tags in a Custom HTML widget
 *  at the BOTTOM of your Chadava page in Elementor
 * ============================================================
 */

let gkCart = {};

// ============================================================
// 1. FIX: Move bar to <body> so position:fixed works in Elementor
//    Elementor containers use CSS transform which breaks fixed.
//    Also removes any duplicate bars.
// ============================================================
function gkInitBar() {
    // Remove ALL existing bars (cleans up duplicates)
    document.querySelectorAll('#gk-total-bar').forEach(el => el.remove());

    // Create a fresh bar directly on <body>
    let bar = document.createElement('div');
    bar.id = 'gk-total-bar';
    bar.innerHTML = `
        <span id="gk-bar-info">0 items • ₹0</span>
        <button id="gk-bar-btn" onclick="gkGoCheckout()">Make Offering 🙏</button>
    `;
    document.body.appendChild(bar); // ✅ Direct body child = fixed works
}


// ============================================================
// 2. CORE AJAX — Uses WC's own /?wc-ajax= endpoint
// ============================================================
function gkUpdateWcCart(productId, quantity) {
    let url = '/?wc-ajax=gk_update_cart';

    return fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(res => res.json())
    .then(data => {
        console.log('GK Cart [product:' + productId + ', qty:' + quantity + ']:', data);
        return data;
    })
    .catch(err => console.error('GK CartError:', err));
}


// ============================================================
// 3. UPDATE UI
// ============================================================
function gkUpdateUI() {
    let total = 0;
    let count = 0;

    document.querySelectorAll('.gk-add-btn').forEach(btn => {
        let id = btn.dataset.id;

        if (gkCart[id]) {
            btn.classList.add('added');
            btn.innerHTML = `
                <div class="gk-qty">
                    <span class="gk-minus" data-id="${id}">−</span>
                    <span class="gk-num">${gkCart[id].qty}</span>
                    <span class="gk-plus" data-id="${id}">+</span>
                </div>
            `;
        } else {
            btn.classList.remove('added');
            btn.innerHTML = 'ADD +';
        }
    });

    Object.values(gkCart).forEach(item => {
        total += item.price * item.qty;
        count += item.qty;
    });

    let barInfo = document.getElementById('gk-bar-info');
    if (barInfo) {
        barInfo.textContent = count + ' items • ₹' + Math.round(total);
    }
}


// ============================================================
// 4. CHECKOUT
// ============================================================
function gkGoCheckout() {
    if (Object.keys(gkCart).length === 0) {
        alert('Please select at least one offering 🙏');
        return;
    }
    window.location.href = '/checkout';
}


// ============================================================
// 5. CLICK HANDLER
// ============================================================
document.addEventListener('click', function(e) {

    // ADD — first click
    let addBtn = e.target.closest('.gk-add-btn');
    if (
        addBtn &&
        !e.target.classList.contains('gk-plus') &&
        !e.target.classList.contains('gk-minus')
    ) {
        let id    = addBtn.dataset.id;
        let price = parseFloat(addBtn.dataset.price || 0);

        if (!gkCart[id]) {
            gkCart[id] = { qty: 1, price: price };
            fetch('/?wc-ajax=add_to_cart', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + id + '&quantity=1'
            });
        }

        gkUpdateUI();
        return;
    }

    // PLUS
    if (e.target.classList.contains('gk-plus')) {
        let id = e.target.dataset.id;
        if (!gkCart[id]) return;
        gkCart[id].qty++;
        gkUpdateWcCart(id, gkCart[id].qty);
        gkUpdateUI();
        return;
    }

    // MINUS
    if (e.target.classList.contains('gk-minus')) {
        let id = e.target.dataset.id;
        if (!gkCart[id]) return;
        gkCart[id].qty--;
        let newQty = gkCart[id].qty;
        if (newQty <= 0) delete gkCart[id];
        gkUpdateWcCart(id, newQty);
        gkUpdateUI();
        return;
    }

});


// ============================================================
// 6. INIT — runs on page load
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    // ONLY run this on pages that actually have Chadava items
    if (document.querySelector('.gk-chadava-wrapper')) {
        gkInitBar();  // Creates ONE clean bar directly on body
        gkUpdateUI();
    }
});
