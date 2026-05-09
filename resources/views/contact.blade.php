@extends('Layout.header')
@section('content')
    <main class="pt-32 pb-24 px-6 max-w-7xl mx-auto">
        <div class="mb-16">
            <h1 class="text-5xl md:text-7xl font-black tracking-tighter mb-4 text-on-surface uppercase">Get in touch.</h1>
            <p class="text-on-surface-variant text-lg max-w-2xl font-light">Whether you're looking for wholesale
                partnerships, equipment advice, or just want to talk beans, our roasting team is ready.</p>
        </div>
        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Contact Form Section -->
            <div class="lg:col-span-7 bg-surface-container border border-outline-variant rounded-xl p-8 md:p-12">
                <h2 class="text-2xl font-bold tracking-tight mb-8 text-on-surface">Send a Message</h2>
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-secondary-fixed uppercase tracking-widest">Name</label>
                            <input
                                class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all text-on-surface"
                                placeholder="John Doe" type="text" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-secondary-fixed uppercase tracking-widest">Email</label>
                            <input
                                class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all text-on-surface"
                                placeholder="john@example.com" type="email" />
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-secondary-fixed uppercase tracking-widest">Message</label>
                        <textarea
                            class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all text-on-surface resize-none"
                            placeholder="How can we help you brew better?" rows="6"></textarea>
                    </div>
                    <button
                        class="w-full md:w-auto px-12 py-4 bg-primary text-on-primary font-black uppercase tracking-widest rounded-lg hover:brightness-110 active:scale-[0.98] transition-all">
                        Transmit
                    </button>
                </form>
            </div>
            <!-- Side Cards -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <!-- Location Card -->
                <div class="bg-surface-container border border-outline-variant rounded-xl p-8">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="p-3 bg-surface-container-highest rounded-lg border border-outline-variant text-primary">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-on-surface tracking-tight">Flagship Roastery</h3>
                            <p class="text-on-surface-variant text-sm mt-1">Industrial District HQ</p>
                        </div>
                    </div>
                    <address class="not-italic text-on-surface-variant leading-relaxed space-y-1 mb-6">
                        <p>1284 Obsidian Way</p>
                        <p>Suite 400, North Quarter</p>
                        <p>Seattle, WA 98101</p>
                    </address>
                    <div class="flex flex-col gap-3">
                        <a class="flex items-center gap-2 text-sm text-primary hover:underline" href="tel:+15550192">
                            <span class="material-symbols-outlined text-sm">call</span>
                            +1 (555) 012-9231
                        </a>
                        <a class="flex items-center gap-2 text-sm text-primary hover:underline"
                            href="mailto:hello@artisanbrew.com">
                            <span class="material-symbols-outlined text-sm">mail</span>
                            hello@artisanbrew.com
                        </a>
                    </div>
                </div>
                <!-- Hours Card -->
                <div class="bg-surface-container border border-outline-variant rounded-xl p-8">
                    <div class="flex items-start gap-4 mb-6">
                        <div
                            class="p-3 bg-surface-container-highest rounded-lg border border-outline-variant text-tertiary">
                            <span class="material-symbols-outlined">schedule</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-on-surface tracking-tight">Service Hours</h3>
                            <p class="text-on-surface-variant text-sm mt-1">Walk-ins &amp; Pickups</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex justify-between text-sm border-b border-outline-variant pb-2">
                            <span class="text-on-surface-variant">Mon — Fri</span>
                            <span class="text-on-surface font-mono">06:00 — 18:00</span>
                        </li>
                        <li class="flex justify-between text-sm border-b border-outline-variant pb-2">
                            <span class="text-on-surface-variant">Saturday</span>
                            <span class="text-on-surface font-mono">08:00 — 16:00</span>
                        </li>
                        <li class="flex justify-between text-sm">
                            <span class="text-on-surface-variant">Sunday</span>
                            <span class="text-on-surface font-mono text-error">Closed</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Full Width Map Placeholder -->
            <div class="lg:col-span-12 h-[450px] relative rounded-xl overflow-hidden border border-outline-variant group">
                <div class="absolute inset-0 bg-zinc-900 flex items-center justify-center">
                    <!-- Map Graphic Prompt -->
                    <img alt="Map"
                        class="w-full h-full object-cover opacity-40 grayscale group-hover:opacity-60 transition-opacity duration-700"
                        data-alt="A stylized, dark-themed digital map showing a metropolitan grid in a high-contrast obsidian aesthetic. The streets are represented by thin violet glowing lines against a deep charcoal background. A single vibrant emerald green pin marks a specific location in the industrial district. The overall look is modern, architectural, and reminiscent of a sophisticated developer interface dashboard."
                        data-location="Seattle"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_edfN3ol7E1jX2T_0llB094B4F78njzk8XFNhW56T7ZWjT-OBwpXQayJcXR0etdpyod_pooRzjHMo0z_tB9k_nTOK3qzTxPYHfTlVa43YlujfKyFJn1tqtLz2_2asdkNJN7wW3ko8h91XfFHBy38GJ85gtXGm3Qa7SPwICKNbqUh8U_WHjrsGQPoF6E0W1-r9A4zEiduwlXX2F2erwatFEpC0DOz-JNdoPdabJZlibRfeg5EvSX9NH1HGMCzwDYrqc0qE0atwJOYU" />
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent"></div>
                <div class="absolute bottom-8 left-8">
                    <div
                        class="bg-surface-container-highest border border-outline-variant px-6 py-4 rounded-lg shadow-2xl backdrop-blur-sm">
                        <p class="text-xs font-bold text-primary uppercase tracking-widest mb-1">Live Status</p>
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-tertiary"></div>
                            <span class="text-on-surface font-bold">Roastery is Currently Open</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Social Push -->
        <div class="mt-24 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="p-8 border border-outline-variant rounded-xl flex items-center gap-6 hover:bg-surface-container transition-colors cursor-pointer group">
                <div class="text-3xl text-secondary-fixed group-hover:text-primary transition-colors">
                    <span class="material-symbols-outlined" style="font-size: 40px;">alternate_email</span>
                </div>
                <div>
                    <h4 class="font-bold">Instagram</h4>
                    <p class="text-xs text-on-surface-variant">@artisanbrew_hq</p>
                </div>
            </div>
            <div
                class="p-8 border border-outline-variant rounded-xl flex items-center gap-6 hover:bg-surface-container transition-colors cursor-pointer group">
                <div class="text-3xl text-secondary-fixed group-hover:text-primary transition-colors">
                    <span class="material-symbols-outlined" style="font-size: 40px;">terminal</span>
                </div>
                <div>
                    <h4 class="font-bold">Discord</h4>
                    <p class="text-xs text-on-surface-variant">Coffee Dev Community</p>
                </div>
            </div>
            <div
                class="p-8 border border-outline-variant rounded-xl flex items-center gap-6 hover:bg-surface-container transition-colors cursor-pointer group">
                <div class="text-3xl text-secondary-fixed group-hover:text-primary transition-colors">
                    <span class="material-symbols-outlined" style="font-size: 40px;">rss_feed</span>
                </div>
                <div>
                    <h4 class="font-bold">Roast Logs</h4>
                    <p class="text-xs text-on-surface-variant">Weekly Batch Notes</p>
                </div>
            </div>
        </div>
    </main>
@endsection
