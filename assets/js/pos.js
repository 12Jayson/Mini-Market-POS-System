let cart = [];
const searchInput = document.getElementById('posSearchInput');
const resultsDiv = document.getElementById('searchResults');
const cartBody = document.getElementById('cartBody');
const finalTotal = document.getElementById('finalTotal');

searchInput.addEventListener('input', async (e) => {
    let q = e.target.value;
    if (q.length < 2) { resultsDiv.innerHTML = ''; return; }

    try {
        const res = await fetch(`/mini-market/process.php?action=search_product&q=${q}`);
        const data = await res.json();
        
        resultsDiv.innerHTML = data.map(p => `
            <div class="suggestion-item" onclick="addToCart(${p.id}, '${p.nombre}', ${p.precio})">
                <span>${p.nombre}</span>
                <strong>$${p.precio}</strong>
            </div>
        `).join('');
    } catch (err) { console.error("Error buscando:", err); }
});

function addToCart(id, nombre, precio) {
    const exists = cart.find(i => i.id === id);
    if (exists) {
        exists.qty++;
    } else {
        cart.push({ id, nombre, precio, qty: 1 });
    }
    renderCart();
    resultsDiv.innerHTML = '';
    searchInput.value = '';
    searchInput.focus();
}

function renderCart() {
    cartBody.innerHTML = cart.map((item, index) => `
        <tr>
            <td>${item.nombre}</td>
            <td>$${item.precio.toFixed(2)}</td>
            <td><input type="number" value="${item.qty}" onchange="updateQty(${index}, this.value)"></td>
            <td>$${(item.qty * item.precio).toFixed(2)}</td>
            <td><button class="btn-danger" onclick="removeFromCart(${index})">X</button></td>
        </tr>
    `).join('');
    
    let total = cart.reduce((acc, item) => acc + (item.qty * item.precio), 0);
    finalTotal.innerText = total.toFixed(2);
}

function updateQty(index, val) {
    cart[index].qty = parseInt(val);
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}