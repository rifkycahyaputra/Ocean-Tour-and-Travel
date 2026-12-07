@extends('main')

@section('content')

<section class="relative h-[70vh] min-h-[520px] flex items-end overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img
            src="https://images.unsplash.com/photo-1604999565976-8913ad2ddb7c?w=1920&h=900&fit=crop&q=90"
            alt="{{ __('about.hero_badge') }}"
            class="w-full h-full object-cover"
            id="about-hero-img">
        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/50 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/70 via-white/20 to-transparent"></div>
    </div>

    <div class="relative z-20 w-full px-8 lg:px-16 pb-20 lg:pb-28">
        <div class="max-w-4xl">
            <div class="flex items-center gap-3 mb-3 about-anim" style="animation-delay:0.1s">
                <div class="w-12 h-px bg-[#1a2a3a]"></div>
                <span class="font-sans text-[#1a2a3a] text-xs tracking-[0.25em] uppercase">{{ __('about.hero_badge') }}</span>
            </div>
            <h1 class="font-jakarta text-[#1a2a3a] leading-none mb-4 about-anim" style="animation-delay:0.25s; font-size: clamp(3rem, 8vw, 6.5rem);">
                {!! __('about.hero_title') !!}
            </h1>
            <p class="font-sans text-[#4a5a6a] text-base lg:text-lg max-w-lg leading-relaxed about-anim" style="animation-delay:0.4s">
                {{ __('about.hero_description') }}
            </p>
        </div>
    </div>
</section>

