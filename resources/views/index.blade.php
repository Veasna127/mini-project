@extends('Layout.header')
@section('content')
    <main class="pt-16">
        <!-- Hero Section -->
        <section class="relative h-[870px] w-full overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-background via-background/40 to-transparent z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent z-10"></div>
            <img alt="Premium Dark Roast Coffee Preparation" class="absolute inset-0 w-full h-full object-cover"
                data-alt="A cinematic close-up shot of a professional barista brewing pour-over coffee in a high-end dark-themed cafe environment. The image features dramatic low-key lighting with deep shadows and soft highlights hitting the rising steam. The color palette is dominated by obsidian blacks and rich dark browns, with sharp focus on the slow drip of coffee through a glass vessel. The overall mood is mysterious, precise, and sophisticated, echoing a high-contrast developer-grade UI aesthetic."
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDdCuNo2RoPxBBPevpqLBPdztDRFiDAX0rkRxHLxDY6CGFCS6jvtGtyoLBVwO0xP3C8bEWYhxovrCPd25TaHM2kQkDyEBaYMQGfLYLfH8WKmHWl6XOfRxflT7ar4cd3KhghKBPTcbL_iWiQVFrHztBPPKN4Vy8BAaf1blC5LxVG1z3LJsHjivdv2R7mcDBXRnkmjBZEbE410ue0Xzk1LuXRUUVt8jL-e0TXyFlxRvNsZMwoYc1cdBLLIep76FC-94L8rn9zmZIcu20r" />
            <div class="relative z-20 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center">
                <div class="max-w-2xl space-y-6">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container-high border border-outline-variant rounded-full">
                        <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
                        <span class="text-[10px] font-bold tracking-widest uppercase text-tertiary">Fresh Roast
                            Available</span>
                    </div>
                    <h1 class="text-6xl md:text-8xl font-black tracking-tighter leading-[0.9] text-on-background">
                        Fresh Coffee <br />
                        <span class="text-primary">Delivered Daily</span>
                    </h1>
                    <p class="text-lg text-on-surface-variant max-w-lg font-medium leading-relaxed">
                        Experience the science of precision brewing. Small-batch beans roasted for technical perfection and
                        shipped within 24 hours.
                    </p>
                    <div class="flex items-center gap-4 pt-4">
                        <a href="{{ route('menu') }}">
                            <button
                                class="px-8 py-4 bg-primary text-on-primary font-bold rounded-lg hover:brightness-110 active:scale-95 transition-all text-sm uppercase tracking-wider">Explore
                                Menu</button>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Bento Grid Collections -->
        <section class="max-w-7xl mx-auto px-6 py-24">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 h-full">
                <!-- Large Card -->
                <div
                    class="md:col-span-8 group relative overflow-hidden rounded-xl border border-outline-variant aspect-[16/9] md:aspect-auto">
                    <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        data-alt="A curated arrangement of specialty whole bean coffee bags on a dark stone surface. The packaging is minimalist with clean typography and violet accents. The lighting is harsh and directional, creating sharp architectural shadows. The color story is strictly monochromatic with soft violet highlights, maintaining the obsidian brand identity. Professional product photography for a high-end luxury coffee brand."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBU7AmyAWpKIPwzftI3vndxrIhwmSv4_BuT9nxMA56AAPdPHnF1wg45m1NoZ8vZpkn299CO-T_dsYjZYQMnNAhWkfWHNup4zpylOqFuhG7IKIb8P3OCYyMBWLGlTcrWz3KrzpauVesu3Y10kF35SfKMDkr7jtBz7bVI3p-Ai9ROEEl9txPeSqAkQDQQcsxyklpOcguUD2g3ExrCEdUxU19-l1vnE5TrsKvyIdonkdBzqnKC84KxPjgVJd7LuECglsaVpuK8N6EnR5gL" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-background/90 to-transparent flex flex-col justify-end p-8">
                        <h3 class="text-3xl font-bold tracking-tight text-on-background">Signature Beans</h3>
                        <p class="text-on-surface-variant text-sm mt-2 max-w-xs">Micro-lot origins roasted to exact
                            specifications for maximum flavor profile clarity.</p>
                        <a class="mt-4 flex items-center gap-2 text-primary text-sm font-bold group-hover:gap-4 transition-all"
                            href="#">
                            Shop Collections <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>
                <!-- Small Card 1 -->
                <div
                    class="md:col-span-4 group relative overflow-hidden rounded-xl border border-outline-variant bg-surface-container p-8 flex flex-col justify-between h-[300px] md:h-auto">
                    <div>
                        <div
                            class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center border border-outline-variant mb-6 group-hover:border-primary transition-colors">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="coffee_maker">coffee_maker</span>
                        </div>
                        <h3 class="text-xl font-bold tracking-tight text-on-background">Brew Gear</h3>
                        <p class="text-on-surface-variant text-sm mt-2">Professional-grade tools designed for the modern
                            home lab.</p>
                    </div>
                    <img class="absolute right-[-20%] bottom-[-10%] w-2/3 rotate-12 opacity-50 group-hover:opacity-80 transition-all duration-500"
                        data-alt="A matte black high-precision electric gooseneck kettle and a glass dripper setup against a charcoal backdrop. Minimalist design elements with subtle metallic highlights. The lighting emphasizes the sleek silhouette of the gear. The composition is clean and technical, emphasizing the developer-grade functional aesthetic of Artisan Brew gear."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC5NbsWpTZM91wg5A2XQzNzIdzM3_vffp-uKaVNENeFrXWqJhndpyDTJ7U6EFV58H5VFB3Kse3DhMnuE_rtWtIGUbXjoqZs-a3B3XUt-JpCazueO52fj9CduXdu5Mo7I8x3AslkfT76mSfPVhZKOjPWlKCUrK1R2_oDYclsS4KZHNTV42f_qOiVa4pC2xG59tUypl_nW12vhWi5diXs4KXcFpEplHCrFmrXIWIR4ZXough3eSrc7HtAqMFD1LNqbfMQUifuX8uOfgT-" />
                </div>
                <!-- Small Card 2 -->
                <div
                    class="md:col-span-4 group relative overflow-hidden rounded-xl border border-outline-variant aspect-square md:aspect-auto h-[300px] md:h-auto">
                    <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        data-alt="Macro photography of perfectly roasted coffee beans falling into a dark wooden container. High speed photography capturing individual particles and texture. High-contrast lighting highlights the oily sheen of dark roast beans. Deep blacks and warm browns dominate the frame, conveying a sense of quality and freshness."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDfu_r7Z48LdvnKmZl5wNXqT767VelOD005n6PtTxYUaaNf9zPQHKHLnw1ErLVM8UDg4fF_2FNuJtXIGpVy2x9ghCPRsgHymwZOryVFnuZfL4On9NgQaSBR6edQuKVh0turmDwLaRcwkXEdUUIW6lH7AcJHfmyNTLd4vCPfQCnsyOHgdTuXV80oinmowIk6JhJbhdrVLIne4NpqppxTi49OCzMdbnBpqd46qZzKOCpJF4n1unzB5EoEC2JYtt5BL3leEhW-ocpNBhvP" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-background/90 to-transparent flex flex-col justify-end p-8">
                        <h3 class="text-xl font-bold tracking-tight text-on-background">Best Sellers</h3>
                        <p class="text-on-surface-variant text-sm mt-2">The most trusted blends by our community of experts.
                        </p>
                    </div>
                </div>
                <!-- Long Card -->
                <div
                    class="md:col-span-8 group relative overflow-hidden rounded-xl border border-outline-variant bg-surface-container flex flex-col md:flex-row h-[300px] md:h-auto">
                    <div class="p-8 flex flex-col justify-center flex-1 z-10">
                        <h3 class="text-3xl font-bold tracking-tight text-on-background">Monthly Brew</h3>
                        <p class="text-on-surface-variant text-sm mt-2 max-w-sm">A curated subscription experience
                            delivering rare finds to your doorstep every four weeks.</p>
                        <button
                            class="mt-6 w-fit px-6 py-3 bg-on-background text-background font-bold rounded-lg text-xs uppercase tracking-widest hover:bg-primary transition-colors">Start
                            Subscription</button>
                    </div>
                    <div class="flex-1 h-full relative overflow-hidden">
                        <img class="absolute inset-0 w-full h-full object-cover scale-110 group-hover:scale-100 transition-transform duration-1000"
                            data-alt="Top down view of an organized subscription box opening to reveal three different coffee bags, a tasting guide card, and a sample jar of beans. The packaging is dark charcoal with silver and violet foiled text. The layout is perfectly symmetrical and clean, suggesting a premium unboxing experience. The lighting is soft and diffused to highlight the material textures."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEm17NLtvgO3OJ7waMrkHeiEcICQdS5_lOwjpRDOe7OdfpEnzSps_7VOpWcVzsKiBBE91vPvUxYcSncIFz3_dV_cs7UsJJ9uxsidc_8Mz5bc4468cFrhvsdFAnnk43rVfA6iestRkIygHMYeEQaONH8INp-XmJqeNlDoQtHTxRw0EqiH4ekJ1PP_qXyEXLr980TasIRp8y8CSDRl_RyB5NR9AzRqIb4qQ8oDRWFtQu2MtNI5_oQLGZZ9droeboij-ry9a5cwIkGRSc" />
                    </div>
                </div>
            </div>
        </section>
        <!-- Philosophy Section -->
        <section class="bg-surface py-24 border-y border-outline-variant">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                    <div class="max-w-2xl">
                        <h2
                            class="text-4xl md:text-5xl font-black tracking-tighter text-on-background uppercase italic mb-4">
                            Precision in Every Bean</h2>
                        <p class="text-on-surface-variant text-lg">We don't just roast coffee; we compile it. Our process
                            uses thermal sensors, airflow algorithms, and micro-batch technology to ensure every extraction
                            is logically perfect.</p>
                    </div>
                    <div class="flex gap-4">
                        <div class="p-4 border border-outline-variant rounded-xl bg-surface-container-high">
                            <span class="text-3xl font-black text-primary">0.1g</span>
                            <p class="text-[10px] text-on-surface-variant font-bold uppercase tracking-widest mt-1">Weight
                                Tolerance</p>
                        </div>
                        <div class="p-4 border border-outline-variant rounded-xl bg-surface-container-high">
                            <span class="text-3xl font-black text-tertiary">100%</span>
                            <p class="text-[10px] text-on-surface-variant font-bold uppercase tracking-widest mt-1">Ethical
                                Sourcing</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="space-y-4">
                        <span class="material-symbols-outlined text-4xl text-primary"
                            data-icon="local_shipping">local_shipping</span>
                        <h4 class="text-xl font-bold tracking-tight text-on-background">48h Delivery</h4>
                        <p class="text-on-surface-variant text-sm leading-relaxed">Roasted on Monday, on your counter by
                            Wednesday. We prioritize speed to maintain the volatile flavor compounds of fresh roast.</p>
                    </div>
                    <div class="space-y-4">
                        <span class="material-symbols-outlined text-4xl text-primary" data-icon="terminal">terminal</span>
                        <h4 class="text-xl font-bold tracking-tight text-on-background">Micro-Batch Tech</h4>
                        <p class="text-on-surface-variant text-sm leading-relaxed">Each roast is logged and monitored with
                            real-time data visualization to ensure consistency across every single bag we produce.</p>
                    </div>
                    <div class="space-y-4">
                        <span class="material-symbols-outlined text-4xl text-primary" data-icon="handshake">handshake</span>
                        <h4 class="text-xl font-bold tracking-tight text-on-background">Direct Trade</h4>
                        <p class="text-on-surface-variant text-sm leading-relaxed">We bypass middle-men to work directly
                            with farmers, ensuring 40% higher pay than fair trade standards and unmatched bean quality.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Newsletter / CTA -->
        <section class="max-w-7xl mx-auto px-6 py-24">
            <div
                class="bg-surface-container rounded-3xl p-12 border border-outline-variant relative overflow-hidden flex flex-col items-center text-center">
                <div class="absolute inset-0 opacity-10 pointer-events-none">
                    <div
                        class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/30 via-transparent to-transparent">
                    </div>
                </div>
                <h2 class="text-4xl md:text-6xl font-black tracking-tighter text-on-background mb-6 relative z-10">JOIN THE
                    PROTOCOL</h2>
                <p class="text-on-surface-variant max-w-xl mb-10 relative z-10">Get early access to limited micro-lots and
                    technical brewing guides delivered to your inbox once a week.</p>
                <form class="flex flex-col sm:flex-row gap-4 w-full max-w-md relative z-10">
                    <input
                        class="flex-1 bg-background border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:outline-none text-sm"
                        placeholder="email@example.com" type="email" />
                    <button
                        class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:brightness-110 active:scale-95 transition-all text-sm uppercase tracking-widest whitespace-nowrap">Subscribe</button>
                </form>
            </div>
        </section>
    </main>
@endsection
