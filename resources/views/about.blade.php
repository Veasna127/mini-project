@extends('Layout.header')
@section('content')

        <main class="pt-24">
            <!-- Hero Section -->
            <section class="relative h-[819px] flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-b from-transparent to-background z-10"></div>
                <img class="absolute inset-0 w-full h-full object-cover grayscale opacity-50"
                    data-alt="A cinematic, low-key photograph of a professional espresso machine in a dark, atmospheric studio. Wisps of steam catch a sharp violet light source against a near-black background. The mood is precise, industrial, and high-end, featuring deep obsidian tones and sharp metallic highlights. The lighting is focused and dramatic, emphasizing the 'Precision in Darkness' philosophy."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAABHiFQD9FoHWj5PPP1VlMuQPsnd7yH5IxXMRlw-ankawKNABKlA9vbx-JhsIm11yXxkN3quLuAv1nf0ExeMjG3QVBRzYd6al-Nj2BGG4_UWShyNYP62LbWnbQJepuv2-avmn22TgSYODc55GFvJN2TaMW6Qj86_77wb702zVRYcxU9vZKp06Me_8pt8PFSWGi4x5X8OAV9fEw8ruQPZM9xR_lcsgw8xNCMbVCJJYMuZa93fNjwgAIoN4DBpPfRwxxC8fke5StB8Ju" />
                <div class="relative z-20 text-center px-6 max-w-4xl">
                    <h1 class="text-5xl md:text-8xl font-black tracking-tighter text-on-background mb-6">PRECISION IN
                        DARKNESS</h1>
                    <p class="text-on-surface-variant text-lg md:text-xl font-light tracking-wide max-w-2xl mx-auto">
                        We operate in the shadows of the industry to bring light to the perfect extraction. Artisan Brew is
                        the intersection of high-fidelity engineering and the raw soul of the coffee bean.
                    </p>
                </div>
            </section>
            <!-- Our Story - Bento Grid -->
            <section class="max-w-7xl mx-auto px-6 py-24">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div
                        class="md:col-span-8 bg-surface-container border border-outline-variant p-10 rounded-xl flex flex-col justify-end min-h-[400px] relative overflow-hidden group">
                        <img class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:scale-105 transition-transform duration-700"
                            data-alt="Macro photography of dark roasted coffee beans being sorted by a high-tech sensor. The scene is illuminated by a single violet neon light reflecting off the oily surface of the beans. The background is a void of pure black, creating a sense of scientific precision and dark luxury. The composition is clean and minimalist, following the Obsidian design system."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuC9OeFVRzqDl43SjJiuJMC6gRy87jK-KKJF0qBZkBIv2iLgpuzNotA6wk1jEHWphDKdF_cr5mTGj4Q9J-2C_yw4HzdAR24ebTL8wEJjvSWAx6EugAV-fYF0GfdprbGaLywXwevq9QatvWU8-ylhsD4PmGKrZi-JU5Ja6_mNhc84V0dUGlV8IjDIIEBiVhjP60Sjmv-WgsmbwM091U7_w2_nD6uT7cuyM-fa-yD4Tj5BtyKp-ajARPujqeD1KMSlpbWgYp39BuUen9nn" />
                        <div class="relative z-10">
                            <span class="text-primary font-mono text-sm tracking-widest uppercase mb-4 block">Genesis</span>
                            <h2 class="text-4xl font-bold tracking-tighter text-on-surface mb-4">Micro-Batch Roasting</h2>
                            <p class="text-on-surface-variant max-w-xl">
                                Our journey began in a 200-square-foot laboratory. We rejected mass production in favor of
                                absolute control. Every batch is profiled using thermal imaging and algorithmic precision to
                                ensure the exact moment of peak caramelization.
                            </p>
                        </div>
                    </div>
                    <div
                        class="md:col-span-4 bg-surface-container-high border border-outline-variant p-10 rounded-xl flex flex-col items-start gap-6">
                        <div class="w-12 h-12 rounded bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary" data-icon="science">science</span>
                        </div>
                        <h3 class="text-2xl font-bold tracking-tight">The Lab Standard</h3>
                        <p class="text-on-surface-variant text-sm leading-relaxed">
                            We treat every bean like a data point. Our roasters are calibrated daily to a 0.1°C tolerance.
                            This isn't just coffee; it's a calculated experience.
                        </p>
                        <div class="mt-auto pt-8 border-t border-outline-variant w-full">
                            <div
                                class="flex justify-between items-center text-xs font-mono uppercase tracking-tighter text-secondary">
                                <span>Batch Consistency</span>
                                <span class="text-tertiary">99.8%</span>
                            </div>
                            <div class="w-full bg-surface-container-lowest h-1 mt-2">
                                <div class="bg-tertiary h-full w-[99.8%] shadow-[0_0_8px_rgba(52,211,153,0.5)]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- The Roastery - Tech Focus -->
            <section class="bg-surface py-32 border-y border-outline-variant">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex flex-col md:flex-row gap-16 items-center">
                        <div class="w-full md:w-1/2">
                            <h2 class="text-sm font-mono text-tertiary uppercase tracking-[0.3em] mb-4">Architecture</h2>
                            <h3 class="text-5xl font-black tracking-tighter mb-8 italic">THE ROASTERY</h3>
                            <p class="text-on-surface-variant text-lg mb-8">
                                Located in a decommissioned industrial foundry, our facility is a temple to modern brewing.
                                We use custom-built filtration systems and pressure-profiled extraction units that are
                                typically found in pharmaceutical labs.
                            </p>
                            <ul class="space-y-4">
                                <li class="flex items-center gap-4 text-sm font-medium">
                                    <span class="material-symbols-outlined text-primary"
                                        data-icon="check_circle">check_circle</span>
                                    <span>Cryogenic bean storage for flavor preservation</span>
                                </li>
                                <li class="flex items-center gap-4 text-sm font-medium">
                                    <span class="material-symbols-outlined text-primary"
                                        data-icon="check_circle">check_circle</span>
                                    <span>Inverse-osmosis water customization per origin</span>
                                </li>
                                <li class="flex items-center gap-4 text-sm font-medium">
                                    <span class="material-symbols-outlined text-primary"
                                        data-icon="check_circle">check_circle</span>
                                    <span>Zero-oxygen packaging environments</span>
                                </li>
                            </ul>
                        </div>
                        <div class="w-full md:w-1/2 relative">
                            <div
                                class="aspect-square bg-surface-container-highest border border-outline-variant rounded-2xl overflow-hidden shadow-2xl">
                                <img class="w-full h-full object-cover mix-blend-luminosity hover:mix-blend-normal transition-all duration-500"
                                    data-alt="An ultra-modern, minimalist coffee bar featuring a sleek under-counter espresso system. The environment is dark with cold-rolled steel surfaces and matte black finishes. Soft violet LED strips underline the counter. The image is clean, symmetrical, and conveys a high-tech, architectural approach to coffee brewing. There are no people, emphasizing the purity of the technology."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuD61fLOLNMDtNKvCZCK3RYbMYV-XKyLQYcj3VsH0antqi9ktQ8wiHwEXNeZRSNMqglc9qRaixKacjGxUOlyrBGR9WjPFechSE_a2KDtAAGUx8iaKE8xK0iLqNyy_nUhbURRX3VdMuMYUdMa9RtJVfj54XZvKrvikbSgQSauPTEA94MjAhihzPzwMQiVub0xK2xQ6lisei5ZdiXvTX900WN2Z4KwMDujXzma8VAPlZ7i2VtCkQLfmaVxwn6irnmw60DWtZ9UgsThmkBk" />
                            </div>
                            <div
                                class="absolute -bottom-6 -left-6 bg-zinc-950 border border-outline-variant p-6 rounded-lg hidden md:block">
                                <div class="text-primary font-mono text-3xl font-black">24.5k</div>
                                <div class="text-[10px] text-secondary uppercase tracking-widest">Active Sensor Nodes</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Sustainability - Asymmetric Layout -->
            <section class="max-w-7xl mx-auto px-6 py-32 border-t border-outline-variant overflow-hidden">
                <div class="flex flex-col lg:flex-row gap-20">
                    <div class="lg:w-1/3">
                        <h2 class="text-4xl font-black tracking-tighter mb-6">ETHICAL CODES</h2>
                        <p class="text-on-surface-variant leading-relaxed mb-10">
                            Sustainability is not an afterthought; it's a core directive. We source exclusively from farms
                            that utilize regenerative practices, ensuring the longevity of the ecosystems we rely on.
                        </p>
                        <div class="p-6 bg-tertiary/10 border border-tertiary-container rounded-lg">
                            <div class="flex items-center gap-3 mb-2 text-tertiary">
                                <span class="material-symbols-outlined" data-icon="eco">eco</span>
                                <span class="font-bold uppercase tracking-widest text-xs">Carbon Negative Status</span>
                            </div>
                            <p class="text-xs text-on-tertiary-container leading-relaxed">
                                Through precision logistics and zero-emission roasting, Artisan Brew removes more carbon
                                from the atmosphere than it produces.
                            </p>
                        </div>
                    </div>
                    <div class="lg:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-surface-container-low border border-outline-variant p-8 rounded-xl">
                            <h4 class="text-xl font-bold mb-4 text-on-surface">Direct Protocol</h4>
                            <p class="text-sm text-on-surface-variant">We bypass traditional distributors to pay 40% above
                                fair-trade market rates directly to our farming partners.</p>
                        </div>
                        <div class="bg-surface-container-low border border-outline-variant p-8 rounded-xl sm:mt-12">
                            <h4 class="text-xl font-bold mb-4 text-on-surface">Circular Design</h4>
                            <p class="text-sm text-on-surface-variant">100% of our packaging is compostable. Our spent
                                coffee grounds are repurposed into high-nutrient fertilizers for local urban farms.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Final CTA -->
            <section class="py-32 px-6 text-center bg-gradient-to-t from-surface-container-highest to-background">
                <h2 class="text-5xl md:text-7xl font-black tracking-tighter mb-10">JOIN THE SYSTEM</h2>
                <div class="flex flex-wrap justify-center gap-4">
                    <button
                        class="bg-primary text-on-primary px-10 py-4 font-bold rounded-lg hover:brightness-110 active:scale-95 transition-all">ORDER
                        SUBSCRIPTION</button>
                    <button
                        class="border border-outline px-10 py-4 font-bold rounded-lg hover:bg-surface-container-high transition-all">VISIT
                        LOCATIONS</button>
                </div>
            </section>
        </main>
@endsection