<section class="bg-white py-28 px-8 lg:px-16 overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

        <div class="relative h-[520px] reveal">
            <img src="https://images.unsplash.com/photo-1552733407-5d5c46c3bb3b?w=600&h=700&fit=crop&q=85"
                alt="Bali Journey"
                class="absolute left-0 top-0 w-[58%] h-[75%] object-cover shadow-2xl z-10">
            <img src="https://images.unsplash.com/photo-1591476808544-7a9999edcae8?w=500&h=400&fit=crop&q=85"
                alt="Team"
                class="absolute right-0 bottom-0 w-[56%] h-[56%] object-cover shadow-2xl z-10">
            <div class="absolute top-[55%] left-[38%] z-20 bg-[#c9a84c] text-white px-6 py-5 shadow-xl">
                <div class="font-jakarta text-4xl font-bold leading-none">15+</div>
                <div class="font-sans text-xs tracking-widest uppercase mt-1 opacity-80">{{ __('about.years_experience') }}</div>
            </div>
            <div class="absolute -bottom-4 -right-4 w-3/5 h-3/5 border border-[#c9a84c]/20 z-0"></div>
        </div>

        <div class="reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('about.story_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 mb-6 leading-tight" style="font-size: clamp(2.2rem, 4.5vw, 3.5rem);">
                {!! __('about.story_title') !!}
            </h2>
            <div class="w-14 h-px bg-[#c9a84c] mb-8"></div>

            <p class="font-sans text-[#4a5a6a] leading-relaxed mb-5">
                {{ __('about.story_text_1') }}
            </p>
            <p class="font-sans text-[#4a5a6a] leading-relaxed mb-10">
                {{ __('about.story_text_2') }}
            </p>

            <div class="flex flex-col gap-4">
                <div class="flex items-start gap-4 group">
                    <div class="w-8 h-8 bg-[#c9a84c]/10 border border-[#c9a84c]/30 flex items-center justify-center flex-shrink-0 mt-0.5 group-hover:bg-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide mb-1">{{ __('about.value_1_title') }}</h4>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.value_1_desc') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 group">
                    <div class="w-8 h-8 bg-[#c9a84c]/10 border border-[#c9a84c]/30 flex items-center justify-center flex-shrink-0 mt-0.5 group-hover:bg-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide mb-1">{{ __('about.value_2_title') }}</h4>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.value_2_desc') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 group">
                    <div class="w-8 h-8 bg-[#c9a84c]/10 border border-[#c9a84c]/30 flex items-center justify-center flex-shrink-0 mt-0.5 group-hover:bg-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide mb-1">{{ __('about.value_3_title') }}</h4>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.value_3_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#1a2a3a] py-20 px-8 lg:px-16 overflow-hidden relative">
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <span class="font-jakarta text-white/[0.03] font-bold select-none" style="font-size: clamp(4rem, 15vw, 12rem); white-space: nowrap;">OCEAN TOUR</span>
    </div>

    <div class="max-w-7xl mx-auto relative">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-0.5">
            <div class="stat-item text-center py-12 px-6 border border-white/5 hover:border-[#c9a84c]/30 transition-colors duration-500 reveal group">
                <div class="font-jakarta text-white font-bold mb-2 stat-number" data-target="25000" style="font-size: clamp(2.5rem, 5vw, 4rem);">0</div>
                <div class="w-8 h-px bg-[#c9a84c] mx-auto mb-3 group-hover:w-16 transition-all duration-500"></div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-[0.25em] uppercase">{{ __('about.stats_happy_travelers') }}</div>
            </div>
            <div class="stat-item text-center py-12 px-6 border border-white/5 hover:border-[#c9a84c]/30 transition-colors duration-500 reveal group">
                <div class="font-jakarta text-white font-bold mb-2 stat-number" data-target="80" style="font-size: clamp(2.5rem, 5vw, 4rem);">0</div>
                <div class="w-8 h-px bg-[#c9a84c] mx-auto mb-3 group-hover:w-16 transition-all duration-500"></div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-[0.25em] uppercase">{{ __('about.stats_countries') }}</div>
            </div>
            <div class="stat-item text-center py-12 px-6 border border-white/5 hover:border-[#c9a84c]/30 transition-colors duration-500 reveal group">
                <div class="font-jakarta text-white font-bold mb-2 stat-number" data-target="15" style="font-size: clamp(2.5rem, 5vw, 4rem);">0</div>
                <div class="w-8 h-px bg-[#c9a84c] mx-auto mb-3 group-hover:w-16 transition-all duration-500"></div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-[0.25em] uppercase">{{ __('about.stats_years') }}</div>
            </div>
            <div class="stat-item text-center py-12 px-6 border border-white/5 hover:border-[#c9a84c]/30 transition-colors duration-500 reveal group">
                <div class="font-jakarta text-white font-bold mb-2 stat-number" data-target="98" style="font-size: clamp(2.5rem, 5vw, 4rem);">0</div>
                <div class="w-8 h-px bg-[#c9a84c] mx-auto mb-3 group-hover:w-16 transition-all duration-500"></div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-[0.25em] uppercase">{{ __('about.stats_satisfaction') }}</div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#f5f7fa] py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-20 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('about.vision_mission_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.2rem, 5vw, 3.8rem);">
                {!! __('about.vision_mission_title') !!}
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0.5">
            <div class="bg-white p-12 lg:p-16 reveal group hover:shadow-xl transition-shadow duration-500">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-[#c9a84c] flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-sans text-[#c9a84c] text-xs tracking-[0.25em] uppercase mb-1">{{ __('about.vision_label') }}</div>
                        <h3 class="font-jakarta text-[#1a2a3a] text-2xl font-bold">{{ __('about.vision_title') }}</h3>
                    </div>
                </div>
                <div class="w-14 h-px bg-[#c9a84c]/30 mb-8 group-hover:w-24 transition-all duration-500"></div>
                <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-6">
                    {{ __('about.vision_quote') }}
                </p>
                <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">
                    {{ __('about.vision_description') }}
                </p>
            </div>

            <div class="bg-white p-12 lg:p-16 reveal group hover:shadow-xl transition-shadow duration-500">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-[#1a2a3a] flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-sans text-[#c9a84c] text-xs tracking-[0.25em] uppercase mb-1">{{ __('about.mission_label') }}</div>
                        <h3 class="font-jakarta text-[#1a2a3a] text-2xl font-bold">{{ __('about.mission_title') }}</h3>
                    </div>
                </div>
                <div class="w-14 h-px bg-[#c9a84c]/30 mb-8 group-hover:w-24 transition-all duration-500"></div>
                <div class="space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#c9a84c] mt-2 flex-shrink-0"></div>
                        <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">{{ __('about.mission_1') }}</p>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#c9a84c] mt-2 flex-shrink-0"></div>
                        <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">{{ __('about.mission_2') }}</p>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#c9a84c] mt-2 flex-shrink-0"></div>
                        <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">{{ __('about.mission_3') }}</p>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#c9a84c] mt-2 flex-shrink-0"></div>
                        <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">{{ __('about.mission_4') }}</p>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#c9a84c] mt-2 flex-shrink-0"></div>
                        <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">{{ __('about.mission_5') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('about.team_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.2rem, 5vw, 3.8rem);">
                {!! __('about.team_title') !!}
            </h2>
            <p class="font-sans text-[#8a9aaa] text-sm max-w-lg mx-auto mt-4 leading-relaxed">
                {{ __('about.team_description') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-0.5 reveal">
            <div class="team-card group relative overflow-hidden bg-[#f5f7fa] hover:bg-white transition-colors duration-500 shadow-sm">
                <div class="relative overflow-hidden" style="height: 280px;">
                    <img src="{{ asset('img/josse.jpeg') }}"
                        alt="{{ __('about.team_member_1_name') }}"
                        class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer hover:bg-white transition-colors duration-300">
                            <svg class="w-4 h-4 text-white hover:text-[#c9a84c]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </div>
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer hover:bg-white transition-colors duration-300">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-b-2 border-transparent group-hover:border-[#c9a84c] transition-colors duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-lg font-bold mb-1">{{ __('about.team_member_1_name') }}</h3>
                    <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mb-3">{{ __('about.team_member_1_role') }}</p>
                    <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">{{ __('about.team_member_1_desc') }}</p>
                </div>
            </div>

            <div class="team-card group relative overflow-hidden bg-[#f5f7fa] hover:bg-white transition-colors duration-500 shadow-sm">
                <div class="relative overflow-hidden" style="height: 280px;">
                    <img src="{{ asset('img/yerry.jpeg') }}"
                        alt="{{ __('about.team_member_2_name') }}"
                        class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </div>
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-b-2 border-transparent group-hover:border-[#c9a84c] transition-colors duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-lg font-bold mb-1">{{ __('about.team_member_2_name') }}</h3>
                    <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mb-3">{{ __('about.team_member_2_role') }}</p>
                    <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">{{ __('about.team_member_2_desc') }}</p>
                </div>
            </div>

            <div class="team-card group relative overflow-hidden bg-[#f5f7fa] hover:bg-white transition-colors duration-500 shadow-sm">
                <div class="relative overflow-hidden" style="height: 280px;">
                    <img src="{{ asset('img/hatab.jpeg') }}"
                        alt="{{ __('about.team_member_3_name') }}"
                        class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </div>
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-b-2 border-transparent group-hover:border-[#c9a84c] transition-colors duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-lg font-bold mb-1">{{ __('about.team_member_3_name') }}</h3>
                    <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mb-3">{{ __('about.team_member_3_role') }}</p>
                    <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">{{ __('about.team_member_3_desc') }}</p>
                </div>
            </div>

            <div class="team-card group relative overflow-hidden bg-[#f5f7fa] hover:bg-white transition-colors duration-500 shadow-sm">
                <div class="relative overflow-hidden" style="height: 280px;">
                    <img src="{{ asset('img/risky.jpeg') }}"
                        alt="{{ __('about.team_member_4_name') }}"
                        class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </div>
                        <div class="w-8 h-8 bg-[#c9a84c] flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-b-2 border-transparent group-hover:border-[#c9a84c] transition-colors duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-lg font-bold mb-1">{{ __('about.team_member_4_name') }}</h3>
                    <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mb-3">{{ __('about.team_member_4_role') }}</p>
                    <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">{{ __('about.team_member_4_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#f5f7fa] py-28 px-8 lg:px-16 overflow-hidden">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-20 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('about.milestone_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.2rem, 5vw, 3.8rem);">
                {!! __('about.milestone_title') !!}
            </h2>
        </div>

        <div class="relative">
            <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-px bg-[#1a2a3a]/10 -translate-x-1/2"></div>

            <div class="space-y-0">

                <div class="timeline-item relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 pb-16 reveal">
                    <div class="lg:text-right lg:pr-16">
                        <div class="inline-block bg-[#c9a84c] text-white font-jakarta font-bold text-xl px-5 py-2 mb-4">2009</div>
                        <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-3">{{ __('about.milestone_2009_title') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.milestone_2009_desc') }}</p>
                    </div>
                    <div class="hidden lg:flex items-start justify-start pl-16 pt-3">
                        <div class="absolute left-1/2 -translate-x-1/2 w-4 h-4 bg-[#c9a84c] border-4 border-white shadow-md mt-3"></div>
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=300&h=200&fit=crop&q=80" alt="2009" class="w-48 h-28 object-cover opacity-70">
                    </div>
                </div>

                <div class="timeline-item relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 pb-16 reveal">
                    <div class="hidden lg:flex items-start justify-end pr-16 pt-3">
                        <div class="absolute left-1/2 -translate-x-1/2 w-4 h-4 bg-[#c9a84c] border-4 border-white shadow-md mt-3"></div>
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&h=200&fit=crop&q=80" alt="2013" class="w-48 h-28 object-cover opacity-70">
                    </div>
                    <div class="lg:pl-16">
                        <div class="inline-block bg-[#1a2a3a] text-[#c9a84c] font-jakarta font-bold text-xl px-5 py-2 mb-4">2013</div>
                        <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-3">{{ __('about.milestone_2013_title') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.milestone_2013_desc') }}</p>
                    </div>
                </div>

                <div class="timeline-item relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 pb-16 reveal">
                    <div class="lg:text-right lg:pr-16">
                        <div class="inline-block bg-[#c9a84c] text-white font-jakarta font-bold text-xl px-5 py-2 mb-4">2017</div>
                        <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-3">{{ __('about.milestone_2017_title') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.milestone_2017_desc') }}</p>
                    </div>
                    <div class="hidden lg:flex items-start justify-start pl-16 pt-3">
                        <div class="absolute left-1/2 -translate-x-1/2 w-4 h-4 bg-[#c9a84c] border-4 border-white shadow-md mt-3"></div>
                        <img src="https://images.unsplash.com/photo-1539635278303-d4002c07eae3?w=300&h=200&fit=crop&q=80" alt="2017" class="w-48 h-28 object-cover opacity-70">
                    </div>
                </div>

                <div class="timeline-item relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 reveal">
                    <div class="hidden lg:flex items-start justify-end pr-16 pt-3">
                        <div class="absolute left-1/2 -translate-x-1/2 w-4 h-4 bg-[#c9a84c] border-4 border-white shadow-md mt-3"></div>
                        <img src="https://images.unsplash.com/photo-1596436895285-6c527b6aac1a?w=300&h=200&fit=crop&q=80" alt="2024" class="w-48 h-28 object-cover opacity-70">
                    </div>
                    <div class="lg:pl-16">
                        <div class="inline-block bg-[#1a2a3a] text-[#c9a84c] font-jakarta font-bold text-xl px-5 py-2 mb-4">2024</div>
                        <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-3">{{ __('about.milestone_2024_title') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">{{ __('about.milestone_2024_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('about.awards_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.2rem, 5vw, 3.8rem);">
                {!! __('about.awards_title') !!}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-0.5 reveal">
            <div class="award-card group flex flex-col items-center text-center p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-14 h-14 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-6 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-colors duration-500">
                    <svg class="w-7 h-7 text-[#c9a84c] group-hover:text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-sm tracking-wide mb-2 transition-colors duration-300">{{ __('about.award_1_title') }}</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">{{ __('about.award_1_desc') }}</p>
            </div>

            <div class="award-card group flex flex-col items-center text-center p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-14 h-14 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-6 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-colors duration-500">
                    <svg class="w-7 h-7 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-sm tracking-wide mb-2 transition-colors duration-300">{{ __('about.award_2_title') }}</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">{{ __('about.award_2_desc') }}</p>
            </div>

            <div class="award-card group flex flex-col items-center text-center p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-14 h-14 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-6 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-colors duration-500">
                    <svg class="w-7 h-7 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-sm tracking-wide mb-2 transition-colors duration-300">{{ __('about.award_3_title') }}</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">{{ __('about.award_3_desc') }}</p>
            </div>

            <div class="award-card group flex flex-col items-center text-center p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-14 h-14 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-6 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-colors duration-500">
                    <svg class="w-7 h-7 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-sm tracking-wide mb-2 transition-colors duration-300">{{ __('about.award_4_title') }}</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">{{ __('about.award_4_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="relative bg-[#1a2a3a] py-32 px-8 lg:px-16 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1920&h=600&fit=crop&q=80"
            alt="Bali"
            class="w-full h-full object-cover opacity-10">
    </div>
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <span class="font-jakarta text-white/5 font-bold select-none" style="font-size: clamp(5rem, 18vw, 14rem); white-space: nowrap;">OCEAN</span>
    </div>

    <div class="relative max-w-3xl mx-auto text-center reveal">
        <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('about.cta_badge') }}</span>
        <h2 class="font-jakarta text-white mt-5 mb-6 leading-tight" style="font-size: clamp(2.2rem, 5vw, 4rem);">
            {!! __('about.cta_title') !!}
        </h2>
        <p class="font-sans text-white/50 text-sm mb-12 max-w-md mx-auto leading-relaxed">
            {{ __('about.cta_description') }}
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('tours.index') }}"
                class="group inline-flex items-center gap-3 bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans font-medium text-sm tracking-widest uppercase px-10 py-4 transition-all duration-300">
                {{ __('about.cta_button') }}
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<style>
    /* Hero about animations */
    .about-anim {
        opacity: 0;
        transform: translateY(28px);
        animation: aboutFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes aboutFadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Scroll reveal */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Stats number accent */
    .stat-number::after {
        content: attr(data-suffix);
    }

    /* Team card hover lift */
    .team-card {
        transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.4s ease;
    }

    .team-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 60px rgba(26, 42, 58, 0.12);
    }

    /* Timeline dots pulse */
    .timeline-item:last-child .absolute.w-4.h-4 {
        animation: dotPulse 2s ease-in-out infinite;
    }

    @keyframes dotPulse {

        0%,
        100% {
            box-shadow: 0 0 0 0 rgba(201, 168, 76, 0.4);
        }

        50% {
            box-shadow: 0 0 0 8px rgba(201, 168, 76, 0);
        }
    }

    /* Award card text transition fix */
    .award-card h4 {
        transition: color 0.3s ease;
    }
</style>

<script>
    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                revealObs.unobserve(e.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -60px 0px'
    });
    reveals.forEach(el => revealObs.observe(el));

    // Hero parallax
    const heroImg = document.getElementById('about-hero-img');
    if (heroImg) {
        window.addEventListener('scroll', () => {
            const y = window.scrollY;
            if (y < window.innerHeight) {
                heroImg.style.transform = `translateY(${y * 0.25}px)`;
            }
        }, {
            passive: true
        });
    }

    // Animated stat counters
    const statNumbers = document.querySelectorAll('.stat-number');
    const countObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.target);
                const duration = 1800;
                const step = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    const display = target >= 1000 ?
                        (current >= 1000 ? Math.floor(current / 1000) + 'K' : Math.floor(current).toLocaleString()) :
                        Math.floor(current);
                    el.textContent = display;
                }, 16);

                countObs.unobserve(el);
            }
        });
    }, {
        threshold: 0.5
    });
    statNumbers.forEach(el => countObs.observe(el));
</script>

@endsection
