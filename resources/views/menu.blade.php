@extends('Layout.header')
@section('content')
<main class="pt-24 pb-16 px-6 max-w-7xl mx-auto">
        <!-- Hero Title Section -->
        <div class="mb-12">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tighter text-on-background mb-4">Precision Brewing
            </h1>
            <p class="text-on-surface-variant max-w-2xl text-lg">Every bean measured, every temperature controlled.
                Experience the Obsidian standard in every cup and bite.</p>
        </div>
        <!-- Filter System -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-12 items-end">
            <!-- Search & Categories -->
            <div class="lg:col-span-8 flex flex-col md:flex-row gap-4">
                <div class="relative flex-grow">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input id="searchInput"
                        class="w-full bg-surface-container border border-outline-variant rounded-lg pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary text-on-background placeholder:text-on-surface-variant"
                        placeholder="Search our menu..." type="text" />
                </div>
                <div class="flex bg-surface-container border border-outline-variant p-1 rounded-lg" id="categoryBtns">
                    <button data-cat="all"
                        class="px-6 py-2 rounded-md bg-primary text-on-primary font-medium transition-all">All</button>
                    <button data-cat="drinks"
                        class="px-6 py-2 rounded-md hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface transition-all">Drinks</button>
                    <button data-cat="food"
                        class="px-6 py-2 rounded-md hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface transition-all">Food</button>
                    <button data-cat="desserts"
                        class="px-6 py-2 rounded-md hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface transition-all">Desserts</button>
                </div>
            </div>
            <!-- Price Range -->
            <div class="lg:col-span-4 bg-surface-container border border-outline-variant p-4 rounded-lg">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-medium text-on-surface-variant uppercase tracking-widest">Price
                        Range</span>
                    <span class="text-xs font-bold text-primary" id="priceLabel">$4.00 - $18.00</span>
                </div>
                <input id="priceRange" class="w-full accent-primary bg-outline-variant rounded-lg h-1" max="25" min="4"
                    value="25" type="range" />
            </div>
        </div>
        <!-- Menu Grid -->
        <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <!-- Item 1: Espresso -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="drinks" data-price="4.50" data-name="Espresso" data-desc="Precision-pulled double shot of our signature dark roast blend. Our espresso is crafted from single-origin beans, roasted in-house weekly. Extracted at exactly 93°C for 27 seconds to achieve the perfect crema and flavor balance." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuBfstTeiLtWoRGbsMTH1QwJzU4QBFdqpIxRRSA9VKA9nmMOeLuP-2cOHtY1SVt_XWtT7ktYGc2dddj-RTtVEB189WEkWRE69pSoFhjDwWwQ1i3YcWf5pAi2rIPScqMvDTanApgIcIyxHFS6saDWo6KrCQpTDvwuBzHRF1mz9P3XCjftNVNMDYnazrhH0txk9WbEPpAoOdeMcoI-j2OThE3ZHEFpooeibV_OOJP0rmBLYb95ZJ18gqPs1B9Y8ZSoo9YDw_bffcyipQHL">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBfstTeiLtWoRGbsMTH1QwJzU4QBFdqpIxRRSA9VKA9nmMOeLuP-2cOHtY1SVt_XWtT7ktYGc2dddj-RTtVEB189WEkWRE69pSoFhjDwWwQ1i3YcWf5pAi2rIPScqMvDTanApgIcIyxHFS6saDWo6KrCQpTDvwuBzHRF1mz9P3XCjftNVNMDYnazrhH0txk9WbEPpAoOdeMcoI-j2OThE3ZHEFpooeibV_OOJP0rmBLYb95ZJ18gqPs1B9Y8ZSoo9YDw_bffcyipQHL" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$4.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Espresso</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Precision-pulled double shot of our signature dark roast blend.</p>
                    <button onclick="addToCart('Espresso', 4.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2 group/btn">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 2: Latte -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="drinks" data-price="5.50" data-name="Latte" data-desc="Velvety steamed milk poured over our concentrated espresso base. Our latte uses whole milk steamed to 65°C for that signature microfoam. Ask for oat, almond, or soy at no extra charge." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuBLlXrIo_1LfUYwOdECN2ZVFGXYr4bYJod95gbAJwPJjMoeKwpuGJruxmtEEZYLaEW0cT5D70xdtUtgQ1jypPRrWDI7ibsu9IHgulYMKznU4ve_hIk5-BXafh-rZuLWngYAlkQMmLVtFD6oMZzvmEH8VSma3y2xVXWg5o7ghmcOc1vjeIb0jgRkALA3kXnkNSU4LFOgGn-qsvNl3-0ncbyvqAMFIBvghzWt4pUo3X8GX94iuG_dTgrW1Wvyl79ChS4Vc6NFlzp6nee7">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLlXrIo_1LfUYwOdECN2ZVFGXYr4bYJod95gbAJwPJjMoeKwpuGJruxmtEEZYLaEW0cT5D70xdtUtgQ1jypPRrWDI7ibsu9IHgulYMKznU4ve_hIk5-BXafh-rZuLWngYAlkQMmLVtFD6oMZzvmEH8VSma3y2xVXWg5o7ghmcOc1vjeIb0jgRkALA3kXnkNSU4LFOgGn-qsvNl3-0ncbyvqAMFIBvghzWt4pUo3X8GX94iuG_dTgrW1Wvyl79ChS4Vc6NFlzp6nee7" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$5.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Latte</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Velvety steamed milk poured over our concentrated espresso base.</p>
                    <button onclick="addToCart('Latte', 5.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 3: Avocado Toast -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="food" data-price="14.00" data-name="Avocado Toast" data-desc="Sourdough, smashed Hass avocado, radish, and red pepper flakes. Our sourdough is baked daily on-site. Topped with fresh Hass avocados, thinly sliced watermelon radish, chili flakes, lemon zest, and finishing sea salt." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuBO5DNj-sBUSvTik-yfVoNsvtWue7-HjUz5uyE_CNF0o8t00wpzUsNteuM1PBRwqJMQXUSSDynSdnwN2UNS5A08yk5KaSuSLfdAStus2PlnCjfCfmdWwYbxoSBuhJ5wQ90dzRFhO3yY8n8-TW0hxsE2GBmEE0Xw4RSyiWDN9guQ2UMypDOZYJrYcg0bSy_OoJSWW52X6YHZn60g_WzMk11-05WyeEmsKqnX3iG3m2-Y5jgzcSNQTjO0vZUBLzbYhctRx1eDnfE_JqiC">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBO5DNj-sBUSvTik-yfVoNsvtWue7-HjUz5uyE_CNF0o8t00wpzUsNteuM1PBRwqJMQXUSSDynSdnwN2UNS5A08yk5KaSuSLfdAStus2PlnCjfCfmdWwYbxoSBuhJ5wQ90dzRFhO3yY8n8-TW0hxsE2GBmEE0Xw4RSyiWDN9guQ2UMypDOZYJrYcg0bSy_OoJSWW52X6YHZn60g_WzMk11-05WyeEmsKqnX3iG3m2-Y5jgzcSNQTjO0vZUBLzbYhctRx1eDnfE_JqiC" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$14.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Avocado Toast</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Sourdough, smashed Hass avocado, radish, and red pepper flakes.</p>
                    <button onclick="addToCart('Avocado Toast', 14.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 4: Tiramisu -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="desserts" data-price="9.00" data-name="Tiramisu" data-desc="Classic Italian layers with espresso-soaked ladyfingers and cream. Made fresh each morning using Savoiardi biscuits, strong espresso, mascarpone, and a dusting of Valrhona cocoa. Contains eggs and alcohol." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuAIo8jsN4hloKue9V-Xve6jwPaQ1cS9FOsQ9k239j4bF4Ys7s1Z1VBZap2MZ75fcAuwBCluGN_7QW0B9fCIJg6lqzkd39CHf25-LI3jnbzsYClceizUi9pXyduSI7vEoTpyyk0wWz1xAAKiaGVBilgKPtt3x9YCaKMLTvaSrzzg7Z-R4AuKqnKwtrKLMBp0qXJBNAcqYeQRcU6V8stdtWLPA3g85x1h3Il1ygEnm3YwZnR3dhNTWjMQcJxXwyWIAPQnBrFIuiMs3JgE">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIo8jsN4hloKue9V-Xve6jwPaQ1cS9FOsQ9k239j4bF4Ys7s1Z1VBZap2MZ75fcAuwBCluGN_7QW0B9fCIJg6lqzkd39CHf25-LI3jnbzsYClceizUi9pXyduSI7vEoTpyyk0wWz1xAAKiaGVBilgKPtt3x9YCaKMLTvaSrzzg7Z-R4AuKqnKwtrKLMBp0qXJBNAcqYeQRcU6V8stdtWLPA3g85x1h3Il1ygEnm3YwZnR3dhNTWjMQcJxXwyWIAPQnBrFIuiMs3JgE" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$9.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Tiramisu</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Classic Italian layers with espresso-soaked ladyfingers and cream.</p>
                    <button onclick="addToCart('Tiramisu', 9.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 5: Cold Brew -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="drinks" data-price="6.00" data-name="Cold Brew" data-desc="Steeped for 18 hours for a smooth, low-acid finish. Our cold brew uses a 1:8 coffee-to-water ratio of coarsely ground single-origin Ethiopian beans. Steeped cold for 18 hours then filtered twice for perfect clarity." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuBXHSPqId2agIJe2091Es04V9umJqFWu6xstz7Mx96yuiGuEMQQEbseVeHWjgOY2czJqr08BIPNCGRkWlAe-ynoi3EcaleylcMEuH2XaVnxFgJ-_LyMfblQ-w9sWumaHJUAzYVz2yBhMzSVZItQx5g6AnIlN6TbrUjDCuqse89E_N7wGN6Kcdwtw_e3dgzS4DXyM_4_xWbz3LOX-c5evbS_FcreatNB6CtNe0GyXFKxXQyQ_l6MQ1r2_yib_3vNTMWAL44z5HHkZeNX">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXHSPqId2agIJe2091Es04V9umJqFWu6xstz7Mx96yuiGuEMQQEbseVeHWjgOY2czJqr08BIPNCGRkWlAe-ynoi3EcaleylcMEuH2XaVnxFgJ-_LyMfblQ-w9sWumaHJUAzYVz2yBhMzSVZItQx5g6AnIlN6TbrUjDCuqse89E_N7wGN6Kcdwtw_e3dgzS4DXyM_4_xWbz3LOX-c5evbS_FcreatNB6CtNe0GyXFKxXQyQ_l6MQ1r2_yib_3vNTMWAL44z5HHkZeNX" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$6.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Cold Brew</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Steeped for 18 hours for a smooth, low-acid finish.</p>
                    <button onclick="addToCart('Cold Brew', 6.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 6: Breakfast Burrito -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="food" data-price="12.50" data-name="Breakfast Burrito" data-desc="Chorizo, eggs, potato, and house-made salsa verde. A hearty flour tortilla stuffed with spiced house chorizo, scrambled organic eggs, crispy potatoes, melted jack cheese, and our signature green salsa. Served warm." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuDeD81jRNkzbjnCRwyXkxPX_5t2pnDkW0_7rw9jc1FTa55W_fEovIPCDLBaJPZ_GOsLYC7A24Cvu6q4RqO2Aou5MWNHhoaX__OTppeoAMNygbBDva3HoyvFp71jParndStjuPS-xnXtz2tDr1LSIXrQOOFoZaUjdKA8Ic_1fPUjXM_WiQ4LYtD3ZxY32SD5Mk9vTrvU0CgeAhIu1Fx4Aod4tbSXH0S6If_gwEBMF_maWNQ6WpQEq8At5LlGy2tMMjLXlbnH6XBBqaTs">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDeD81jRNkzbjnCRwyXkxPX_5t2pnDkW0_7rw9jc1FTa55W_fEovIPCDLBaJPZ_GOsLYC7A24Cvu6q4RqO2Aou5MWNHhoaX__OTppeoAMNygbBDva3HoyvFp71jParndStjuPS-xnXtz2tDr1LSIXrQOOFoZaUjdKA8Ic_1fPUjXM_WiQ4LYtD3ZxY32SD5Mk9vTrvU0CgeAhIu1Fx4Aod4tbSXH0S6If_gwEBMF_maWNQ6WpQEq8At5LlGy2tMMjLXlbnH6XBBqaTs" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$12.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Breakfast Burrito</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Chorizo, eggs, potato, and house-made salsa verde.</p>
                    <button onclick="addToCart('Breakfast Burrito', 12.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 7: Matcha Latte -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="drinks" data-price="6.50" data-name="Matcha" data-desc="Ceremonial grade whisked matcha with silky oat milk. We source our matcha from Uji, Japan. Stone-ground to a fine powder and whisked with a bamboo chasen before being combined with house-made oat milk steamed to 65°C." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuA7-BPSRmgDYDd-71IPruG39PDg64EV-ontd8J4Dexxqo73U0ASF7iJ2RGscdq_c89jEiGv_d6xv0FUEQOYOth93Jl9uLC_gipWzvQg7G7tILo9DrycRLxJnSCQAPloMXOm-q9C_dmWLXlMwuqSNp_tUK8izdaqShc0gj1S2tT_sQ4IS9YbUcuKe7jy7y8B-tKBIS3mdB9Fp5NPifjwH0YgFeWkg12Om_n8JMW2zVeMohCveG2raJBtQAOnomg0w9B7CzWzlJfvAz2G">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7-BPSRmgDYDd-71IPruG39PDg64EV-ontd8J4Dexxqo73U0ASF7iJ2RGscdq_c89jEiGv_d6xv0FUEQOYOth93Jl9uLC_gipWzvQg7G7tILo9DrycRLxJnSCQAPloMXOm-q9C_dmWLXlMwuqSNp_tUK8izdaqShc0gj1S2tT_sQ4IS9YbUcuKe7jy7y8B-tKBIS3mdB9Fp5NPifjwH0YgFeWkg12Om_n8JMW2zVeMohCveG2raJBtQAOnomg0w9B7CzWzlJfvAz2G" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$6.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Matcha</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Ceremonial grade whisked matcha with silky oat milk.</p>
                    <button onclick="addToCart('Matcha', 6.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 8: Lava Cake -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="desserts" data-price="11.00" data-name="Chocolate Lava Cake" data-desc="Decadent dark chocolate cake with a molten center. Baked to order using 70% Valrhona dark chocolate. The molten core is achieved by precision oven timing. Served with powdered sugar and an edible violet garnish." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuDjfevyCCnRkU3p6UtBe6qBhov-h6Q7yw7UpecEEZl24k0CdrxoEV2WjFjmcG12bvmwKmSiaPBQzK2ilavvkS9xHtiDm9ESm0-GJhCGB73ELp-KPUgOjTmBEUlPODTSwSiHCvWZqQ97TnxJp4BlVQbMmHatizkooM96qrgeCZyarkn6s9jbQzL4pOWHc6qV3IfpTCybrKQQS8a_OOT5RGjKARZEeV2zSsxiiPyb9D5uwmDgklJEznxget5xV1we6LZJ1p0px5As7Rwv">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDjfevyCCnRkU3p6UtBe6qBhov-h6Q7yw7UpecEEZl24k0CdrxoEV2WjFjmcG12bvmwKmSiaPBQzK2ilavvkS9xHtiDm9ESm0-GJhCGB73ELp-KPUgOjTmBEUlPODTSwSiHCvWZqQ97TnxJp4BlVQbMmHatizkooM96qrgeCZyarkn6s9jbQzL4pOWHc6qV3IfpTCybrKQQS8a_OOT5RGjKARZEeV2zSsxiiPyb9D5uwmDgklJEznxget5xV1we6LZJ1p0px5As7Rwv" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$11.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Chocolate Lava Cake</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Decadent dark chocolate cake with a molten center.</p>
                    <button onclick="addToCart('Chocolate Lava Cake', 11.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 9: Almond Croissant -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="food" data-price="5.50" data-name="Almond Croissant" data-desc="Flaky, butter pastry filled with sweet almond frangipane. Laminated with European-style butter over three days, then filled with house-made almond cream. Topped with sliced almonds and a dusting of powdered sugar." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuCawWVcVldXpIJaAtaqIRNGOpKFh-oO3fhkvMKFITfCf7qdVrLZn4-M-QcBrRLvt6T6GlL6NCEwPIa2YnKt1JCNEFhbvkTL-LX6Q_vQrsMK7fkwnIDptFeh3jpHIamtkR8rFn6tyPcHDA89mPJcK9TIs4hcvkHuVRHDYe86nUfODMnAGoD-5KPYhUR7X7ZnM_M3uVnq7DclDvw9uHom8a9pDaPuaOiUMIHlxASUAhoB-MpWTqL5MzqfABShZCLUz010oCzc26vizubQ">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCawWVcVldXpIJaAtaqIRNGOpKFh-oO3fhkvMKFITfCf7qdVrLZn4-M-QcBrRLvt6T6GlL6NCEwPIa2YnKt1JCNEFhbvkTL-LX6Q_vQrsMK7fkwnIDptFeh3jpHIamtkR8rFn6tyPcHDA89mPJcK9TIs4hcvkHuVRHDYe86nUfODMnAGoD-5KPYhUR7X7ZnM_M3uVnq7DclDvw9uHom8a9pDaPuaOiUMIHlxASUAhoB-MpWTqL5MzqfABShZCLUz010oCzc26vizubQ" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$5.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Almond Croissant</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Flaky, butter pastry filled with sweet almond frangipane.</p>
                    <button onclick="addToCart('Almond Croissant', 5.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 10: Pour Over -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="drinks" data-price="7.00" data-name="Pour Over" data-desc="Single-origin beans hand-poured for ultimate clarity. We rotate our pour-over single origins seasonally. Each cup is brewed to order using a precision gooseneck kettle at 94°C and a Hario V60 for a clean, complex cup." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuDtwMZiBjC1WNf3d6suB3iK95Oypets2vztHHv8kjClzkOZk2J4RTp46-T4Ja6_0DYGwFiqfnpTko2GxtG6ktsuCnbuyRbIv6_WQwGMlfCZ5qsn8pzvBVIQ8xCR8OwQzAs5mveyqK03J2JlUiMXIoqH07a_lX2xeyoIOqFHAK0eGbR_sliWbdumlpxZ3RT031N2qYX0TkOTEX_qx5Efv0ds6hVTp5mI34b2Xq-pbctzMpra41cy1-9L_8QiecdgFvYJO1Z9K4eqZGb">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDtwMZiBjC1WNf3d6suB3iK95Oypets2vztHHv8kjClzkOZk2J4RTp46-T4Ja6_0DYGwFiqfnpTko2GxtG6ktsuCnbuyRbIv6_WQwGMlfCZ5qsn8pzvBVIQ8xCR8OwQzAs5mveyqK03J2JlUiMXIoqH07a_lX2xeyoIOqFHAK0eGbR_sliWbdumlpxZ3RT031N2qYX0TkOTEX_qx5Efv0ds6hVTp5mI34b2Xq-pbctzMpra41cy1-9L_8QiecdgFvYVJO1Z9K4eqZGb" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$7.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Pour Over</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Single-origin beans hand-poured for ultimate clarity.</p>
                    <button onclick="addToCart('Pour Over', 7.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 11: Turkey Club -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="food" data-price="15.00" data-name="Turkey Club" data-desc="Roasted turkey, thick-cut bacon, avocado, and aioli. House-roasted turkey breast sliced to order, layered with peppered thick-cut bacon, ripe Hass avocado, heirloom tomatoes, butter lettuce, and house-made garlic aioli on sourdough." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuDt7wB9gXAzrZA_CW5RH19jw90Crdv6WFhkTb0RUJcZJuvoELRhugjzNjMyrzIth0F-51jxP2Ue80Kc1LOKo9EDzP7MKdEFVDmhhfU5VplBW90utZ94Pqzg_aDotaM1jC4zfJPDoSvLCxvcoCuzcnvHRxFvtcgBc0os_pJvCPP2vd09_8G7MavgVIA8x7h_5Bw10YtU-0os3GKBZw-scPL0du27MoY-0qvWvEn3PvR6gI71Hm6r0dFn-EZDlp1Nasjb2lvDFn9lKbcB">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDt7wB9gXAzrZA_CW5RH19jw90Crdv6WFhkTb0RUJcZJuvoELRhugjzNjMyrzIth0F-51jxP2Ue80Kc1LOKo9EDzP7MKdEFVDmhhfU5VplBW90utZ94Pqzg_aDotaM1jC4zfJPDoSvLCxvcoCuzcnvHRxFvtcgBc0os_pJvCPP2vd09_8G7MavgVIA8x7h_5Bw10YtU-0os3GKBZw-scPL0du27MoY-0qvWvEn3PvR6gI71Hm6r0dFn-EZDlp1Nasjb2lvDFn9lKbcB" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$15.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Turkey Club</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Roasted turkey, thick-cut bacon, avocado, and aioli.</p>
                    <button onclick="addToCart('Turkey Club', 15.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 12: Cheesecake -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="desserts" data-price="10.00" data-name="Cheesecake" data-desc="Creamy New York style cheesecake with berry reduction. Our cheesecake is baked low and slow in a water bath to prevent cracking. Topped with a seasonal mixed berry coulis made fresh each morning." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuCeRb-ykdigyh-D9A1hAxrfKd3c3IAH_R-qw3i8-OvhtII025tUDJiMFkDHwsw5OV_Hz7th_XEGU-vXYknD9rzutYK9en5Li_HBHBjbmN9wiX5PX8OgxU5tClHEoNHvLd0BcRnvcKKYYCkTttDIiQtmeU9NkqGNsFBwvxZYuM-mWzBZeSZg8bWdD09TE7obk9PLQ7KZnh1ulDTbtqWRPi6DOixpxQGwh_m6TqMfFKl43evAgOxmmFZLaTWoXyIOhNwJ2TN1NKT1m3Jz">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCeRb-ykdigyh-D9A1hAxrfKd3c3IAH_R-qw3i8-OvhtII025tUDJiMFkDHwsw5OV_Hz7th_XEGU-vXYknD9rzutYK9en5Li_HBHBjbmN9wiX5PX8OgxU5tClHEoNHvLd0BcRnvcKKYYCkTttDIiQtmeU9NkqGNsFBwvxZYuM-mWzBZeSZg8bWdD09TE7obk9PLQ7KZnh1ulDTbtqWRPi6DOixpxQGwh_m6TqMfFKl43evAgOxmmFZLaTWoXyIOhNwJ2TN1NKT1m3Jz" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$10.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Cheesecake</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Creamy New York style cheesecake with berry reduction.</p>
                    <button onclick="addToCart('Cheesecake', 10.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 13: Mocha -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="drinks" data-price="6.00" data-name="Mocha" data-desc="Dark chocolate ganache blended with our signature espresso. We make our ganache in-house from 66% Callebaut chocolate and fresh cream. Combined with a double shot of espresso and steamed whole milk for a rich, indulgent cup." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuCMy-Hp4l9-UI83NvteUN-6YW3CyTb1aMZT_n4MGhNCTEg62-XEj32vQLV8qgZydwOhkdBanugYkZz8rCCPFW_sxqJWaa2mgVHlH7ulCsCIjWbzauZAi2M3z_6v8wjhogoIrfrfAuANM3GA_5P6W9F4RKlSj-F0XFpVi_5hX4I23dmFhiNvIL9lTdjByRPgCJ66IpA_2l7I-OCm6Z7FqItjIBTlH70b6bJfOr9h3AqTcyixZDfSC-p7l-WcZ6xbeeaZNo9KimnN7G2E">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCMy-Hp4l9-UI83NvteUN-6YW3CyTb1aMZT_n4MGhNCTEg62-XEj32vQLV8qgZydwOhkdBanugYkZz8rCCPFW_sxqJWaa2mgVHlH7ulCsCIjWbzauZAi2M3z_6v8wjhogoIrfrfAuANM3GA_5P6W9F4RKlSj-F0XFpVi_5hX4I23dmFhiNvIL9lTdjByRPgCJ66IpA_2l7I-OCm6Z7FqItjIBTlH70b6bJfOr9h3AqTcyixZDfSC-p7l-WcZ6xbeeaZNo9KimnN7G2E" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$6.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Mocha</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Dark chocolate ganache blended with our signature espresso.</p>
                    <button onclick="addToCart('Mocha', 6.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 14: Quinoa Bowl -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="food" data-price="13.50" data-name="Quinoa Bowl" data-desc="Superfood quinoa with roasted roots and lemon-tahini. Tri-color quinoa tossed with roasted sweet potatoes, charred broccolini, crispy chickpeas, massaged kale, and a bright lemon-tahini dressing. Vegan and gluten-free." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuB_3Wz9JlSROgeXK4Zr2wnIEuobpYulf08-jzAg3WMX1BS49ji9xMJCZQj5QXGaAQ7QUkezAK9tYWqYw16XjjjmOeNTxPReIvXtr3U8nwGsymjUHB-doC7yIiBVi51lTm9xS9ILVEureZdUGFfamgk8nN7u9qN0bSU1nezCi-QA24t76SVf46FpOv51CosMrvkPlgil6j6YxGumLrUPXN-sC-AXML6LCXvDJ79pW5zH6ZRM6PU5cL1Vnn6PC4Zk7HEb-8DXGS9ZRM7x">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB_3Wz9JlSROgeXK4Zr2wnIEuobpYulf08-jzAg3WMX1BS49ji9xMJCZQj5QXGaAQ7QUkezAK9tYWqYw16XjjjmOeNTxPReIvXtr3U8nwGsymjUHB-doC7yIiBVi51lTm9xS9ILVEureZdUGFfamgk8nN7u9qN0bSU1nezCi-QA24t76SVf46FpOv51CosMrvkPlgil6j6YxGumLrUPXN-sC-AXML6LCXvDJ79pW5zH6ZRM6PU5cL1Vnn6PC4Zk7HEb-8DXGS9ZRM7x" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$13.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Quinoa Bowl</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Superfood quinoa with roasted roots and lemon-tahini.</p>
                    <button onclick="addToCart('Quinoa Bowl', 13.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 15: Macarons -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="desserts" data-price="12.00" data-name="Macarons" data-desc="Selection of four hand-crafted seasonal French macarons. Our pastry chef creates four rotating flavors each week — always including a dark chocolate and a seasonal fruit variety. Made with aged egg whites for the perfect shell." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuAwA0RiX3ldtCkqqMIp81rsm2RluVyjEZtPsTHlTlu7Q1te_9PQJcK4GNwB5tvmOpKczfT0fGe0WhQqwYc1tfuvLyR9DibWMXqVECFaDjnGKvd3x9E1MWg31g6zTR-XosyK3kZQaIboHyhataNSj2Usix8Gn-0EB_dCYZO5T5amAkaGy_35bjghUemWPpGGW351bhJAoZpb7GyR5_QuQ-23ONtm1KYFabY3r7ZSaZ8liE7a4G_akRanWwp46pg_qGAEABpsNQCBC40N">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwA0RiX3ldtCkqqMIp81rsm2RluVyjEZtPsTHlTlu7Q1te_9PQJcK4GNwB5tvmOpKczfT0fGe0WhQqwYc1tfuvLyR9DibWMXqVECFaDjnGKvd3x9E1MWg31g6zTR-XosyK3kZQaIboHyhataNSj2Usix8Gn-0EB_dCYZO5T5amAkaGy_35bjghUemWPpGGW351bhJAoZpb7GyR5_QuQ-23ONtm1KYFabY3r7ZSaZ8liE7a4G_akRanWwp46pg_qGAEABpsNQCBC40N" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$12.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Macarons</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Selection of four hand-crafted seasonal French macarons.</p>
                    <button onclick="addToCart('Macarons', 12.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 16: Bagel -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="food" data-price="8.00" data-name="Bagel" data-desc="Toasted 'everything' bagel with whipped cream cheese. Our bagels are kettle-boiled and oven-baked daily. The 'everything' seasoning is made in-house with sesame, poppy, dried garlic, onion, and flaky sea salt. Add smoked salmon for $4." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuDqYkIbgjgkQQ34Kk7hyNKS5WsFWWeLeSzOzZA4aiII1H8x-6YfWKCr8KIzR-i0gNA8nB0XVAVZBFSWxuAAWuEREdt1nCi7lVoA2Jx3xb5bTf0dCrBRqlyKrJcPWwNM1QZec5nAONxC-hQnm7O3w09VAB5RUheWwnak5W7mRufY5xA_h3_K43qGusss2c24lCTWELrbgP5xweaCQe8rPwiflYU549k2OfVkIqNpWsC1WQCicNrigIclLpCMLaEXYo_K6vKEdOMPty">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDqYkIbgjgkQQ34Kk7hyNKS5WsFWGtLaWeSzOzZA4aiII1H8x-6YfWKCr8KIzR-i0gNA8nB0XVAVZBFSWxuAAWuEREdt1nCi7lVoA2Jx3xb5bTf0dCrBRqlyKrJcPWwNM1QZec5nAONxC-hQnm7O3w09VAB5RUheWwnak5W7mRufY5xA_h3_K43qGusss2c24lCTWELrbgP5xweaCQe8rPwiflYU549k2OfVkIqNpWsC1WQCicNrigIclLpCMLaEXYo_K6vKEdOMPty" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$8.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Bagel</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Toasted 'everything' bagel with whipped cream cheese.</p>
                    <button onclick="addToCart('Bagel', 8.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 17: Affogato -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="desserts" data-price="7.50" data-name="Affogato" data-desc="Vanilla bean gelato drowned in a shot of hot espresso. Two scoops of our house-made vanilla bean gelato poured over with a freshly pulled double ristretto. The contrast of hot and cold, bitter and sweet, is the whole point." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuAybsKOLt8w3IbUbPDVRubZByEyf2PvClD3MoTIe4PAlXvrWP4AP-wrjVxsy53FDruPAv2uUxJkkZH0FzsZVXZsIfjYPDm67s-2AG4CS0p5Xr6W2ASR1wCGqPPnxq2iWvKuR8PS8HIW98DJ03bIt0KRNlVvNJqDCbjNn6gtEJi4r5hhyMP59ABlsYke3KIdxc3OtbSFavPB_4E7phjIeWjW3MXQZzl8jr-yN4tY1PtjHn6qHu78RfeN8Ntuq1ueW2Z3R4Dn1y727_PA">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAybsKOLt8w3IbUbPDVRubZByEyf2PvClD3MoTIe4PAlXvrWP4AP-wrjVxsy53FDruPAv2uUxJkkZH0FzsZVXZsIfjYPDm67s-2AG4CS0p5Xr6W2ASR1wCGqPPnxq2iWvKuR8PS8HIW98DJ03bIt0KRNlVvNJqDCbjNn6gtEJi4r5hhyMP59ABlsYke3KIdxc3OtbSFavPB_4E7phjIeWjW3MXQZzl8jr-yN4tY1PtjHn6qHu78RfeN8Ntuq1ueW2Z3R4Dn1y727_PA" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$7.50</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Affogato</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Vanilla bean gelato drowned in a shot of hot espresso.</p>
                    <button onclick="addToCart('Affogato', 7.50, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <!-- Item 18: Brownie -->
            <div class="glass-card rounded-xl overflow-hidden group hover:border-primary transition-all duration-300 menu-item" data-cat="desserts" data-price="5.00" data-name="Brownie" data-desc="Double dark chocolate with sea salt and a fudgy center. We use two kinds of chocolate — melted 72% dark and cocoa powder — for maximum depth. Finished with Maldon sea salt flakes and baked to a fudgy, dense perfection." data-img="https://lh3.googleusercontent.com/aida-public/AB6AXuB4NiQk2H2aoQelrCJ1R3J1szasoYQYP3k081MQugEc-D54tLXVkmEDGhZJuXwgnyEZn3Omjbqr55836pBNNwoxr30eQ3k_dozB7P3CY9XgSXADGmRRfdhqBHR4i2lDU7Mqyl6N4TNNOBQ3_caJ3lZbqduRvajUtRWWxAzapv12Gj4CbySC94AgUMzyx5yYxZnF-53sH_BcQHk7j6LJ4YFK1vGpPmmI3mGXvqqKh7Rg09UrQm48XxW94MFe9vSt9dOSdvJ6trn3aQQE">
                <div class="h-48 overflow-hidden relative cursor-pointer" onclick="openDetail(this.closest('.menu-item'))">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB4NiQk2H2aoQelrCJ1R3J1szasoYQYP3k081MQugEc-D54tLXVkmEDGhZJuXwgnyEZn3Omjbqr55836pBNNwoxr30eQ3k_dozB7P3CY9XgSXADGmRRfdhqBHR4i2lDU7Mqyl6N4TNNOBQ3_caJ3lZbqduRvajUtRWWxAzapv12Gj4CbySC94AgUMzyx5yYxZnF-53sH_BcQHk7j6LJ4YFK1vGpPmmI3mGXvqqKh7Rg09UrQm48XxW94MFe9vSt9dOSdvJ6trn3aQQE" />
                    <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant text-xs font-bold text-primary">$5.00</div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-on-background mb-1">Brownie</h3>
                    <p class="text-sm text-on-surface-variant mb-4 line-clamp-2">Double dark chocolate with sea salt and a fudgy center.</p>
                    <button onclick="addToCart('Brownie', 5.00, this.closest('.menu-item').dataset.img)"
                        class="w-full py-2 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- No results message -->
        <div id="noResults" class="hidden text-center py-20">
            <span class="material-symbols-outlined text-5xl text-on-surface-variant mb-4 block">search_off</span>
            <p class="text-on-surface-variant text-lg">No items match your search.</p>
        </div>
    </main>

    <!-- ===================== ITEM DETAIL MODAL ===================== -->
    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background:rgba(0,0,0,0.7);backdrop-filter:blur(6px);">
        <div class="glass-card rounded-2xl overflow-hidden max-w-lg w-full relative" style="max-height:90vh;overflow-y:auto;">
            <button onclick="closeDetail()" class="absolute top-4 right-4 z-10 bg-background/80 backdrop-blur-md rounded-full w-9 h-9 flex items-center justify-center border border-outline-variant hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-on-background">close</span>
            </button>
            <div class="h-64 overflow-hidden">
                <img id="modalImg" class="w-full h-full object-cover" src="" alt="" />
            </div>
            <div class="p-6">
                <div class="flex items-start justify-between mb-3">
                    <h2 id="modalName" class="text-2xl font-extrabold text-on-background"></h2>
                    <span id="modalPrice" class="text-xl font-bold text-primary ml-4 shrink-0"></span>
                </div>
                <span id="modalCat" class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest mb-4 bg-primary/20 text-primary"></span>
                <p id="modalDesc" class="text-on-surface-variant leading-relaxed mb-6"></p>
                <button id="modalAddBtn" class="w-full py-3 bg-primary hover:bg-primary-container text-on-primary font-bold rounded-lg transition-colors flex items-center justify-center gap-2 text-base">
                    <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">add_shopping_cart</span>
                    Add to Cart
                </button>
            </div>
        </div>
    </div>

    <!-- ===================== FLOATING CART BUTTON ===================== -->
    <a id="floatingCartBtn" href="{{ route('cart') }}" class="fixed bottom-8 right-8 z-40 bg-primary text-on-primary rounded-full shadow-lg items-center gap-3 px-5 py-3 font-bold transition-all hover:scale-105 active:scale-95" style="display:none;box-shadow:0 8px 30px rgba(0,0,0,0.4);">
        <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">shopping_bag</span>
        <span>Cart</span>
        <span id="floatingCartCount" class="bg-on-primary text-primary rounded-full w-6 h-6 flex items-center justify-center text-xs font-extrabold">0</span>
    </a>

    <!-- ===================== TOAST NOTIFICATION ===================== -->
    <div id="toast" class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 bg-surface-container border border-outline-variant rounded-full px-6 py-3 flex items-center gap-3 shadow-lg transition-all duration-300 opacity-0 pointer-events-none translate-y-4">
        <span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings:'FILL' 1;">check_circle</span>
        <span id="toastMsg" class="text-sm font-medium text-on-background"></span>
    </div>

    <script>
    // ===== CART STATE — persisted in localStorage =====
    const CART_KEY = 'obsidian_cart';

    function loadCart() {
        try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
        catch { return []; }
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
    }

    let cart = loadCart();
    let activeCategory = 'all';
    let maxPrice = 25;
    let searchQuery = '';
    let currentModalItem = null;

    // ===== FILTER LOGIC =====
    function applyFilters() {
        const items = document.querySelectorAll('.menu-item');
        let visible = 0;
        items.forEach(item => {
            const cat = item.dataset.cat;
            const price = parseFloat(item.dataset.price);
            const name = item.dataset.name.toLowerCase();
            const desc = item.querySelector('p').textContent.toLowerCase();
            const matchCat = activeCategory === 'all' || cat === activeCategory;
            const matchPrice = price <= maxPrice;
            const matchSearch = !searchQuery || name.includes(searchQuery) || desc.includes(searchQuery);
            if (matchCat && matchPrice && matchSearch) {
                item.style.display = '';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });
        document.getElementById('noResults').classList.toggle('hidden', visible > 0);
    }

    // Search
    document.getElementById('searchInput').addEventListener('input', function() {
        searchQuery = this.value.toLowerCase().trim();
        applyFilters();
    });

    // Category buttons
    document.getElementById('categoryBtns').addEventListener('click', function(e) {
        const btn = e.target.closest('button[data-cat]');
        if (!btn) return;
        activeCategory = btn.dataset.cat;
        document.querySelectorAll('#categoryBtns button').forEach(b => {
            b.classList.remove('bg-primary', 'text-on-primary');
            b.classList.add('text-on-surface-variant', 'hover:bg-surface-container-high', 'hover:text-on-surface');
        });
        btn.classList.add('bg-primary', 'text-on-primary');
        btn.classList.remove('text-on-surface-variant', 'hover:bg-surface-container-high', 'hover:text-on-surface');
        applyFilters();
    });

    // Price range
    const priceRange = document.getElementById('priceRange');
    const priceLabel = document.getElementById('priceLabel');
    priceRange.addEventListener('input', function() {
        maxPrice = parseFloat(this.value);
        priceLabel.textContent = '$4.00 - $' + maxPrice.toFixed(2);
        applyFilters();
    });

    // ===== ITEM DETAIL MODAL =====
    function openDetail(itemEl) {
        currentModalItem = itemEl;
        document.getElementById('modalImg').src = itemEl.dataset.img;
        document.getElementById('modalImg').alt = itemEl.dataset.name;
        document.getElementById('modalName').textContent = itemEl.dataset.name;
        document.getElementById('modalPrice').textContent = '$' + parseFloat(itemEl.dataset.price).toFixed(2);
        document.getElementById('modalDesc').textContent = itemEl.dataset.desc;
        const catMap = { drinks: 'Drink', food: 'Food', desserts: 'Dessert' };
        document.getElementById('modalCat').textContent = catMap[itemEl.dataset.cat] || itemEl.dataset.cat;
        document.getElementById('modalAddBtn').onclick = () => {
            addToCart(itemEl.dataset.name, parseFloat(itemEl.dataset.price), itemEl.dataset.img);
            closeDetail();
        };
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeDetail() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.getElementById('detailModal').addEventListener('click', function(e) {
        if (e.target === this) closeDetail();
    });

    // ===== CART LOGIC =====
    function addToCart(name, price, img) {
        cart = loadCart();
        const existing = cart.find(i => i.name === name);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ name, price, img, qty: 1 });
        }
        saveCart(cart);
        updateCartUI();
        showToast(name + ' added to cart');
    }

    function updateCartUI() {
        cart = loadCart();
        const total = cart.reduce((s, i) => s + i.qty, 0);
        const btn = document.getElementById('floatingCartBtn');
        const countEl = document.getElementById('floatingCartCount');
        countEl.textContent = total;
        btn.style.display = total > 0 ? 'flex' : 'none';
    }

    // ===== TOAST =====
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
        }, 2500);
    }

    // Init on load
    updateCartUI();
    </script>
@endsection