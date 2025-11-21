@extends('layouts.app')

@section('content')
<div x-data="{ mobileMenu: false }">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-md z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-primary-600">
                        🤖 {{ __('site_name') }}
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-gray-900 transition">{{ __('nav_features') }}</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-gray-900 transition">{{ __('nav_how_it_works') }}</a>
                    <a href="#pricing" class="text-gray-600 hover:text-gray-900 transition">{{ __('nav_pricing') }}</a>
                    <a href="#faq" class="text-gray-600 hover:text-gray-900 transition">{{ __('nav_faq') }}</a>

                    <!-- Language Switcher -->
                    <div class="flex items-center space-x-2 text-sm">
                        <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'font-bold text-primary-600' : 'text-gray-500' }}">EN</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('locale', 'el') }}" class="{{ app()->getLocale() == 'el' ? 'font-bold text-primary-600' : 'text-gray-500' }}">GR</a>
                    </div>

                    <a href="#cta" class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition">
                        {{ __('nav_get_started') }}
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenu = !mobileMenu" class="text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenu" x-transition class="md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-3">
                <a href="#features" class="block text-gray-600">{{ __('nav_features') }}</a>
                <a href="#how-it-works" class="block text-gray-600">{{ __('nav_how_it_works') }}</a>
                <a href="#pricing" class="block text-gray-600">{{ __('nav_pricing') }}</a>
                <a href="#faq" class="block text-gray-600">{{ __('nav_faq') }}</a>
                <div class="flex items-center space-x-2 text-sm pt-2">
                    <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'font-bold' : '' }}">EN</a>
                    <span>|</span>
                    <a href="{{ route('locale', 'el') }}" class="{{ app()->getLocale() == 'el' ? 'font-bold' : '' }}">GR</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 animate-fade-in-up">
                {{ __('hero_title') }}
            </h1>
            <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
                {{ __('hero_subtitle') }}
            </p>

            <!-- Email Signup Form -->
            <form action="{{ route('subscribe') }}" method="POST" class="max-w-md mx-auto" x-data="{ loading: false }">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="{{ __('hero_placeholder') }}"
                        class="flex-1 px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none"
                    >
                    <button
                        type="submit"
                        class="bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition font-medium"
                        :disabled="loading"
                    >
                        {{ __('hero_cta') }}
                    </button>
                </div>
                @if(session('success'))
                    <p class="mt-3 text-green-600 text-sm">{{ session('success') }}</p>
                @endif
                @if(session('error'))
                    <p class="mt-3 text-red-600 text-sm">{{ session('error') }}</p>
                @endif
                @error('email')
                    <p class="mt-3 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </form>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ __('features_title') }}</h2>
                <p class="text-xl text-gray-600">{{ __('features_subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('feature_1_title') }}</h3>
                    <p class="text-gray-600">{{ __('feature_1_desc') }}</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('feature_2_title') }}</h3>
                    <p class="text-gray-600">{{ __('feature_2_desc') }}</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('feature_3_title') }}</h3>
                    <p class="text-gray-600">{{ __('feature_3_desc') }}</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('feature_4_title') }}</h3>
                    <p class="text-gray-600">{{ __('feature_4_desc') }}</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('feature_5_title') }}</h3>
                    <p class="text-gray-600">{{ __('feature_5_desc') }}</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('feature_6_title') }}</h3>
                    <p class="text-gray-600">{{ __('feature_6_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ __('how_title') }}</h2>
                <p class="text-xl text-gray-600">{{ __('how_subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">1</div>
                    <h3 class="text-xl font-semibold mb-3">{{ __('step_1_title') }}</h3>
                    <p class="text-gray-600">{{ __('step_1_desc') }}</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">2</div>
                    <h3 class="text-xl font-semibold mb-3">{{ __('step_2_title') }}</h3>
                    <p class="text-gray-600">{{ __('step_2_desc') }}</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">3</div>
                    <h3 class="text-xl font-semibold mb-3">{{ __('step_3_title') }}</h3>
                    <p class="text-gray-600">{{ __('step_3_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ __('pricing_title') }}</h2>
                <p class="text-xl text-gray-600">{{ __('pricing_subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Free Plan -->
                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <h3 class="text-xl font-semibold mb-2">{{ __('plan_free') }}</h3>
                    <p class="text-gray-600 mb-4">{{ __('plan_free_desc') }}</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">{{ __('plan_free_price') }}</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_free_f1') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_free_f2') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_free_f3') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_free_f4') }}
                        </li>
                    </ul>
                    <a href="#cta" class="block text-center py-3 border-2 border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition font-medium">
                        {{ __('btn_get_started') }}
                    </a>
                </div>

                <!-- Pro Plan -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border-2 border-primary-600 relative">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-primary-600 text-white px-4 py-1 rounded-full text-sm font-medium">
                        {{ __('most_popular') }}
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('plan_pro') }}</h3>
                    <p class="text-gray-600 mb-4">{{ __('plan_pro_desc') }}</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">€{{ __('plan_pro_price') }}</span>
                        <span class="text-gray-600">{{ __('per_month') }}</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_pro_f1') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_pro_f2') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_pro_f3') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_pro_f4') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_pro_f5') }}
                        </li>
                    </ul>
                    <a href="#cta" class="block text-center py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-medium">
                        {{ __('btn_get_started') }}
                    </a>
                </div>

                <!-- Enterprise Plan -->
                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <h3 class="text-xl font-semibold mb-2">{{ __('plan_enterprise') }}</h3>
                    <p class="text-gray-600 mb-4">{{ __('plan_enterprise_desc') }}</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">{{ __('plan_enterprise_price') }}</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_enterprise_f1') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_enterprise_f2') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_enterprise_f3') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_enterprise_f4') }}
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('plan_enterprise_f5') }}
                        </li>
                    </ul>
                    <a href="#cta" class="block text-center py-3 border-2 border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition font-medium">
                        {{ __('btn_contact_sales') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ __('faq_title') }}</h2>
                <p class="text-xl text-gray-600">{{ __('faq_subtitle') }}</p>
            </div>

            <div class="space-y-4" x-data="{ open: null }">
                <!-- FAQ 1 -->
                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 1 ? null : 1" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-medium">{{ __('faq_1_q') }}</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 1" x-collapse class="px-6 pb-4 text-gray-600">
                        {{ __('faq_1_a') }}
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 2 ? null : 2" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-medium">{{ __('faq_2_q') }}</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 2" x-collapse class="px-6 pb-4 text-gray-600">
                        {{ __('faq_2_a') }}
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 3 ? null : 3" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-medium">{{ __('faq_3_q') }}</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 3" x-collapse class="px-6 pb-4 text-gray-600">
                        {{ __('faq_3_a') }}
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 4 ? null : 4" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-medium">{{ __('faq_4_q') }}</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 4" x-collapse class="px-6 pb-4 text-gray-600">
                        {{ __('faq_4_a') }}
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="border border-gray-200 rounded-lg">
                    <button @click="open = open === 5 ? null : 5" class="w-full px-6 py-4 text-left flex justify-between items-center">
                        <span class="font-medium">{{ __('faq_5_q') }}</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open === 5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 5" x-collapse class="px-6 pb-4 text-gray-600">
                        {{ __('faq_5_a') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="py-20 bg-primary-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">{{ __('cta_title') }}</h2>
            <p class="text-xl text-primary-100 mb-8">{{ __('cta_subtitle') }}</p>

            <form action="{{ route('subscribe') }}" method="POST" class="max-w-md mx-auto">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="{{ __('hero_placeholder') }}"
                        class="flex-1 px-4 py-3 rounded-lg focus:ring-2 focus:ring-white outline-none"
                    >
                    <button
                        type="submit"
                        class="bg-white text-primary-600 px-6 py-3 rounded-lg hover:bg-gray-100 transition font-medium"
                    >
                        {{ __('cta_button') }}
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-2xl font-bold text-white mb-4">🤖 {{ __('site_name') }}</div>
                    <p class="text-sm">{{ __('hero_subtitle') }}</p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('footer_product') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-white transition">{{ __('footer_features') }}</a></li>
                        <li><a href="#pricing" class="hover:text-white transition">{{ __('footer_pricing') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_docs') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('footer_company') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_about') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_blog') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_contact') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('footer_legal') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_privacy') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_terms') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('footer_cookies') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-sm text-center">
                &copy; {{ date('Y') }} {{ __('site_name') }}. {{ __('footer_copyright') }}
            </div>
        </div>
    </footer>
</div>
@endsection
