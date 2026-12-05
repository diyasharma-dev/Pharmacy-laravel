@extends('layouts.app')

@section('title', "R & S Pioneer Pharmacy | Trusted Pharmacy Services Since 2006")
@section('meta_description', "Established in 2006, R & S Pioneer Pharmacy has been serving the South Bronx community for 20 years. Walk-in vaccines, Dis-Pill blister packing, DMV eye exams, and personal care.")

@section('content')
<!-- HERO SHOWCASE SECTION (Clean Luminous Blue Split Editorial + Vibrant Framed Carousel) -->
<section id="hero-carousel-container" class="relative w-full bg-gradient-to-br from-[#DCEAFF] via-[#F0F6FF] to-[#DDEAFF] text-[#0B2F5C] overflow-hidden border-b border-[#0B2F5C]/10">

    <!-- Subtle Soft Blue Ambient Color Washes -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden z-0">
        <div class="absolute -top-32 right-[-6%] w-[420px] h-[420px] sm:w-[560px] sm:h-[560px] rounded-full bg-[#2563EB]/[0.14] blur-[100px]"></div>
        <div class="absolute -bottom-32 left-[-6%] w-[360px] h-[360px] sm:w-[460px] sm:h-[460px] rounded-full bg-[#1A4FA0]/[0.12] blur-[100px]"></div>
    </div>

    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 pt-8 sm:pt-12 lg:pt-14 pb-16 sm:pb-20 lg:pb-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

            <!-- Left Column: Crisp Editorial Typography & Primary CTAs -->
            <div class="lg:col-span-5 flex flex-col items-start gap-4 sm:gap-5">

                <!-- Pharmacy Name & Anniversary Badge Row -->
                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <div class="inline-flex items-center gap-2 bg-[#C1272D] px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider text-white shadow-[0_6px_18px_rgba(193,39,45,0.28)]">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        <span>20 YEARS | EST. 2006</span>
                    </div>

                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white border border-[#0B2F5C]/15 text-[11px] sm:text-xs font-black uppercase tracking-widest text-[#0B2F5C] shadow-sm">
                        R &amp; S PIONEER PHARMACY
                    </span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-3xl sm:text-4xl xl:text-[46px] font-extrabold font-display leading-[1.1] tracking-tight text-[#0B2F5C] break-words">
                    Serving Highbridge &amp; the South Bronx for <span class="font-serif italic font-normal text-[#C1272D]">20 Years.</span>
                </h1>

                <!-- Slogan -->
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-0.5 bg-[#C1272D] shrink-0"></span>
                    <p class="text-base sm:text-lg lg:text-xl font-serif italic text-slate-700 font-medium">
                        "We're the pharmacy that cares."
                    </p>
                </div>

                <!-- Clean Location & Address Card -->
                <div class="w-full rounded-2xl bg-white/95 backdrop-blur-sm border border-[#0B2F5C]/12 p-3.5 sm:p-4 shadow-[0_10px_28px_rgba(11,47,92,0.06)] space-y-2">
                    <div class="flex items-center gap-2 text-xs sm:text-sm font-bold text-[#0B2F5C]">
                        <svg class="w-4 h-4 shrink-0 text-[#C1272D] fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        <span class="tracking-wide">Proudly serving the Boogie Down Bronx.</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2.5 text-xs text-slate-600">
                        <div class="flex items-center gap-1.5 font-medium">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#1A4FA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>In the heart of the Bronx, near Yankee Stadium.</span>
                        </div>
                        <span class="hidden sm:inline text-slate-300">&bull;</span>
                        <a href="https://maps.google.com/?q=1018+Ogden+Ave,+Bronx,+NY+10452" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#0B2F5C] hover:text-[#C1272D] underline decoration-[#0B2F5C]/30 underline-offset-2 transition-colors">
                            1018 Ogden Ave, Highbridge / South Bronx
                        </a>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 w-full sm:w-auto pt-1">
                    <a href="tel:7185388183" class="inline-flex items-center justify-center gap-2 bg-[#C1272D] hover:bg-[#a51d22] text-white px-6 py-3.5 rounded-full font-bold text-sm shadow-[0_12px_28px_rgba(193,39,45,0.30)] hover:shadow-[0_16px_34px_rgba(193,39,45,0.40)] hover:-translate-y-0.5 transition-all cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span class="tracking-wide uppercase">CALL (718) 538-8183</span>
                    </a>
                    <a href="{{ route('transfer') }}" class="group inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-[#0B2F5C] border border-[#0B2F5C]/15 px-6 py-3.5 rounded-full font-bold text-sm shadow-[0_8px_22px_rgba(11,47,92,0.10)] hover:-translate-y-0.5 transition-all whitespace-nowrap">
                        <span class="tracking-wide uppercase">TRANSFER RX</span>
                        <svg class="w-4 h-4 text-[#C1272D] shrink-0 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

            </div>

            <!-- Right Column: Vibrant Framed Photo Showcase (No Muddy Fog) -->
            <div class="lg:col-span-7 relative">

                <!-- Vibrant Decorative Blue Offset Glow Accent -->
                <div class="pointer-events-none absolute -inset-3 rounded-[36px] bg-gradient-to-tr from-[#1A4FA0]/25 via-[#2563EB]/10 to-[#0B2F5C]/20 blur-2xl"></div>

                <!-- Crisp Framed Carousel Stage -->
                <div id="hero-showcase-frame" class="relative rounded-[28px] sm:rounded-[32px] bg-white p-2 sm:p-2.5 shadow-[0_26px_70px_rgba(11,47,92,0.20)] ring-1 ring-[#0B2F5C]/10 select-none">
                    <div class="relative w-full aspect-[16/9] rounded-[22px] sm:rounded-[26px] overflow-hidden bg-[#0B2F5C]">

                        <!-- Slide 1: Storefront -->
                        <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-100" data-label="1018 Ogden Ave Storefront">
                            <img src="{{ asset('images/home-hero-storefront-ai.jpg') }}"
                                 alt="R & S Pioneer Pharmacy Storefront at 1018 Ogden Ave in Highbridge, South Bronx"
                                 class="w-full h-full object-cover object-center saturate-[1.08]"
                                 loading="eager"
                                 fetchpriority="high">
                        </div>

                        <!-- Slide 2: Yankee Stadium -->
                        <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none" data-label="Near Yankee Stadium">
                            <img src="{{ asset('images/home-hero-slide-2.jpg') }}"
                                 alt="Yankee Stadium Near R & S Pioneer Pharmacy in the Bronx"
                                 class="w-full h-full object-cover object-right saturate-[1.12]"
                                 loading="lazy">
                        </div>

                        <!-- Subtle Bottom Scrim Only for Switcher Legibility -->
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#071E3C]/70 via-[#071E3C]/20 to-transparent z-10"></div>

                        <!-- Top-Left Floating Location Badge -->
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4 z-20">
                            <a href="https://maps.google.com/?q=1018+Ogden+Ave,+Bronx,+NY+10452" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-md text-[#0B2F5C] px-3 py-1.5 rounded-full text-[11px] font-bold shadow-lg hover:bg-white transition">
                                <svg class="w-3.5 h-3.5 text-[#C1272D] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                <span>Highbridge, Bronx</span>
                            </a>
                        </div>

                        <!-- Bottom-Right Sleek Carousel Control Pill -->
                        <div class="absolute bottom-3 right-3 sm:bottom-4 sm:right-4 z-20 flex items-center gap-2.5 bg-[#071E3C]/80 backdrop-blur-md border border-white/20 rounded-full px-3 py-1.5 text-white shadow-lg">
                            <span id="hero-slide-label" class="hidden sm:inline text-[11px] font-semibold text-white/95 pr-0.5">1018 Ogden Ave Storefront</span>
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="window.heroCarouselGoTo(0)" aria-label="Show Bronx Storefront" class="hero-dot h-1.5 w-5 rounded-full bg-white transition-all cursor-pointer"></button>
                                <button type="button" onclick="window.heroCarouselGoTo(1)" aria-label="Show Yankee Stadium" class="hero-dot h-1.5 w-1.5 rounded-full bg-white/45 hover:bg-white/80 transition-all cursor-pointer"></button>
                            </div>
                            <div class="flex items-center gap-1 pl-0.5 border-l border-white/20">
                                <button type="button" onclick="window.heroCarouselPrev()" aria-label="Previous photo" class="w-5 h-5 rounded-full hover:bg-white/20 flex items-center justify-center transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button type="button" onclick="window.heroCarouselNext()" aria-label="Next photo" class="w-5 h-5 rounded-full hover:bg-white/20 flex items-center justify-center transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Floating Walk-In Vaccines Accent Card (Bottom-Left Overlap) -->
                <a href="{{ route('vaccinations') }}" class="hidden sm:flex items-center gap-3 absolute -bottom-5 -left-4 z-30 bg-white rounded-2xl px-4 py-3 shadow-[0_16px_38px_rgba(11,47,92,0.16)] border border-[#0B2F5C]/10 hover:-translate-y-0.5 transition">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-[#0B2F5C] leading-tight">Walk-In Vaccines</p>
                        <p class="text-[11px] text-slate-500 font-medium">Mon&ndash;Fri 10am&ndash;6pm &bull; No Appt</p>
                    </div>
                </a>

            </div>

        </div>
    </div>
</section>

<!-- 3-Card Elevated Action Strip -->
<div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 -mt-8 sm:-mt-10 relative z-30 mb-10 sm:mb-14">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5">
        
        <!-- Card 1: Crimson Red (Call Us At) -->
        <section class="flex flex-col justify-between gap-4 rounded-2xl lg:rounded-3xl bg-gradient-to-br from-[#C1272D] to-[#9E1C22] text-white p-6 sm:p-7 shadow-[0_18px_40px_rgba(193,39,45,0.22)] hover:-translate-y-1 transition duration-300">
            <div class="flex items-start gap-4">
                <div class="rounded-2xl bg-white/15 p-3 text-white shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-bold tracking-tight">Call Us At</h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed mt-1">
                        Speak directly with Pharmacist Kunal Shah, Pharm.D., and our caring team. English &amp; Espa&ntilde;ol.
                    </p>
                </div>
            </div>
            <a href="tel:7185388183" class="flex items-center gap-3 font-semibold group pt-1">
                <div class="rounded-full bg-white p-2 text-[#C1272D] group-hover:scale-110 transition shadow">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 4V3z"></path></svg>
                </div>
                <span class="text-lg sm:text-2xl font-extrabold text-white group-hover:underline">(718) 538-8183</span>
            </a>
        </section>

        <!-- Card 2: Royal Navy (Transfer Your ℞ Today) -->
        <section class="flex flex-col justify-between gap-4 rounded-2xl lg:rounded-3xl bg-gradient-to-br from-[#1A4FA0] to-[#0B2F5C] text-white p-6 sm:p-7 shadow-[0_18px_40px_rgba(11,47,92,0.22)] hover:-translate-y-1 transition duration-300">
            <div class="flex items-start gap-4">
                <div class="rounded-2xl bg-white/15 p-3 text-white shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-bold tracking-tight">Transfer Your ℞ Today</h3>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed mt-1">
                        Fill out our quick form. We coordinate with your doctor and previous pharmacy for fast pickup.
                    </p>
                </div>
            </div>
            <div class="pt-1">
                <a href="{{ route('transfer') }}" class="group inline-flex items-center gap-2 rounded-full bg-white text-[#0B2F5C] hover:bg-slate-100 px-5 py-2.5 text-xs font-bold shadow transition">
                    <span>Transfer ℞ now</span>
                    <svg class="w-3.5 h-3.5 text-[#C1272D] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </section>

        <!-- Card 3: Crisp White Surface (Store Hours & Walk-Ins) -->
        <section class="flex flex-col justify-between gap-4 rounded-2xl lg:rounded-3xl bg-white text-[#0B2F5C] p-6 sm:p-7 shadow-[0_18px_40px_rgba(11,47,92,0.10)] border border-[#0B2F5C]/12 hover:-translate-y-1 transition duration-300">
            <div class="flex items-start gap-4">
                <div class="rounded-2xl bg-[#E8F0FE] p-3 text-[#1A4FA0] shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="w-full">
                    <h3 class="text-lg sm:text-xl font-bold tracking-tight text-[#0B2F5C]">Store Hours &amp; Walk-Ins</h3>
                    <div class="space-y-1.5 text-xs text-slate-600 w-full mt-2.5">
                        <div class="flex justify-between border-b border-slate-100 pb-1">
                            <span class="font-medium">Mon &ndash; Fri</span>
                            <span class="text-[#0B2F5C] font-bold">09:00 am &ndash; 07:00 pm</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-1">
                            <span class="font-medium">Saturday</span>
                            <span class="text-[#0B2F5C] font-bold">10:00 am &ndash; 06:00 pm</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-1">
                            <span class="font-medium">Sunday</span>
                            <span class="text-[#0B2F5C] font-bold">10:00 am &ndash; 03:00 pm</span>
                        </div>
                        <div class="flex justify-between text-[#C1272D] font-bold pt-0.5">
                            <span>Walk-In Vaccines</span>
                            <span>Mon&ndash;Fri 10am &ndash; 6pm</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

<!-- Insurance Accepted Trust Strip -->
<div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 mb-12 sm:mb-16">
    <div class="bg-[#F8FAFC] border border-[#0B2F5C]/10 rounded-2xl py-3.5 sm:py-4 px-4 sm:px-6 text-center flex flex-wrap items-center justify-center gap-3 sm:gap-6 lg:gap-8 shadow-sm">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#0B2F5C]">We Accept Most Insurance:</span>
        <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-[#0B2F5C] text-white text-[9px] flex items-center justify-center font-black">+</span> Medicaid</span>
        <span class="text-xs font-bold text-[#C1272D] flex items-center gap-1"><svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg> Aetna</span>
        <span class="text-xs font-bold text-[#002677]">UnitedHealthcare</span>
        <span class="text-xs font-bold text-[#0056A8] flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-[#0056A8] text-white text-[9px] flex items-center justify-center font-black">+</span> BlueCross BlueShield</span>
        <span class="text-xs font-bold text-[#6A4C9A]">EmblemHealth</span>
        <span class="text-xs font-bold text-[#007AC2]">Cigna</span>
        <span class="text-xs font-bold text-slate-500">&amp; Many More</span>
    </div>
</div>

<!-- "Over Two Decades of Trust and Care" Section -->
<section class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 py-12 sm:py-16 lg:py-24 w-full space-y-8 sm:space-y-11">
    <h2 class="text-2xl sm:text-4xl font-bold text-[#0B2F5C] leading-tight font-display">
        R &amp; S Pioneer Pharmacy <br>
        <span class="text-xl sm:text-3xl font-medium text-slate-700">Over Two Decades of Trust and Care (Est. 2006)</span>
    </h2>

    <div class="relative flex w-full flex-col lg:flex-row gap-8 lg:gap-11 items-start">
        
        <!-- Left Side Copy, Image & Button -->
        <div class="flex flex-col gap-6 w-full lg:w-[45%]">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#C1272D] text-white flex items-center justify-center shrink-0 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    Since 2006, R &amp; S Pioneer Pharmacy has been committed to providing personalized, high-quality care. Our mission is to provide trusted healthcare solutions tailored to the unique needs of our South Bronx community.
                </p>
            </div>

            <!-- Consultation Photo Placement -->
            <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 group">
                <img src="{{ asset('images/kunal-shah.jpg') }}" alt="Kunal Shah, Pharm.D., Head Pharmacist at R & S Pioneer Pharmacy" class="w-full aspect-square object-cover object-top group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-[#071E3C]/80 via-transparent to-transparent flex items-end p-4 sm:p-5">
                    <span class="text-xs font-semibold text-white tracking-wide">Pharmacist On Duty &bull; Personalized Consultations</span>
                </div>
            </div>

            <div>
                <a href="{{ route('services') }}" class="rounded-full bg-[#0B2F5C] font-semibold text-white px-7 h-12 inline-flex items-center gap-2.5 text-sm hover:bg-[#071E3C] transition shadow hover:scale-105">
                    <span>Our Services</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- Right Side Container: lg:w-[55%] -->
        <div class="flex w-full flex-col gap-6 lg:w-[55%]">
            <div class="flex w-full flex-col gap-5 rounded-3xl bg-[#F8FAFC] p-6 sm:p-9 lg:p-11 text-slate-700 shadow-sm border border-[#0B2F5C]/10">
                <p class="leading-relaxed text-sm sm:text-base">
                    For over 20 years, R &amp; S Pioneer Pharmacy has stood as a beacon of health and wellness in our Highbridge neighborhood. We pride ourselves on offering not just prescriptions, but a full spectrum of personalized services including multi-dose medication adherence packaging (Dis-Pill &amp; Cold Seal Blister Cards), NYS Certified Birth Control prescribing, walk-in vaccinations, DMV vision exams, and expert consultations.
                </p>
                <p class="leading-relaxed text-sm sm:text-base">
                    With a commitment to customer care, convenience, and community trust, we work tirelessly to ensure every customer receives the attention they deserve. Whether it’s preparing your monthly blister packs or providing critical health advice, our goal is to be a dependable partner in your healthcare journey.
                </p>

                <!-- 3 Checkmark Bullet Points -->
                <div class="space-y-4 pt-3">
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <svg class="w-5 h-5 text-[#C1272D] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        <p class="text-xs sm:text-sm"><b>Personalized Care:</b> Tailored healthcare solutions that prioritize each patient's unique medication schedule.</p>
                    </div>
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <svg class="w-5 h-5 text-[#C1272D] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        <p class="text-xs sm:text-sm"><b>Fast &amp; Reliable Service:</b> Quick 10–15 minute prescription refills ready for fast pickup at 1018 Ogden Ave.</p>
                    </div>
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <svg class="w-5 h-5 text-[#C1272D] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        <p class="text-xs sm:text-sm"><b>Comprehensive Offerings:</b> From multi-dose blister packaging (Dis-Pill &amp; Cold Seal) and certified birth control prescribing to walk-in vaccines, DMV vision exams, and our toy aisle.</p>
                    </div>
                </div>
            </div>

            <!-- Pharmacist Kunal Badge Box -->
            <div class="p-5 sm:p-6 rounded-3xl bg-[#E8F0FE]/70 border border-[#0B2F5C]/15 shadow-sm space-y-3">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('images/kunal-shah.jpg') }}" alt="Kunal Shah, Pharm.D." class="w-12 h-12 rounded-full object-cover object-top shrink-0 border-2 border-[#0B2F5C]/20 shadow">
                    <div>
                        <h4 class="font-bold text-[#0B2F5C] text-sm sm:text-base">Kunal Shah, Pharm.D.</h4>
                        <p class="text-xs text-slate-500">St. John's University (Pharm.D., 2005) &bull; 26+ Years Experience &bull; Bronx &amp; Jamaica, NY</p>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                    "A community pharmacy should be more than a place to fill prescriptions&mdash;it should be a trusted healthcare destination where patients receive individualized attention, reliable guidance, and compassionate support."
                </p>
            </div>
        </div>

    </div>
</section>

<!-- "Comprehensive Care, Tailored for You" (3 Equal Height Cards Grid) -->
<div class="flex w-full bg-[#F8FAFC] border-y border-black/5 py-12 sm:py-16 lg:py-24">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 flex w-full flex-col gap-10 sm:gap-14">
        
        <section class="space-y-3 text-center">
            <h3 class="text-[#C1272D] font-bold text-xs sm:text-sm tracking-wider uppercase">Comprehensive Care, Tailored for You</h3>
            <h2 class="text-2xl sm:text-4xl font-bold text-[#0B2F5C] font-display">
                Comprehensive Care with A Personal Touch
            </h2>
        </section>

        <!-- 6 Cards Grid (Matching All Client Doc Requirements) -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7 w-full">
            
            <!-- Card 1: Fast 15-Minute Refills -->
            <div class="h-full flex flex-col justify-between gap-4 rounded-3xl bg-white p-6 sm:p-8 lg:p-9 shadow-lg border border-[#0B2F5C]/10 hover:-translate-y-1.5 transition duration-300">
                <div class="space-y-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-[#E8F0FE] flex items-center justify-center text-[#1A4FA0] shadow-sm">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-lg sm:text-xl text-[#0B2F5C]">Fast 15-Minute Refills</h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                            No waiting in long corporate pharmacy lines. Request your refills online or by phone, and they are prepared and ready for fast pickup in 10–15 minutes.
                        </p>
                    </div>
                </div>
                <!-- Bottom Color Bar (Navy #0B2F5C) -->
                <div class="mx-auto mt-6 w-full bg-[#0B2F5C] h-1 rounded-full"></div>
            </div>

            <!-- Card 2: Multi-Dose Adherence Packaging -->
            <div class="h-full flex flex-col justify-between gap-4 rounded-3xl bg-white p-6 sm:p-8 lg:p-9 shadow-lg border border-[#0B2F5C]/10 hover:-translate-y-1.5 transition duration-300">
                <div class="space-y-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-red-50 flex items-center justify-center text-[#C1272D] shadow-sm">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-lg sm:text-xl text-[#0B2F5C]">Multi-Dose Adherence Packs</h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                            We offer Dispill multi-dose packaging and Cold Seal Blister Card packaging for medication adherence—color-coded and organized by dose time to eliminate missed or double doses.
                        </p>
                    </div>
                </div>
                <!-- Bottom Color Bar (Crimson #C1272D) -->
                <div class="mx-auto mt-6 w-full bg-[#C1272D] h-1 rounded-full"></div>
            </div>

            <!-- Card 3: Walk-In Vaccinations -->
            <div class="h-full flex flex-col justify-between gap-4 rounded-3xl bg-white p-6 sm:p-8 lg:p-9 shadow-lg border border-[#0B2F5C]/10 hover:-translate-y-1.5 transition duration-300">
                <div class="space-y-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-sm">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-lg sm:text-xl text-[#0B2F5C]">Walk-In Vaccinations</h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                            No appointment needed. Stop by Mon–Fri 10am–6pm for flu shots, COVID boosters, Shingrix, RSV, and pneumonia vaccines with $0 copay on most plans.
                        </p>
                    </div>
                </div>
                <!-- Bottom Color Bar (Emerald) -->
                <div class="mx-auto mt-6 w-full bg-emerald-500 h-1 rounded-full"></div>
            </div>

            <!-- Card 4: Vision Test for NY DMV -->
            <div class="h-full flex flex-col justify-between gap-4 rounded-3xl bg-white p-6 sm:p-8 lg:p-9 shadow-lg border border-[#0B2F5C]/10 hover:-translate-y-1.5 transition duration-300">
                <div class="space-y-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-[#E8F0FE] flex items-center justify-center text-[#0B2F5C] shadow-sm">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-lg sm:text-xl text-[#0B2F5C]">Vision Test for NY DMV</h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                            Simplify your driver license renewal with quick and easy in-house vision tests. Results electronically submitted to the NY DMV in minutes.
                        </p>
                    </div>
                </div>
                <!-- Bottom Color Bar (Navy #0B2F5C) -->
                <div class="mx-auto mt-6 w-full bg-[#0B2F5C] h-1 rounded-full"></div>
            </div>

            <!-- Card 5: Passport Photos & Notary -->
            <div class="h-full flex flex-col justify-between gap-4 rounded-3xl bg-white p-6 sm:p-8 lg:p-9 shadow-lg border border-[#0B2F5C]/10 hover:-translate-y-1.5 transition duration-300">
                <div class="space-y-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-700 shadow-sm">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h3.28a1 1 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-lg sm:text-xl text-[#0B2F5C]">Passport Photos &amp; Notary</h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                            Instant 2x2 official photos for US passports and visas printed while you wait. Plus NY certified Notary Public and fast photocopies &amp; fax services on site.
                        </p>
                    </div>
                </div>
                <!-- Bottom Color Bar (Amber) -->
                <div class="mx-auto mt-6 w-full bg-amber-500 h-1 rounded-full"></div>
            </div>

            <!-- Card 6: Dedicated Toy Department & OTC -->
            <div class="h-full flex flex-col justify-between gap-4 rounded-3xl bg-white p-6 sm:p-8 lg:p-9 shadow-lg border border-[#0B2F5C]/10 hover:-translate-y-1.5 transition duration-300">
                <div class="space-y-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-700 shadow-sm">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-lg sm:text-xl text-[#0B2F5C]">In-Store Toy Department &amp; OTC</h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                            A neighborhood family favorite! Full aisle of board games, plush toys, and educational gifts alongside vitamins, baby care, and insurance OTC card acceptance.
                        </p>
                    </div>
                </div>
                <!-- Bottom Color Bar (Indigo) -->
                <div class="mx-auto mt-6 w-full bg-indigo-600 h-1 rounded-full"></div>
            </div>

        </section>

    </div>
</div>

<!-- "Refill & Transfer Your ℞ Today" Section -->
<div class="flex w-full bg-[#071E3C] py-12 sm:py-16 lg:py-24 text-white">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 my-auto flex w-full flex-col gap-10 sm:gap-14">
        
        <section class="space-y-3 text-center">
            <h3 class="text-[#C1272D] font-bold text-xs sm:text-sm tracking-wider uppercase">It's Quick and Easy</h3>
            <h2 class="text-2xl sm:text-4xl font-bold font-display text-white">
                Transfer Your ℞ Today
            </h2>
        </section>

        <section class="flex flex-col lg:flex-row items-center gap-8 lg:gap-14">
            
            <!-- Left Side Photography -->
            <div class="w-full lg:w-1/2 rounded-3xl overflow-hidden shadow-2xl border border-white/10 group">
                <img src="{{ asset('images/refill-your-rx.jpg') }}" alt="Prescription Medicine Bottles and Notes" class="w-full h-64 sm:h-80 lg:h-96 object-cover group-hover:scale-105 transition duration-500">
            </div>

            <!-- Right Side Copy & Button -->
            <div class="flex flex-col gap-4 sm:gap-5 w-full lg:w-1/2">
                <p class="text-lg font-bold sm:text-xl text-white">Fill the form today</p>
                <p class="text-slate-300 text-xs sm:text-base leading-relaxed">
                    Managing your prescriptions has never been more convenient. With our simple online form, you can request transfers in just a few clicks. Whether you're at home, work, or on the go, moving your prescriptions is now seamless and stress-free.
                </p>
                <p class="text-slate-300 text-xs sm:text-base leading-relaxed">
                    Just fill out the form, and we’ll ensure your medication is ready when you need it for quick in-store pickup.
                </p>
                <p class="text-base sm:text-lg font-bold text-white pt-1">
                    Experience hassle-free refills &mdash; Your Health, Made Simple!
                </p>
                <div class="pt-2">
                    <a href="{{ route('transfer') }}" class="w-full sm:w-fit inline-flex justify-center items-center gap-3 rounded-full bg-[#C1272D] hover:bg-[#a51d22] px-8 h-12 text-sm font-bold text-white transition-all shadow-lg hover:shadow-xl hover:scale-105">
                        <span>Transfer ℞ now</span>
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

        </section>

    </div>
</div>

<!-- Your Neighborhood Superhero Community Spotlight -->
<section class="py-12 sm:py-16 lg:py-20 bg-white border-b border-slate-100">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10">
        <div class="max-w-5xl mx-auto bg-[#F8FAFC] rounded-3xl sm:rounded-[2.5rem] border border-[#0B2F5C]/10 p-6 sm:p-10 lg:p-12 shadow-[0_20px_50px_-15px_rgba(11,47,92,0.1)]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <!-- Left: Community Copy -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 bg-[#E8F0FE] text-[#1A4FA0] px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#C1272D]"></span>
                        <span>Community Spirit &bull; Highbridge, Bronx</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display text-[#0B2F5C] leading-tight">
                        Your Neighborhood Superhero
                    </h2>

                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-0.5 bg-[#C1272D] shrink-0"></span>
                        <p class="text-sm sm:text-base font-serif italic text-[#0B2F5C] font-medium">
                            "Always in your corner &mdash; behind the counter and in the community."
                        </p>
                    </div>

                    <p class="text-slate-600 leading-relaxed text-xs sm:text-sm lg:text-base">
                        At <strong>R &amp; S Pioneer Pharmacy</strong>, caring for our South Bronx neighbors goes far beyond filling prescriptions. Whether we're suiting up to bring smiles to neighborhood kids and families or staying open 7 days a week to answer every health question, our team is proud to be a friendly, familiar face you can count on right here on Ogden Ave.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                            <div class="w-8 h-8 rounded-xl bg-red-50 text-[#C1272D] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <strong class="block text-xs font-bold text-[#0B2F5C]">Family &amp; Kid-Friendly</strong>
                                <span class="text-[11px] text-slate-500">Full in-store toy aisle &amp; warm care</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                            <div class="w-8 h-8 rounded-xl bg-[#E8F0FE] text-[#0B2F5C] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <strong class="block text-xs font-bold text-[#0B2F5C]">Here 7 Days a Week</strong>
                                <span class="text-[11px] text-slate-500">1018 Ogden Ave, Bronx NY</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Neighborhood Superhero Photo -->
                <div class="lg:col-span-5">
                    <div class="max-w-sm mx-auto lg:max-w-none rounded-3xl overflow-hidden shadow-xl border border-slate-200 relative group">
                        <img src="{{ asset('images/neighborhood-superhero.jpg') }}"
                             alt="Your Neighborhood Superhero team at R & S Pioneer Pharmacy in the South Bronx"
                             class="w-full aspect-[3/4] object-cover object-top group-hover:scale-105 transition duration-500"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#071E3C]/90 via-transparent to-transparent flex items-end p-4">
                            <div class="flex items-center gap-2 bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-xl shadow text-xs font-bold text-[#0B2F5C]">
                                <span class="w-2 h-2 rounded-full bg-[#C1272D] shrink-0"></span>
                                <span>Your Neighborhood Superhero &bull; Highbridge</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- "Walk-In Vaccination Services" (8-Card Grid) -->
<div class="flex w-full bg-white py-12 sm:py-16 lg:py-24 text-slate-900">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 my-auto flex w-full flex-col gap-10 sm:gap-14">
        
        <section class="space-y-3 text-center">
            <h3 class="text-[#C1272D] font-bold text-xs sm:text-sm tracking-wider uppercase">Walk-In Vaccination Services</h3>
            <h2 class="text-2xl sm:text-4xl font-bold font-display text-[#0B2F5C]">No Appointment Needed Just Walk In!</h2>
            <h3 class="text-base sm:text-xl text-slate-600 font-medium">Welcome 10 AM &ndash; 6 PM on weekdays</h3>
        </section>

        <!-- 8 Vaccine Cards Grid: 1 col on mobile, 2 on tablet, 4 on desktop -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            
            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    Flu Vaccine
                    <span class="block text-xs font-normal text-slate-500 mt-1">Seasonal Quadrivalent</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    Covid-19 Vaccine
                    <span class="block text-xs font-normal text-slate-500 mt-1">Updated Boosters</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    High-Dose Senior Flu
                    <span class="block text-xs font-normal text-slate-500 mt-1">Ages 65 and Older</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    Shingrix (50+)
                    <span class="block text-xs font-normal text-slate-500 mt-1">Shingles 2-Dose Series</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    RSV Vaccine
                    <span class="block text-xs font-normal text-slate-500 mt-1">60+, High-Risk Populations</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    Prevnar 20 / Pneumo
                    <span class="block text-xs font-normal text-slate-500 mt-1">65+, Specific Populations</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    Tdap Vaccine
                    <span class="block text-xs font-normal text-slate-500 mt-1">Tetanus &amp; Whooping Cough</span>
                </div>
            </div>

            <div style="box-shadow: 0 8px 25px rgba(11,47,92,0.08)" class="h-full flex flex-col justify-between rounded-3xl bg-white p-6 text-center border border-[#0B2F5C]/10 hover:border-[#1A4FA0]/50 hover:-translate-y-1 transition duration-300">
                <div class="text-lg sm:text-xl font-bold text-[#0B2F5C]">
                    Hepatitis B / MMR
                    <span class="block text-xs font-normal text-slate-500 mt-1">Adult Preventive Care</span>
                </div>
            </div>

        </section>

        <div class="text-center pt-2">
            <a href="{{ route('vaccinations') }}" class="font-bold text-[#C1272D] hover:underline text-xs sm:text-sm inline-flex items-center gap-1.5">
                <span>View Full Walk-In Vaccination Guide &amp; Insurance Details</span> &rarr;
            </a>
        </div>

    </div>
</div>

<!-- "Your Health, Our Commitment — Why Choose Us?" (6 Cards Grid) -->
<div class="flex w-full bg-[#0B2F5C] py-12 sm:py-16 lg:py-24 text-white">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 my-auto flex w-full flex-col gap-10 sm:gap-14 text-white">
        
        <section class="space-y-3 text-center">
            <h3 class="text-[#E8F0FE] font-bold text-xs sm:text-sm tracking-wider uppercase">Your Health, Our Commitment</h3>
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold font-display text-white">Why Choose Us?</h2>
        </section>

        <section class="flex flex-col sm:flex-row items-center justify-center gap-6 max-w-4xl mx-auto text-center">
            <p class="text-white/95 text-xs sm:text-base leading-relaxed">
                At R &amp; S Pioneer Pharmacy, we’ve been serving our community since 2006 with a legacy of trust and reliability. We offer tailored healthcare solutions with fast and friendly service, plus conveniences like 15-minute refills, custom Dis-Pill blister packaging, and personal pharmacist access. When you choose us, you’re choosing a partner in your health who prioritizes your needs every step of the way.
            </p>
        </section>

        <div class="text-center -mt-4 sm:-mt-6">
            <a class="inline-flex items-center gap-2 font-bold text-xs sm:text-sm text-white hover:underline" href="{{ route('about') }}">
                <span>More About Us</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

        <!-- 6 Cards Grid -->
        <section class="grid w-full grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 text-slate-900">
            
            <div class="h-full flex flex-col justify-start space-y-2.5 rounded-2xl bg-white p-6 sm:p-7 lg:p-8 shadow-xl hover:-translate-y-1 transition duration-300 border border-black/5">
                <h4 class="font-bold text-[#0B2F5C] text-lg sm:text-xl">Trusted Expertise</h4>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Over 26 years of retail and community pharmacy experience, offering reliable advice and personalized care.</p>
            </div>

            <div class="h-full flex flex-col justify-start space-y-2.5 rounded-2xl bg-white p-6 sm:p-7 lg:p-8 shadow-xl hover:-translate-y-1 transition duration-300 border border-black/5">
                <h4 class="font-bold text-[#0B2F5C] text-lg sm:text-xl">Community Focused</h4>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Deeply rooted in the South Bronx and Highbridge with a commitment to local well-being.</p>
            </div>

            <div class="h-full flex flex-col justify-start space-y-2.5 rounded-2xl bg-white p-6 sm:p-7 lg:p-8 shadow-xl hover:-translate-y-1 transition duration-300 border border-black/5">
                <h4 class="font-bold text-[#0B2F5C] text-lg sm:text-xl">Consistent Reliability</h4>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Always dependable, open 7 days a week, ensuring peace of mind for your family.</p>
            </div>

            <div class="h-full flex flex-col justify-start space-y-2.5 rounded-2xl bg-white p-6 sm:p-7 lg:p-8 shadow-xl hover:-translate-y-1 transition duration-300 border border-black/5">
                <h4 class="font-bold text-[#0B2F5C] text-lg sm:text-xl">Genuine Care</h4>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">"We're the pharmacy that cares." We prioritize your health and happiness in every interaction.</p>
            </div>

            <div class="h-full flex flex-col justify-start space-y-2.5 rounded-2xl bg-white p-6 sm:p-7 lg:p-8 shadow-xl hover:-translate-y-1 transition duration-300 border border-black/5">
                <h4 class="font-bold text-[#0B2F5C] text-lg sm:text-xl">Bilingual Support</h4>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Clear communication in English &amp; Español with honest guidance and no surprises.</p>
            </div>

            <div class="h-full flex flex-col justify-start space-y-2.5 rounded-2xl bg-white p-6 sm:p-7 lg:p-8 shadow-xl hover:-translate-y-1 transition duration-300 border border-black/5">
                <h4 class="font-bold text-[#0B2F5C] text-lg sm:text-xl">Full Family Convenience</h4>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Prescriptions, blister packs, DMV vision test, passport photos, and our dedicated toy aisle.</p>
            </div>

        </section>

    </div>
</div>

<!-- "Welcome to a Better Pharmacy Experience" (Split Storefront Image + Map) -->
<div class="flex w-full bg-white py-12 sm:py-16 lg:py-24 text-slate-900">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 md:px-10 my-auto flex w-full flex-col gap-10 sm:gap-14">
        
        <section class="space-y-3 text-center">
            <h3 class="text-[#C1272D] font-bold text-xs sm:text-sm tracking-wider uppercase">Welcome to a Better Pharmacy Experience</h3>
            <h2 class="text-2xl sm:text-4xl font-bold font-display text-[#0B2F5C]">
                Effortless Prescription Transfers, Personalized Care
            </h2>
        </section>

        <section class="flex flex-col lg:flex-row items-center gap-8 lg:gap-14">
            
            <div class="flex flex-col gap-4 sm:gap-5 w-full lg:w-1/2">
                <p class="text-lg font-bold sm:text-xl text-[#0B2F5C]">
                    Switching to R &amp; S Pioneer is Fast &amp; Simple
                </p>
                <p class="text-slate-600 text-xs sm:text-base leading-relaxed">
                    Moving your prescriptions is simple and stress-free. Our easy transfer process ensures you can seamlessly move your prescriptions and start enjoying our personalized care without any hassle.
                </p>
                <p class="text-slate-600 text-xs sm:text-base leading-relaxed">
                    No long lines, no complicated forms—just fill out our transfer form, and we’ll take care of everything, from contacting your old pharmacy to organizing your prescriptions.
                </p>
                <p class="text-base sm:text-lg font-bold text-[#0B2F5C] pt-1">
                    Join us today and experience the difference in a pharmacy that truly puts your needs first.
                </p>
                <div class="pt-2">
                    <a href="{{ route('transfer') }}" class="w-full sm:w-fit inline-flex justify-center items-center gap-3 rounded-full bg-[#0B2F5C] hover:bg-[#071E3C] px-8 h-12 text-sm font-bold text-white transition-all shadow-md hover:shadow-lg hover:scale-105">
                        <span>Transfer ℞ Now</span>
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Right: Storefront Photo & Interactive Map -->
            <div class="w-full lg:w-1/2 space-y-6">
                <!-- Storefront Photo -->
                <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 group">
                    <img src="{{ asset('images/home-hero-slide-1.jpg') }}" alt="R & S Pioneer Pharmacy 1018 Ogden Ave Storefront" class="w-full h-auto block group-hover:scale-105 transition duration-500" loading="lazy">
                </div>

                <!-- Store Location Map Card -->
                <div class="bg-[#F8FAFC] p-5 sm:p-6 rounded-3xl border border-[#0B2F5C]/10 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-[#0B2F5C] text-sm sm:text-base">Visit R &amp; S Pioneer Pharmacy</h4>
                            <p class="text-xs text-slate-500">1018 Ogden Ave, Bronx NY 10452 &bull; Highbridge</p>
                        </div>
                        <a href="https://www.google.com/maps?q=1018+Ogden+Ave+Bronx+NY+10452" target="_blank" rel="noopener" class="text-xs text-[#C1272D] font-bold hover:underline shrink-0">
                            Directions &rarr;
                        </a>
                    </div>
                    <div class="rounded-2xl overflow-hidden h-52 sm:h-60 border border-slate-200">
                        <iframe 
                            title="R & S Pioneer Pharmacy Location Map"
                            src="https://maps.google.com/maps?q=1018+Ogden+Ave,+Bronx,+NY+10452&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                            width="100%" 
                            height="100%" 
                            class="w-full h-full border-0" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>

        </section>

    </div>
</div>

<!-- Home Hero Banner Carousel Auto-Scroll Script -->
<script>
    (function () {
        const slides = document.querySelectorAll('#hero-carousel-container .hero-slide');
        const dots = document.querySelectorAll('#hero-carousel-container .hero-dot');
        const labelEl = document.getElementById('hero-slide-label');
        const totalHeroSlides = slides.length;
        if (!totalHeroSlides) {
            return;
        }

        let currentHeroSlide = 0;
        let heroTimer = null;
        const autoPlayInterval = 4500;

        function updateSlide(index) {
            currentHeroSlide = (index + totalHeroSlides) % totalHeroSlides;

            slides.forEach((slide, i) => {
                if (i === currentHeroSlide) {
                    slide.classList.remove('opacity-0', 'pointer-events-none');
                    slide.classList.add('opacity-100');
                    if (labelEl && slide.dataset.label) {
                        labelEl.textContent = slide.dataset.label;
                    }
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                }
            });

            dots.forEach((dot, i) => {
                if (i === currentHeroSlide) {
                    dot.classList.remove('w-1.5', 'bg-white/45');
                    dot.classList.add('w-5', 'bg-white');
                } else {
                    dot.classList.remove('w-5', 'bg-white');
                    dot.classList.add('w-1.5', 'bg-white/45');
                }
            });
        }

        window.heroCarouselNext = function () {
            updateSlide(currentHeroSlide + 1);
            restartTimer();
        };

        window.heroCarouselPrev = function () {
            updateSlide(currentHeroSlide - 1);
            restartTimer();
        };

        window.heroCarouselGoTo = function (index) {
            updateSlide(index);
            restartTimer();
        };

        function startTimer() {
            stopTimer();
            heroTimer = setInterval(function () {
                updateSlide(currentHeroSlide + 1);
            }, autoPlayInterval);
        }

        function stopTimer() {
            if (heroTimer) {
                clearInterval(heroTimer);
                heroTimer = null;
            }
        }

        function restartTimer() {
            startTimer();
        }

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopTimer();
            } else {
                startTimer();
            }
        });

        const showcaseFrame = document.getElementById('hero-showcase-frame');
        if (showcaseFrame) {
            let startTouchX = 0;
            let startTouchY = 0;

            showcaseFrame.addEventListener('touchstart', function (e) {
                startTouchX = e.changedTouches[0].clientX;
                startTouchY = e.changedTouches[0].clientY;
            }, { passive: true });

            showcaseFrame.addEventListener('touchend', function (e) {
                const diffX = e.changedTouches[0].clientX - startTouchX;
                const diffY = e.changedTouches[0].clientY - startTouchY;
                if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
                    if (diffX < 0) {
                        window.heroCarouselNext();
                    } else {
                        window.heroCarouselPrev();
                    }
                }
            }, { passive: true });
        }

        updateSlide(0);
        startTimer();
    })();
</script>
@endsection
