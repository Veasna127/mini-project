@extends('Layout.header')
@section('content')
    <main class="max-w-7xl mx-auto px-6 py-12 min-h-[calc(100vh-160px)]">
        <h1 class="text-4xl font-bold tracking-tighter text-on-surface mb-10">Your Cart</h1>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Cart Items List -->
            <div class="lg:col-span-8 space-y-6" id="cartItemsContainer">
                <!-- Empty state -->
                <div id="cartEmpty" class="hidden flex-col items-center justify-center py-24 text-center">
                    <span class="material-symbols-outlined text-7xl text-on-surface-variant/30 mb-6">shopping_bag</span>
                    <p class="text-xl font-bold text-on-surface-variant/60 mb-2">Your cart is empty</p>
                    <p class="text-on-surface-variant/40 mb-8">Add something delicious from the menu.</p>
                    <a href="{{ route('menu') }}"
                        class="px-6 py-3 bg-primary text-on-primary font-bold rounded-lg hover:opacity-90 transition-all flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Back to Menu
                    </a>
                </div>
                <!-- Items rendered by JS -->
                <div id="cartItemsList"></div>
            </div>

            <!-- Order Summary -->
            <aside class="lg:col-span-4 sticky top-28">
                <div class="bg-surface-container border border-outline-variant rounded-lg p-8">
                    <h2 class="text-xl font-bold tracking-tight text-on-surface mb-6">Order Summary</h2>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between items-center text-on-surface-variant">
                            <span>Subtotal</span>
                            <span class="text-on-surface" id="summarySubtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-on-surface-variant">
                            <span>Shipping</span>
                            <span class="text-on-surface">$5.00</span>
                        </div>
                        <div class="flex justify-between items-center text-on-surface-variant">
                            <span>Estimated Tax (8%)</span>
                            <span class="text-on-surface" id="summaryTax">$0.00</span>
                        </div>
                        <div class="pt-4 border-t border-outline-variant flex justify-between items-center">
                            <span class="text-lg font-bold text-on-surface">Total</span>
                            <span class="text-2xl font-bold text-primary" id="summaryTotal">$0.00</span>
                        </div>
                    </div>
                    <button id="checkoutBtn" onclick="placeOrder()"
                        class="w-full py-4 bg-primary text-on-primary font-bold rounded hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                        Proceed to Checkout
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <div class="mt-6 flex flex-col gap-3">
                        <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                            <span class="material-symbols-outlined text-sm text-tertiary">verified</span>
                            Secure encryption enabled
                        </div>
                        <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                            <span class="material-symbols-outlined text-sm">local_shipping</span>
                            Standard shipping: 2-4 business days
                        </div>
                    </div>
                </div>
                <div class="mt-6 p-4 rounded-lg bg-surface-container-low border border-dashed border-outline-variant">
                    <label class="block text-xs font-medium text-on-surface-variant mb-2 uppercase tracking-widest">Promo
                        Code</label>
                    <div class="flex gap-2">
                        <input id="promoInput"
                            class="flex-1 bg-background border border-outline-variant rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 text-on-surface"
                            placeholder="Enter code" type="text" />
                        <button onclick="applyPromo()"
                            class="px-4 py-2 border border-outline-variant rounded text-sm hover:bg-surface-container-high transition-colors">Apply</button>
                    </div>
                    <p id="promoMsg" class="text-xs mt-2 hidden"></p>
                </div>
            </aside>
        </div>
    </main>

    <!-- ===== SUCCESS TOAST ===== -->
    <div id="toast"
        class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 bg-surface-container border border-outline-variant rounded-full px-6 py-3 flex items-center gap-3 shadow-lg transition-all duration-300 opacity-0 pointer-events-none translate-y-4">
        <span class="material-symbols-outlined text-primary text-sm"
            style="font-variation-settings:'FILL' 1;">check_circle</span>
        <span id="toastMsg" class="text-sm font-medium text-on-background"></span>
    </div>

    <script>
        const CART_KEY = 'obsidian_cart';
        let promoApplied = false;

        function loadCart() {
            try {
                return JSON.parse(localStorage.getItem(CART_KEY)) || [];
            } catch {
                return [];
            }
        }

        function saveCart(cart) {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        }

        function renderCart() {
            const cart = loadCart();
            const list = document.getElementById('cartItemsList');
            const empty = document.getElementById('cartEmpty');

            if (cart.length === 0) {
                list.innerHTML = '';
                empty.classList.remove('hidden');
                empty.classList.add('flex');
                updateSummary(cart);
                return;
            }

            empty.classList.add('hidden');
            empty.classList.remove('flex');

            list.innerHTML = cart.map((item, idx) => `
        <div class="flex flex-col sm:flex-row gap-6 p-6 bg-surface-container border border-outline-variant rounded-lg group transition-all hover:border-outline">
            <div class="w-full sm:w-32 h-32 overflow-hidden rounded bg-surface-container-highest border border-outline-variant shrink-0">
                <img class="w-full h-full object-cover grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-500"
                    src="${item.img}" alt="${item.name}" />
            </div>
            <div class="flex-1 flex flex-col justify-between py-1">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-bold text-on-surface tracking-tight">${item.name}</h3>
                        <p class="text-on-surface-variant text-sm">$${item.price.toFixed(2)} each</p>
                    </div>
                    <button onclick="removeItem(${idx})" class="text-on-surface-variant hover:text-error transition-colors">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>
                <div class="flex justify-between items-end mt-4">
                    <div class="flex items-center border border-outline-variant rounded overflow-hidden">
                        <button onclick="changeQty(${idx}, -1)" class="px-3 py-1 hover:bg-surface-container-high text-on-surface-variant transition-colors">
                            <span class="material-symbols-outlined text-sm">remove</span>
                        </button>
                        <span class="px-4 py-1 text-sm font-medium border-x border-outline-variant bg-surface-container-low">${item.qty}</span>
                        <button onclick="changeQty(${idx}, 1)" class="px-3 py-1 hover:bg-surface-container-high text-on-surface-variant transition-colors">
                            <span class="material-symbols-outlined text-sm">add</span>
                        </button>
                    </div>
                    <p class="text-lg font-bold text-primary">$${(item.price * item.qty).toFixed(2)}</p>
                </div>
            </div>
        </div>
    `).join('');

            updateSummary(cart);
        }

        function updateSummary(cart) {
            const sub = cart.reduce((s, i) => s + i.price * i.qty, 0);
            const shipping = cart.length > 0 ? 5.00 : 0;
            const tax = sub * 0.08;
            const discount = promoApplied ? sub * 0.1 : 0;
            const total = sub + shipping + tax - discount;

            document.getElementById('summarySubtotal').textContent = '$' + sub.toFixed(2);
            document.getElementById('summaryTax').textContent = '$' + tax.toFixed(2);
            document.getElementById('summaryTotal').textContent = '$' + total.toFixed(2);
        }

        function changeQty(idx, delta) {
            const cart = loadCart();
            cart[idx].qty += delta;
            if (cart[idx].qty <= 0) cart.splice(idx, 1);
            saveCart(cart);
            renderCart();
        }

        function removeItem(idx) {
            const cart = loadCart();
            cart.splice(idx, 1);
            saveCart(cart);
            renderCart();
        }

        function applyPromo() {
            const code = document.getElementById('promoInput').value.trim().toUpperCase();
            const msg = document.getElementById('promoMsg');
            msg.classList.remove('hidden');
            if (code === 'OBSIDIAN10') {
                promoApplied = true;
                msg.textContent = '10% discount applied!';
                msg.className = 'text-xs mt-2 text-primary font-bold';
                renderCart();
            } else {
                promoApplied = false;
                msg.textContent = 'Invalid promo code.';
                msg.className = 'text-xs mt-2 text-error';
            }
        }

        function placeOrder() {
            const cart = loadCart();
            if (cart.length === 0) return;
            const sub = cart.reduce((s, i) => s + i.price * i.qty, 0);
            const total = (sub * 1.08 + 5).toFixed(2);
            localStorage.removeItem(CART_KEY);
            showToast('Order placed! Total: $' + total + ' — Thank you!');
            setTimeout(() => {
                renderCart();
            }, 400);
        }

        let toastTimer;

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').textContent = msg;
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(-50%) translateY(0)';
            toast.style.pointerEvents = 'auto';
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(1rem)';
                toast.style.pointerEvents = 'none';
            }, 3500);
        }

        // Boot
        renderCart();
    </script>
@endsection
