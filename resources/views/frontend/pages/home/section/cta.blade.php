{{-- =========================================================
    QUICK APPLICATION CALLOUT
========================================================= --}}
<section aria-label="Quick Application Callout" class="relative overflow-hidden bg-white py-10 sm:py-12 lg:py-20">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Main Banner Card --}}
        <div class="relative overflow-hidden rounded-2xl bg-brand-950 px-5 py-10 shadow-2xl sm:rounded-3xl sm:px-8 sm:py-12 lg:px-16 lg:py-16">

            {{-- Ambient Glow Elements --}}
            <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-secondary-500/20 blur-[80px] sm:-right-24 sm:-top-24 sm:h-80 sm:w-80 sm:blur-[100px]"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-brand-500/30 blur-[80px] sm:-bottom-24 sm:-left-24 sm:h-80 sm:w-80 sm:blur-[100px]"></div>

            {{-- Subtle Background Image with Gradient Overlay --}}
            <div class="absolute inset-0 opacity-15 mix-blend-luminosity">
                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuD73VTZPW1GD8oymxYSkKHoyNSM2quckKcvPe2LERChkVToRk746QL_glBYdDIhhMc4ko5Kzz3y89rVJ0FYW9hWUo2FEa7YtexPW0JfsHhMI4-nyGb3S5lwO_fY_12MtdOBC1N0KVbsuUdsn2I4hfNPe3-eRYmHozShCZ_7CXSL9LPhP69pvjFwFETcCTqlczcVS6QRXsJ1vfStGL9mysBmxFL6EEjxeXi0rSA0Q8AcdJjnd-Jsb9A0Uw"
                     alt="" class="h-full w-full object-cover">
            </div>
            <div class="absolute inset-0 bg-gradient-to-b from-brand-950 via-brand-950/90 to-brand-950/70 sm:bg-gradient-to-r"></div>

            {{-- Content Layout --}}
            <div class="relative z-10 flex flex-col gap-6 sm:gap-8 lg:flex-row lg:items-center lg:justify-between lg:gap-12">

                <div class="max-w-2xl space-y-3 sm:space-y-4">

                    {{-- Mini Eyebrow Badge --}}
                    <div class="inline-flex items-center gap-2 rounded-full border border-secondary-500/30 bg-secondary-500/10 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.15em] text-secondary-400 backdrop-blur-md sm:px-3.5 sm:text-[11px] sm:tracking-[0.2em]">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-secondary-400"></span>
                        <span>Start Your Journey</span>
                    </div>

                    {{-- Heading --}}
                    <h2 class="text-xl font-black tracking-tight text-white sm:text-2xl md:text-3xl lg:text-4xl">
                        Build a Better Future With
                        <br class="hidden sm:inline">
                        <span class="text-secondary-400">
                            Career Skills Institute Australia
                        </span>
                    </h2>

                    {{-- Description --}}
                    <p class="text-sm leading-relaxed text-brand-100 sm:text-base lg:text-lg">
                        You deserve better career growth and industry recognition. Start with our quick Free Eligibility Assessment and our senior consultant will contact you directly.
                    </p>
                </div>

                {{-- Action CTA Button --}}
                <a href="{{route('eligibility')}}"
                   class="group inline-flex w-full shrink-0 items-center justify-center gap-2.5 rounded-xl bg-secondary-500 px-6 py-3.5 text-sm font-extrabold text-slate-950 shadow-lg shadow-secondary-500/25 transition-all duration-300
                          hover:scale-[1.02] hover:bg-secondary-400 hover:shadow-secondary-500/40 active:scale-95
                          sm:w-auto sm:gap-3 sm:rounded-2xl sm:px-8 sm:py-4">
                    
                    <span>Check Your Eligibility</span>

                    <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" />
                    </svg>
                </a>

            </div>
        </div>
    </div>
</section>