<?php 
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php'; 

if (session_status() === PHP_SESSION_NONE) session_start();
$nombreCajero = $_SESSION['username'] ?? 'Cajero'; 
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>🛍️ Nueva Venta</h1>
        <p>Cajero: <strong><?php echo htmlspecialchars($nombreCajero); ?></strong></p> 
    </div>

    <div class="table-container">
        <div class="pos-search-box" style="position: relative; margin-bottom:20px;">
            <input type="text" id="scanner" class="search-bar" autofocus placeholder="Escanee código o busque nombre...">
            <div id="resultados-busqueda" class="search-dropdown"></div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>PRODUCTO</th>
                    <th>PRECIO</th>
                    <th style="text-align: center;">CANTIDAD</th>
                    <th style="text-align: right;">SUBTOTAL</th>
                    <th style="text-align: center;">ACCIÓN</th>
                </tr>
            </thead>
            <tbody id="carrito-body"></tbody>
        </table>

        <div class="pos-total-section" style="text-align: right; margin-top: 20px;">
            <span id="total-monto" style="color: #27ae60; font-size: 3.5rem; font-weight: bold;">$0.00</span>
        </div>

        <button onclick="prepararCobro()" class="btn-cobrar" style="width:100%; padding:20px; background:#27ae60; color:white; border:none; border-radius:10px; font-size:1.5rem; font-weight:bold; cursor:pointer;">COBRAR (F2)</button>
    </div>
</div>

<div id="modal-cobro" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:1000;">
    <div class="modal-content" style="background:white; padding:30px; border-radius:15px; width:500px;">
        <h2 style="margin-top:0;">Confirmar Cobro</h2>
        <div id="lista-productos-modal" style="margin-bottom:20px; max-height:150px; overflow-y:auto;"></div>
        
        <div style="background:#f8f9fa; padding:20px; border-radius:10px;">
            <div style="display:flex; justify-content:space-between; font-size:1.8rem; font-weight:bold;">
                <span>TOTAL:</span> <span id="modal-total">$0.00</span>
            </div>
            <div style="margin:15px 0;">
                <label>Efectivo Cliente:</label>
                <input type="number" id="pago-cliente" step="0.01" style="width:100%; padding:10px; font-size:2rem; text-align:center;">
            </div>
            <div style="display:flex; justify-content:space-between; font-size:1.8rem; color:#27ae60; font-weight:bold;">
                <span>CAMBIO:</span> <span id="modal-cambio">$0.00</span>
            </div>
        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">
            <button onclick="cerrarModal()" style="flex:1; padding:12px;">Volver</button>
            <button id="btn-finalizar" onclick="procesarVenta()" disabled style="flex:2; padding:12px; background:#27ae60; color:white; border:none; border-radius:8px; font-weight:bold;">FINALIZAR</button>
        </div>
    </div>
</div>

<script>
let carrito = [];

// --- MEJORA PARA ESCÁNER: Detectar ENTER automático ---
document.getElementById('scanner').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const query = this.value.trim();
        if (query.length > 0) {
            fetch(`api/buscar_producto.php?q=${encodeURIComponent(query)}`)
                .then(r => r.json())
                .then(res => {
                    // Si el escáner encuentra una coincidencia exacta, se añade solo
                    if (res.success && res.data.length === 1) {
                        const p = res.data[0];
                        if (parseInt(p.stock) > 0) {
                            agregarAlCarrito(p);
                            this.value = ''; // Limpiar campo
                            document.getElementById('resultados-busqueda').innerHTML = '';
                        } else {
                            alert("❌ Producto sin stock");
                        }
                    }
                });
        }
    }
});

// BUSCADOR POR INPUT (Para búsqueda manual por nombre)
document.getElementById('scanner').addEventListener('input', function() {
    const q = this.value.trim();
    if (q.length > 1) {
        fetch(`api/buscar_producto.php?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(res => {
                const divRes = document.getElementById('resultados-busqueda');
                divRes.innerHTML = '';
                if (res.success && res.data) {
                    res.data.forEach(p => {
                        const item = document.createElement('div');
                        item.style = "padding:12px; border-bottom:1px solid #eee; cursor:pointer;";
                        item.innerHTML = `<span>${p.nombre} <strong>(Stock: ${p.stock})</strong></span> <strong style="float:right;">$${p.precio}</strong>`;
                        item.onclick = () => {
                            if (parseInt(p.stock) <= 0) {
                                alert("❌ ERROR: Este producto no tiene existencias.");
                                return;
                            }
                            agregarAlCarrito(p);
                            divRes.innerHTML = '';
                            document.getElementById('scanner').value = '';
                        };
                        divRes.appendChild(item);
                    });
                }
            });
    }
});

function agregarAlCarrito(p) {
    const existe = carrito.find(i => i.id === p.id);
    if(existe) {
        if (existe.cantidad + 1 > p.stock) {
            alert(`⚠️ Solo quedan ${p.stock} en stock.`);
            return;
        }
        existe.cantidad++;
    } else {
        carrito.push({
            id: p.id, 
            nombre: p.nombre, 
            precio: parseFloat(p.precio), 
            cantidad: 1, 
            stock_max: parseInt(p.stock)
        });
    }
    renderizar();
}

function cambiarCantidad(idx, valor) {
    const n = parseInt(valor);
    if (n > carrito[idx].stock_max) {
        alert(`❌ Stock insuficiente (Máximo: ${carrito[idx].stock_max})`);
        renderizar();
        return;
    }
    if (n > 0) {
        carrito[idx].cantidad = n;
        renderizar();
    }
}

function renderizar() {
    const body = document.getElementById('carrito-body');
    body.innerHTML = '';
    let total = 0;
    carrito.forEach((p, idx) => {
        const sub = p.precio * p.cantidad;
        total += sub;
        body.innerHTML += `<tr>
            <td>${p.nombre}</td>
            <td>$${p.precio.toFixed(2)}</td>
            <td align="center">
                <input type="number" value="${p.cantidad}" min="1" onchange="cambiarCantidad(${idx}, this.value)" style="width:70px; text-align:center;">
            </td>
            <td align="right"><strong>$${sub.toFixed(2)}</strong></td>
            <td align="center"><button onclick="carrito.splice(${idx},1);renderizar()" style="color:red; border:none; background:none; cursor:pointer;">&times;</button></td>
        </tr>`;
    });
    document.getElementById('total-monto').innerText = `$${total.toFixed(2)}`;
}

function prepararCobro() {
    const total = parseFloat(document.getElementById('total-monto').innerText.replace('$',''));
    if(total <= 0) return;
    
    const listaModal = document.getElementById('lista-productos-modal');
    listaModal.innerHTML = '';
    carrito.forEach(p => {
        listaModal.innerHTML += `<div style="display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #eee;">
            <span>${p.nombre} (x${p.cantidad})</span>
            <span>$${(p.precio * p.cantidad).toFixed(2)}</span>
        </div>`;
    });

    document.getElementById('modal-total').innerText = `$${total.toFixed(2)}`;
    document.getElementById('modal-cobro').style.display = 'flex';
    document.getElementById('pago-cliente').focus();
}

document.getElementById('pago-cliente').addEventListener('input', function() {
    const total = parseFloat(document.getElementById('modal-total').innerText.replace('$',''));
    const pago = parseFloat(this.value) || 0;
    document.getElementById('modal-cambio').innerText = `$${Math.max(0, pago - total).toFixed(2)}`;
    document.getElementById('btn-finalizar').disabled = (pago < total);
});

function cerrarModal() { document.getElementById('modal-cobro').style.display = 'none'; }

function procesarVenta() {
    const btn = document.getElementById('btn-finalizar');
    btn.disabled = true;
    btn.innerText = "Procesando...";

    fetch('api/procesar_pago.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ 
            total: parseFloat(document.getElementById('modal-total').innerText.replace('$','')), 
            productos: carrito 
        })
    }).then(r => r.json()).then(res => {
        if(res.success) { 
            alert("✅ Venta Guardada Correctamente"); 
            location.reload(); 
        } else { 
            alert("❌ Error: " + res.error); 
            btn.disabled = false;
            btn.innerText = "FINALIZAR";
        }
    });
}

// Atajo de teclado para Cobrar (F2)
window.addEventListener('keydown', function(e) {
    if (e.key === 'F2') {
        prepararCobro();
    }
});
</script>