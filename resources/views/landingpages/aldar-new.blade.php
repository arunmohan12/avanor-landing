@extends('layouts.landing')


{{-- =====================================================
    SEO
===================================================== --}}

@if (!empty($propertyImageUrl))
@section('og_image', $propertyImageUrl)
@endif
@push('favicon')
<link rel="icon" type="image/png"
    href="{{ asset('assets/img/landing/yas-riva/apple-icon.png') }}">
@endpush
@section(
'title',
$property->meta_title ?: $property->title . ' | Avanor Capital'
)

@section(
'meta_description',
$property->meta_description
?: \Illuminate\Support\Str::limit(
strip_tags($property->description ?? ''),
155
)
)

@if (filled($property->meta_keywords))
@section('meta_keywords', $property->meta_keywords)
@endif

@section('canonical', 'https://aldar-dubai.sales-centre.net')


@section('robots', 'index,follow')


{{-- =====================================================
    STRUCTURED DATA
===================================================== --}}

@php
$displayPrice =
$property->price
?: $property->project?->starting_price;

$propertySchema = [
'@context' => 'https://schema.org',
'@type' => 'RealEstateListing',

'name' => $property->title,

'description' =>
$property->meta_description
?: \Illuminate\Support\Str::limit(
strip_tags($property->description ?? ''),
155
),

'url' => 'https://aldar-dubai.sales-centre.net',
];

if (!empty($propertyImageUrl)) {
$propertySchema['image'] = [
$propertyImageUrl
];
}

if ($property->project?->location) {
$propertySchema['address'] = [
'@type' => 'PostalAddress',
'addressLocality' => $property->project->location,
'addressCountry' => 'AE',
];
}

if ($displayPrice) {
$propertySchema['offers'] = [
'@type' => 'Offer',
'priceCurrency' => 'AED',
'price' => $displayPrice,
'url' => 'https://aldar-dubai.sales-centre.net',
];
}
@endphp


@push('structured-data')
<script type="application/ld+json">
    {
        !!json_encode(
            $propertySchema,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        ) !!
    }
</script>
@endpush

@push('styles')
@vite('resources/css/landing/aldar-new.css')
@endpush

@section('content')

<header class="landing-header">
    <div class="landing-header-inner">



        <a href="#home" class="landing-logo">
            <img
                src="{{ asset('assets/img/landing/aldar-new/ALDAR_logo.svg') }}"
                alt="{{ $property->title }}">
        </a>
        <nav class="landing-nav">


            <a href="#register">
                Register
            </a>

            <a href="#overview">
                Overview
            </a>

            <a href="#location">
                Location
            </a>
            <a href="#aldar-dubai">
                About
            </a>
 
            <a href="#" data-lead-popup-open>contact</a>

            <a
                href="#"
                class="landing-header-btn btn-champagne btn-nav" data-lead-popup-open>
                GET EARLY ACCESS
            </a>



        </nav>

        <div class="landing-header-actions">


            <button
                type="button"
                class="landing-menu-toggle"
                id="landingMenuToggle"
                aria-label="Open menu"
                aria-expanded="false">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>

    </div>

    <div
        class="landing-mobile-menu"
        id="landingMobileMenu">

        <nav class="landing-mobile-nav">

                 <a href="#register">
                Register
            </a>

            <a href="#overview">
                Overview
            </a>

            <a href="#location">
                Location
            </a>
            <a href="#aldar-dubai">
                About
            </a>
 
            <a href="#" data-lead-popup-open>contact</a>

            <a
                href="#"
                class="landing-mobile-contact " data-lead-popup-open data-lead-source="get_latest_prices">
                GET EARLY ACCESS


            </a>

        </nav>

    </div>

</header>

<main>

    @if ($coverMedia)

    <section class="avanor-property-hero" id="register">

        <div class="avanor-property-hero-single">

            <img
                src="{{ \App\Support\MediaUrl::fromMedia(
                                            $coverMedia,
                                            'cover_avif'
                                                ) }}"

                srcset="
                                                    {{ \App\Support\MediaUrl::fromMedia($coverMedia, 'cover_mobile_avif') }} 768w,
                                        {{ \App\Support\MediaUrl::fromMedia($coverMedia, 'cover_tablet_avif') }} 1280w,
                                        {{ \App\Support\MediaUrl::fromMedia($coverMedia, 'cover_avif') }} 1920w
                                                     "

                sizes="100vw"

                alt="{{ $property->project?->name ?? $property->title }}"

                class="avanor-property-hero-image"

                fetchpriority="high"
                decoding="async">

            {{-- DARK OVERLAY --}}
            <div class="avanor-property-hero-overlay"></div>


            {{-- HERO CONTENT --}}
            <div class="avanor-property-slide-content-landing">

<span class="avanor-property-slide-eyebrow">
    {{ $heroContent['eyebrow'] }}
</span>

<h1 class="avanor-property-slide-title">
    {{ $heroContent['headline'] }}
</h1>

<p class="avanor-property-slide-description">
    {{ $heroContent['description'] }}
</p>


           



                <fieldset class="ghadeer-parks-highlights">

    <legend class="ghadeer-parks-highlights-heading">
        PRIORITY REGISTRATION
    </legend>

    <div class="ghadeer-parks-highlights-items">
        <ul class="rv-hero__points">
            <li>Price list and floor plans sent to your WhatsApp</li>
            <li>Priority registration before launch day</li>
            <li>No obligation</li>
        </ul>
    </div>

</fieldset>
 <a href="#enquiry" class="landing-property-cta" data-lead-popup-open data-lead-source="get_early_access">
                        GET EARLY ACCESS
                    </a>
          

            </div>

        </div>

    </section>

    @endif


    <div
        class="landing-property-bar"
        id="landingPropertyBar">

        <div class="landing-property-bar-inner">

            <div class="landing-property-info">





            </div>



        </div>

    </div>

    <div class="landing-content-with-form">

        <div class="landing-main-content">
            <section class="landing-mobile-form-section landing-about-v2">

                <div class="landing-gallery-container">

                    <div class="landing-side-form-inner">




                        @include('partials.lead-form-aldar-new', [
                        'formId' => 'landing-about-form',
                        'heading' => 'Get The Grounds price list',
                        'source' => 'mobile_form',
                        'buttonText' => 'Get the Price List',
                        'propertyId' => $property->id,
                        'developerId' => $property->developer_id,
                        ])



                    </div>

                </div>
            </section>






            <section class="landing-about-v2" id="overview">
    <div class="landing-gallery-container">

        <div class="landing-about-v2-content">
            <span class="landing-about-v2-eyebrow">Key Facts</span>

            <h2 class="landing-about-v2-title">
                The Grounds by Aldar – Key Facts
            </h2>
        </div>

        <div class="launch-info-grid">

            <!-- Starting Price -->
            <article class="launch-info-card">
                <div class="launch-info-card-top">
                    <span class="launch-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 13 11 22 2 13l11-11h7v11Z"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linejoin="round"/>
                            <circle cx="16" cy="7" r="1.3"
                                stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                </div>
                <h3>Starting Price</h3>
                <p class="launch-info-value">AED 2.65M</p>
                <p>Explore homes starting from AED 2.65 million.</p>
            </article>

            <!-- Townhouses -->
            <article class="launch-info-card">
                <div class="launch-info-card-top">
                    <span class="launch-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m3 11 9-7 9 7M5 10v10h14V10M9 20v-6h6v6"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
                <h3>Townhouses</h3>
                <p class="launch-info-value">3 &amp; 4 Bedrooms</p>
                <p>Spacious family homes designed for modern living.</p>
            </article>

            <!-- Villas -->
            <article class="launch-info-card">
                <div class="launch-info-card-top">
                    <span class="launch-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m2 11 10-8 10 8M4 10v11h16V10M9 21v-7h6v7"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
                <h3>Villas</h3>
                <p class="launch-info-value">Twin &amp; Standalone</p>
                <p>Choose between twin and standalone villa options.</p>
            </article>

            <!-- Phase 1 -->
            <article class="launch-info-card">
                <div class="launch-info-card-top">
                    <span class="launch-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="3" width="8" height="8" rx="1"
                                stroke="currentColor" stroke-width="1.7"/>
                            <rect x="13" y="3" width="8" height="8" rx="1"
                                stroke="currentColor" stroke-width="1.7"/>
                            <rect x="3" y="13" width="8" height="8" rx="1"
                                stroke="currentColor" stroke-width="1.7"/>
                            <rect x="13" y="13" width="8" height="8" rx="1"
                                stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                </div>
                <h3>Phase 1</h3>
                <p class="launch-info-value">1,081 Homes</p>
                <p>First phase featuring 1,081 residential homes.</p>
            </article>

            <!-- Location -->
            <article class="launch-info-card">
                <div class="launch-info-card-top">
                    <span class="launch-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linejoin="round"/>
                            <circle cx="12" cy="10" r="2.5"
                                stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                </div>
                <h3>Location</h3>
                <p class="launch-info-value">Dubai Silicon Oasis</p>
                <p>Located near one of Dubai's established residential communities.</p>
            </article>

            <!-- Launch -->
            <article class="launch-info-card">
                <div class="launch-info-card-top">
                    <span class="launch-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3.5" y="5.5" width="17" height="15"
                                rx="1.5" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M7.5 3v5M16.5 3v5M4 10h16m-10 5 2 2 4-4"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
                <h3>Launch</h3>
                <p class="launch-info-value">7–8 December</p>
                <p>Phase 1 launch scheduled for 7–8 December 2026.</p>
            </article>

        </div>
    </div>
</section>





<section class="landing-about-v2" id="about">
    <div class="landing-gallery-container">

        <div class="landing-about-v2-content">

            <span class="landing-about-v2-eyebrow">
                ABOUT THE GROUNDS
            </span>

            <h2 class="landing-about-v2-title">
                Aldar's new community near Dubai Silicon Oasis
            </h2>

            <p class="landing-about-v2-description">
                The Grounds is Aldar's newest community in Dubai, developed with
                Dubai Holding near Dubai Silicon Oasis. Aldar calls it a vitality
                community: a wellness-focused master plan for families who want
                space, greenery and a healthier everyday routine.
            </p>

            <p class="landing-about-v2-description">
                Phase 1 brings 1,081 homes, from 3 and 4-bedroom townhouses to
                4-bedroom twin villas and a small collection of standalone villas.
                It is Aldar's fourth community in Dubai, after Haven, Athlon and
                The Wilds.
            </p>

            <p class="landing-about-v2-note">
                Previously reported in the market as Greenwoods.
            </p>

        </div>

    </div>
</section>


<section class="section-villas-showcase landing-about-v2" id="properties">
    <div class="landing-gallery-container">

        {{-- Section Header --}}
        <div class="showcase-header">
            <span class="landing-about-v2-eyebrow">PHASE 1 HOMES</span>

            <h2 class="landing-about-v2-title">
                Five ways to live at The Grounds
            </h2>

            <p class="showcase-description">
                Choose from townhouses and villas. Register to get the floor plan and full
                price list for each home.
            </p>
        </div>

        {{-- Homes Grid --}}
        <div class="villas-grid">

            {{-- 3 Bedroom Townhouse --}}
            <div class="villa-card">
                <div class="villa-image-wrapper">
                    <img src="{{ asset('assets/img/landing/aldar-new/3-bedroom-townhouse.webp') }}"
                        alt="3 Bedroom Townhouse at The Grounds by Aldar"
                        class="villa-image">
                    <span class="villa-tag">634 HOMES</span>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">3-Bedroom Townhouse</h3>

                    <p class="villa-subtext">
                        The most popular home in Phase 1, and the easiest way into The Grounds.
                    </p>

                    <div class="villa-specs-grid">
                        <div class="spec-box">
                            <span class="spec-label">BUILT-UP AREA</span>
                            <span class="spec-value">2,121 SQ FT</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label">PLOT AREA</span>
                            <span class="spec-value">1,615 SQ FT</span>
                        </div>
                    </div>

                    <div class="villa-price">
                        <span class="spec-label">STARTING PRICE</span>
                        <span class="spec-value">AED 2.65M</span>
                    </div>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary" data-lead-popup-open data-lead-source="aldar_3br_townhouse">
                            <span>Get Floor Plan &amp; Price</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4 Bedroom Townhouse --}}
            <div class="villa-card">
                <div class="villa-image-wrapper">
                    <img src="{{ asset('assets/img/landing/aldar-new/4-bedroom-townhouse.jpg') }}"
                        alt="4 Bedroom Townhouse at The Grounds by Aldar"
                        class="villa-image">
                    <span class="villa-tag">312 HOMES</span>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">4-Bedroom Townhouse</h3>

                    <p class="villa-subtext">
                        An extra bedroom and a bigger plot for a growing family.
                    </p>

                    <div class="villa-specs-grid">
                        <div class="spec-box">
                            <span class="spec-label">BUILT-UP AREA</span>
                            <span class="spec-value">2,642 SQ FT</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label">PLOT AREA</span>
                            <span class="spec-value">2,368 SQ FT</span>
                        </div>
                    </div>

                    <div class="villa-price">
                        <span class="spec-label">STARTING PRICE</span>
                        <span class="spec-value">AED 3.40M</span>
                    </div>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary" data-lead-popup-open data-lead-source="aldar_4br_townhouse">
                            <span>Get Floor Plan &amp; Price</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4 Bedroom Twin Villa --}}
            <div class="villa-card">
                <div class="villa-image-wrapper">
                    <img src="{{ asset('assets/img/landing/aldar-new/4-Bedroom-Twin-Villa.jpeg') }}"
                        alt="4 Bedroom Twin Villa at The Grounds by Aldar"
                        class="villa-image">
                    <span class="villa-tag">96 HOMES</span>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">4-Bedroom Twin Villa</h3>

                    <p class="villa-subtext">
                        Villa living with more space inside and out, sharing one wall with a
                        neighbour.
                    </p>

                    <div class="villa-specs-grid">
                        <div class="spec-box">
                            <span class="spec-label">BUILT-UP AREA</span>
                            <span class="spec-value">3,232 SQ FT</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label">PLOT AREA</span>
                            <span class="spec-value">2,971 SQ FT</span>
                        </div>
                    </div>

                    <div class="villa-price">
                        <span class="spec-label">STARTING PRICE</span>
                        <span class="spec-value">AED 4.50M</span>
                    </div>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary" data-lead-popup-open data-lead-source="aldar_4br_twin_villa">
                            <span>Get Floor Plan &amp; Price</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 3 Bedroom Standalone Villa --}}
            <div class="villa-card">
                <div class="villa-image-wrapper">
                    <img src="{{ asset('assets/img/landing/aldar-new/3-Bedroom-Standalone-Villa.avif') }}"
                        alt="3 Bedroom Standalone Villa at The Grounds by Aldar"
                        class="villa-image">
                    <span class="villa-tag">18 HOMES</span>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">3-Bedroom Standalone Villa</h3>

                    <p class="villa-subtext">
                        A fully detached villa on a generous plot. One of only 18 in Phase 1.
                    </p>

                    <div class="villa-specs-grid">
                        <div class="spec-box">
                            <span class="spec-label">BUILT-UP AREA</span>
                            <span class="spec-value">3,039 SQ FT</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label">PLOT AREA</span>
                            <span class="spec-value">3,466 SQ FT</span>
                        </div>
                    </div>

                    <div class="villa-price">
                        <span class="spec-label">STARTING PRICE</span>
                        <span class="spec-value">AED 4.25M</span>
                    </div>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary" data-lead-popup-open data-lead-source="aldar_3br_standalone_villa">
                            <span>Get Floor Plan &amp; Price</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4 Bedroom Standalone Villa --}}
            <div class="villa-card">
                <div class="villa-image-wrapper">
                    <img src="{{ asset('assets/img/landing/aldar-new/4-Bedroom-Standalone-Villa.jpg') }}"
                        alt="4 Bedroom Standalone Villa at The Grounds by Aldar"
                        class="villa-image">
                    <span class="villa-tag">21 HOMES</span>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">4-Bedroom Standalone Villa</h3>

                    <p class="villa-subtext">
                        The largest home in Phase 1, on the biggest plot. One of only 21.
                    </p>

                    <div class="villa-specs-grid">
                        <div class="spec-box">
                            <span class="spec-label">BUILT-UP AREA</span>
                            <span class="spec-value">3,553 SQ FT</span>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label">PLOT AREA</span>
                            <span class="spec-value">3,961 SQ FT</span>
                        </div>
                    </div>

                    <div class="villa-price">
                        <span class="spec-label">STARTING PRICE</span>
                        <span class="spec-value">AED 5.00M</span>
                    </div>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary" data-lead-popup-open data-lead-source="aldar_4br_standalone_villa">
                            <span>Get Floor Plan &amp; Price</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        {{-- Standalone Villa Note --}}
        <p class="showcase-description villas-availability-note">
            There are only 39 standalone villas in Phase 1. Register early to see which plots are still available.
        </p>

    </div>
</section>


<section class="section-villas-showcase landing-about-v2" id="floor-plans">
    <div class="landing-gallery-container">

        {{-- Section Header --}}
        <div class="showcase-header">
            <span class="landing-about-v2-eyebrow">FLOOR PLANS</span>

            <h2 class="landing-about-v2-title">
                See every layout before launch day
            </h2>

            <p class="showcase-description">
                Register to unlock the floor plans for all five home types, with room sizes
                and plot layouts. We'll send them to your WhatsApp.
            </p>
        </div>

        {{-- Locked Floor Plans Grid --}}
        <div class="villas-grid">

            {{-- 3-Bed Townhouse --}}
            <div class="villa-card floor-plan-card">
                <div class="villa-image-wrapper floor-plan-image">
                    <img src="{{ asset('assets/img/landing/br-plans.webp') }}"
                        alt="3 Bedroom Townhouse Floor Plan"
                        class="villa-image floor-plan-blurred">

                    <span class="villa-tag">3-BED TOWNHOUSE</span>

                    <div class="floor-plan-lock">
                        <x-landing-icon name="lock" />
                        <span>Locked</span>
                    </div>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">3-Bed Townhouse</h3>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary"
                            data-lead-popup-open data-lead-source="aldar_floorplan_3br_townhouse">
                            <x-landing-icon name="lock" />
                            <span>Unlock Floor Plan</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4-Bed Townhouse --}}
            <div class="villa-card floor-plan-card">
                <div class="villa-image-wrapper floor-plan-image">
                    <img src="{{ asset('assets/img/landing/br-plans.webp') }}"
                        alt="4 Bedroom Townhouse Floor Plan"
                        class="villa-image floor-plan-blurred">

                    <span class="villa-tag">4-BED TOWNHOUSE</span>

                    <div class="floor-plan-lock">
                        <x-landing-icon name="lock" />
                        <span>Locked</span>
                    </div>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">4-Bed Townhouse</h3>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary"
                            data-lead-popup-open data-lead-source="aldar_floorplan_4br_townhouse">
                            <x-landing-icon name="lock" />
                            <span>Unlock Floor Plan</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4-Bed Twin Villa --}}
            <div class="villa-card floor-plan-card">
                <div class="villa-image-wrapper floor-plan-image">
                    <img src="{{ asset('assets/img/landing/br-plans.webp') }}"
                        alt="4 Bedroom Twin Villa Floor Plan"
                        class="villa-image floor-plan-blurred">

                    <span class="villa-tag">4-BED TWIN VILLA</span>

                    <div class="floor-plan-lock">
                        <x-landing-icon name="lock" />
                        <span>Locked</span>
                    </div>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">4-Bed Twin Villa</h3>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary"
                            data-lead-popup-open data-lead-source="aldar_floorplan_4br_twin_villa">
                            <x-landing-icon name="lock" />
                            <span>Unlock Floor Plan</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 3-Bed Standalone Villa --}}
            <div class="villa-card floor-plan-card">
                <div class="villa-image-wrapper floor-plan-image">
                    <img src="{{ asset('assets/img/landing/br-plans.webp') }}"
                        alt="3 Bedroom Standalone Villa Floor Plan"
                        class="villa-image floor-plan-blurred">

                    <span class="villa-tag">3-BED STANDALONE VILLA</span>

                    <div class="floor-plan-lock">
                        <x-landing-icon name="lock" />
                        <span>Locked</span>
                    </div>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">3-Bed Standalone Villa</h3>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary"
                            data-lead-popup-open data-lead-source="aldar_floorplan_3br_standalone_villa">
                            <x-landing-icon name="lock" />
                            <span>Unlock Floor Plan</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4-Bed Standalone Villa --}}
            <div class="villa-card floor-plan-card">
                <div class="villa-image-wrapper floor-plan-image">
                    <img src="{{ asset('assets/img/landing/br-plans.webp') }}"
                        alt="4 Bedroom Standalone Villa Floor Plan"
                        class="villa-image floor-plan-blurred">

                    <span class="villa-tag">4-BED STANDALONE VILLA</span>

                    <div class="floor-plan-lock">
                        <x-landing-icon name="lock" />
                        <span>Locked</span>
                    </div>
                </div>

                <div class="villa-content">
                    <h3 class="villa-name">4-Bed Standalone Villa</h3>

                    <div class="villa-actions">
                        <button type="button" class="btn-villa-primary"
                            data-lead-popup-open data-lead-source="aldar_floorplan_4br_standalone_villa">
                            <x-landing-icon name="lock" />
                            <span>Unlock Floor Plan</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="landing-payment-plan landing-about-v2" id="payment-plan">

    <div class="landing-gallery-container">

        <div class="landing-payment-heading">

            <span class="landing-dark-eyebrow">
                PAYMENT PLAN
            </span>

            <h2 class="landing-about-v2-title text-white">
                Payment plan released at launch
            </h2>

            <p class="landing-about-v2-description mb-lg text-white">
                Aldar will confirm the payment plan at launch. Registered clients receive it
                first, together with the full price list.
            </p>

        </div>

        <div class="bg-white payment-plan-padding">

            <div class="strip-metrics">
                <div class="strip-col">
                    <div class="strip-number">
                        7–8
                    </div>
                    <div class="strip-label">
                        December Launch
                    </div>
                </div>

                <div class="strip-col">
                    <div class="strip-number">
                        5
                    </div>
                    <div class="strip-label">
                        Home Types
                    </div>
                </div>

                <div class="strip-col">
                    <div class="strip-number">
                        AED 2.65M
                    </div>
                    <div class="strip-label">
                        Starting Price
                    </div>
                </div>
            </div>

            {{-- Divider Line --}}
            <div class="strip-divider">
                <span></span>
                <span></span>
            </div>

            <p class="landing-about-v2-description mb-lg">
                Register to receive the latest
                <strong>payment plan, launch prices and full property details</strong>
                as soon as they are released by Aldar.
            </p>

            {{-- CTA Content --}}
            <div class="landing-payment-actions">

                <button
                    type="button"
                    class="landing-payment-btn landing-payment-btn-outline"
                    data-lead-popup-open
                    data-request-type="payment-plan"
                    data-lead-source="aldar_payment_plan">

                    GET THE PAYMENT PLAN FIRST

                </button>

            </div>

        </div>

    </div>

</section>

<section class="landing-about-v2 landing-how-it-works" id="how-it-works">
    <div class="landing-gallery-container">

        {{-- Section Header --}}
        <div class="showcase-header">
            <span class="landing-about-v2-eyebrow">
                HOW IT WORKS
            </span>

            <h2 class="landing-about-v2-title">
                How to secure your home at launch
            </h2>
        </div>

        {{-- Steps --}}
        <div class="how-it-works-grid">

            {{-- Step 1 --}}
            <article class="how-step-card">
                <div class="how-step-number">01</div>

                <div class="how-step-icon">
                    <x-landing-icon name="users" />
                </div>

                <h3>Register</h3>

                <p>
                    Fill in the form or message us on WhatsApp.
                </p>
            </article>

            {{-- Step 2 --}}
            <article class="how-step-card">
                <div class="how-step-number">02</div>

                <div class="how-step-icon">
                    <x-landing-icon name="file-text" />
                </div>

                <h3>Get the Details</h3>

                <p>
                    We send you the price list, floor plans and payment plan as
                    soon as they're released.
                </p>
            </article>

            {{-- Step 3 --}}
            <article class="how-step-card">
                <div class="how-step-number">03</div>

                <div class="how-step-icon">
                    <x-landing-icon name="construction" />
                </div>

                <h3>Choose Your Home</h3>

                <p>
                    Your advisor helps you pick the home type and plot
                    that fit your budget.
                </p>
            </article>

            {{-- Step 4 --}}
            <article class="how-step-card">
                <div class="how-step-number">04</div>

                <div class="how-step-icon">
                    <x-landing-icon name="calendar" />
                </div>

                <h3>Launch Day, 7–8 December</h3>

                <p>
                    Submit your EOI and secure your home at launch.
                </p>
            </article>

        </div>

    </div>
</section>

            <section class="section-location landing-about-v2" id="location">

    <div class="landing-gallery-container">

        <div class="location-header">

            <span class="landing-about-v2-eyebrow">
                LOCATION
            </span>

            <h2 class="landing-about-v2-title">
                Near Dubai Silicon Oasis
            </h2>

            <p class="location-description">
                The Grounds sits near Dubai Silicon Oasis in east Dubai.
                Aldar will confirm the exact site plan at launch, and
                registered clients receive the location map first.
            </p>

        </div>

        <div class="location-grid">

            <div class="map-wrapper">

                <iframe
                    class="map-iframe"
                    src="https://www.google.com/maps?q=Dubai+Silicon+Oasis,+Dubai,+UAE&output=embed"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="General area near Dubai Silicon Oasis">
                </iframe>

                <div class="map-overlay-badge">
                    <span class="badge-dot"></span>
                    <span>Near Dubai Silicon Oasis, Dubai</span>
                </div>

            </div>

            <div class="location-highlights">

                <h3 class="highlights-title">
                    Location Overview
                </h3>

                <p class="highlight-info">
                    The Grounds is located near Dubai Silicon Oasis in
                    east Dubai. The exact community location and site
                    plan will be confirmed by Aldar at launch.
                </p>

                <div class="location-action">

                    <button
                        type="button"
                        class="btn-get-directions"
                        onclick="window.open('https://www.google.com/maps/search/?api=1&query=Dubai+Silicon+Oasis%2C+Dubai%2C+UAE', '_blank', 'noopener,noreferrer')">

                        <x-landing-icon name="location" />

                        <span>Explore Dubai Silicon Oasis</span>

                    </button>

                </div>

                <p class="location-disclaimer">
                    General area shown. Exact site plan released at launch.
                </p>

            </div>

        </div>

    </div>

</section>





 
<section
    class="aldar-dubai-hero"
    id="aldar-dubai"
    style="--aldar-hero-bg: url('{{ asset('assets/img/landing/aldar-new/section-img.webp') }}');"
>
    <div class="aldar-dubai-hero__overlay"></div>

    <div class="aldar-dubai-hero__container">
        <div class="aldar-dubai-hero__content">

            <span class="aldar-dubai-hero__eyebrow">
     
                ALDAR IN DUBAI
            </span>

            <h2 class="aldar-dubai-hero__title">
                Aldar’s fourth<br>
                Dubai community
            </h2>

            <p class="aldar-dubai-hero__description">
                Aldar, the developer behind many of Abu Dhabi’s best-known
                communities, has already launched three Dubai projects:
                Haven, Athlon and The Wilds. This new community near Dubai
                Silicon Oasis will be its fourth.
            </p>


            <a href="#enquiry" class="landing-property-cta" data-lead-popup-open="" data-lead-source="join_the_priority_list">
                        Join the Priority List
                          <x-landing-icon name="arrow-right" />
                    </a>

        </div>
    </div>
</section>



            <section class="section-why-yas-riva landing-about-v2" id="why-register">

                <div class="landing-gallery-container">

                    <div class="why-header">
                        <span class="landing-about-v2-eyebrow">
                            WHY REGISTER NOW
                        </span>

                        <h2 class="landing-about-v2-title">
                            Why Register Now
                        </h2>

                        <p class="why-description">
                            Register your interest in Aldar’s upcoming Dubai community
                            near Dubai Silicon Oasis and be among the first to receive
                            launch details when they are announced.
                        </p>
                    </div>

                    <div class="why-attractions-box">

                        <div class="attractions-heading">
                            <span class="attractions-label">
                                YOUR REGISTRATION BENEFITS
                            </span>

                            <p>
                                Three reasons to join the priority list before launch
                            </p>
                        </div>

                        <div class="attractions-grid">

                            <div class="attraction-pill">
                                <x-landing-icon name="developer" />

                                <span>
                                    <strong>Launch-day access</strong>
                                    <small>
                                        New launches can move quickly. Registered buyers
                                        receive launch information first.
                                    </small>
                                </span>
                            </div>

                            <div class="attraction-pill">
                                <x-landing-icon name="coins" />

                                <span>
                                    <strong>Prices first</strong>
                                    <small>
                                        Receive the price list, floor plans and payment
                                        plan as soon as they are released.
                                    </small>
                                </span>
                            </div>

                            <div class="attraction-pill">
                                <x-landing-icon name="location" />

                                <span>
                                    <strong>Expert guidance</strong>
                                    <small>
                                        A licensed Avanor Capital advisor can help you
                                        compare unit types and make an informed decision
                                        when availability is announced.
                                    </small>
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </section>





            <section class="section-faq landing-about-v2" id="faq">

    <div class="landing-gallery-container">

        <div class="faq-header">
            <span class="landing-about-v2-eyebrow">
                FREQUENTLY ASKED QUESTIONS
            </span>

            <h2 class="landing-about-v2-title">
                The Grounds by Aldar: your questions answered
            </h2>
        </div>

        <div class="faq-list">

            <details class="faq-item" open>
                <summary class="faq-question">
                    <span>What is The Grounds?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        The Grounds is Aldar's new townhouse and villa community
                        near Dubai Silicon Oasis, developed with Dubai Holding.
                        Phase 1 has 1,081 homes.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>Is it the same project as Greenwoods?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        Yes. Market reports called it Greenwoods before Aldar
                        confirmed the official name, The Grounds.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>When is the launch?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        Phase 1 launches on 7–8 December 2026.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>What are the prices?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        3-bed townhouses start from AED 2.65M, 4-bed townhouses
                        from AED 3.40M, 3-bed standalone villas from AED 4.25M,
                        4-bed twin villas from AED 4.50M and 4-bed standalone
                        villas from AED 5.00M.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>How big are the homes?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        From 2,121 sq ft for a 3-bed townhouse to 3,553 sq ft
                        for a 4-bed standalone villa, on plots from 1,615 to
                        3,961 sq ft.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>How many homes are in Phase 1?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        1,081 homes: 634 3-bed townhouses, 312 4-bed townhouses,
                        96 4-bed twin villas and 39 standalone villas.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>What is the payment plan?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        Aldar will confirm the payment plan at launch.
                        Register and we'll send it to you as soon as it's released.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>How do I reserve a home?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        Register with us and your advisor will send you the EOI
                        amount and steps as soon as Aldar confirms them, ahead
                        of the 7–8 December launch.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>When is handover?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        Aldar will confirm the handover date at launch.
                        We'll include it with the price list we send you.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>Who is the developer?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        Aldar Properties, together with Dubai Holding.
                        The Grounds is Aldar's fourth community in Dubai.
                    </p>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>Is registering a commitment?</span>
                    <span class="faq-icon"></span>
                </summary>

                <div class="faq-answer">
                    <p>
                        No. Registering simply gets you the price list,
                        floor plans and payment plan first. There's no
                        obligation to buy.
                    </p>
                </div>
            </details>

        </div>

    </div>

</section>
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "What is The Grounds?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "The Grounds is Aldar's new townhouse and villa community near Dubai Silicon Oasis, developed with Dubai Holding. Phase 1 has 1,081 homes."
            }
        },
        {
            "@type": "Question",
            "name": "Is it the same project as Greenwoods?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Market reports called it Greenwoods before Aldar confirmed the official name, The Grounds."
            }
        },
        {
            "@type": "Question",
            "name": "When is the launch?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Phase 1 launches on 7–8 December 2026."
            }
        },
        {
            "@type": "Question",
            "name": "What are the prices?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "3-bed townhouses start from AED 2.65M, 4-bed townhouses from AED 3.40M, 3-bed standalone villas from AED 4.25M, 4-bed twin villas from AED 4.50M and 4-bed standalone villas from AED 5.00M."
            }
        },
        {
            "@type": "Question",
            "name": "How big are the homes?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "From 2,121 sq ft for a 3-bed townhouse to 3,553 sq ft for a 4-bed standalone villa, on plots from 1,615 to 3,961 sq ft."
            }
        },
        {
            "@type": "Question",
            "name": "How many homes are in Phase 1?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "1,081 homes: 634 3-bed townhouses, 312 4-bed townhouses, 96 4-bed twin villas and 39 standalone villas."
            }
        },
        {
            "@type": "Question",
            "name": "What is the payment plan?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Aldar will confirm the payment plan at launch. Register and we'll send it to you as soon as it's released."
            }
        },
        {
            "@type": "Question",
            "name": "How do I reserve a home?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Register with us and your advisor will send you the EOI amount and steps as soon as Aldar confirms them, ahead of the 7–8 December launch."
            }
        },
        {
            "@type": "Question",
            "name": "When is handover?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Aldar will confirm the handover date at launch. We'll include it with the price list we send you."
            }
        },
        {
            "@type": "Question",
            "name": "Who is the developer?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Aldar Properties, together with Dubai Holding. The Grounds is Aldar's fourth community in Dubai."
            }
        },
        {
            "@type": "Question",
            "name": "Is registering a commitment?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Registering simply gets you the price list, floor plans and payment plan first. There's no obligation to buy."
            }
        }
    ]
}
</script>
@endverbatim

<section class="landing-final-cta landing-about-v2" id="register">

    <div class="landing-gallery-container">

        <div class="final-cta-content">

            <span class="landing-about-v2-eyebrow">
                REGISTER YOUR INTEREST
            </span>

            <h2 class="landing-about-v2-title">
                Get The Grounds price list before launch
            </h2>

            <p class="landing-about-v2-description">
                Prices, floor plans and the payment plan for all five
                home types, sent to your WhatsApp.
            </p>

            <div class="final-cta-actions">

                <button
                    type="button"
                    class="btn-villa-primary"
                    data-lead-popup-open
                    data-request-type="price-list"
                    data-lead-source="aldar_final_cta">

                    <span>Send Me the Price List</span>

                    <x-landing-icon name="arrow-right" />

                </button>

            </div>

        </div>

    </div>

</section>

            <section class="section-developer landing-about-v2" id="developer">
                <div class="landing-gallery-container">

                    <div class="developer-header">
                        <span class="landing-about-v2-eyebrow">
                            THE DEVELOPER
                        </span>

                        <h2 class="landing-about-v2-title">
                            About Aldar Properties
                        </h2>

                        <p class="developer-lead">
                            <strong>Aldar Properties</strong> is one of the UAE’s
                            leading real estate developers, known for creating
                            residential communities and destinations across Abu Dhabi.
                            With existing projects in Dubai, Aldar is expanding its
                            presence with a fourth community near Dubai Silicon Oasis.
                        </p>
                    </div>

                    <div class="developer-stats-grid">

                        <div class="stat-box">
                            <span class="stat-value">ABU DHABI</span>
                            <span class="stat-label">
                                HOME TO ALDAR’S FLAGSHIP COMMUNITIES
                            </span>
                        </div>

                        <div class="stat-box">
                            <span class="stat-value">3 PROJECTS</span>
                            <span class="stat-label">
                                EXISTING DUBAI DEVELOPMENTS
                            </span>
                        </div>

                        <div class="stat-box">
                            <span class="stat-value">4TH COMMUNITY</span>
                            <span class="stat-label">
                                UPCOMING DUBAI DEVELOPMENT
                            </span>
                        </div>

                    </div>

                    <div class="developer-body">
                        <p>
                            Aldar has developed some of Abu Dhabi’s best-known
                            residential communities and destinations, including
                            Yas Island, Saadiyat Island and Al Reem Island.
                        </p>

                        <p>
                            In Dubai, its projects include <strong>Haven, Athlon
                                and The Wilds</strong>. The upcoming community near
                            Dubai Silicon Oasis is expected to be Aldar’s fourth
                            Dubai project, offering villas and townhouses.
                            The official project name, property details, prices
                            and payment plan are yet to be announced.
                        </p>
                    </div>

                    <div class="developer-pillars">

                        <div class="pillar-item">
                            <div class="pillar-icon">
                                <x-landing-icon name="world-class" />
                            </div>

                            <div>
                                <strong>Established Developer</strong>
                                <span>
                                    Aldar has built a portfolio of residential
                                    communities and major destinations across
                                    the UAE.
                                </span>
                            </div>
                        </div>

                        <div class="pillar-item">
                            <div class="pillar-icon">
                                <x-landing-icon name="investment" />
                            </div>

                            <div>
                                <strong>Expanding in Dubai</strong>
                                <span>
                                    Following Haven, Athlon and The Wilds,
                                    Aldar’s upcoming community near Dubai Silicon
                                    Oasis marks its next planned Dubai development.
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </section>



        </div>





        <aside class="landing-side-form" id="landingSideForm">

            <div class="landing-side-form-inner">

                @include('partials.lead-form-aldar-new', [
                'formId' => 'landing-about-form',
                'heading' => 'Get The Grounds price list',
                'source' => 'aldar_dubai_floating_side_form',
                'buttonText' => 'Get the Price List',
                'propertyId' => $property->id,
                'developerId' => $property->developer_id,
                ])

            </div>

        </aside>


    </div>

    <div
        class="landing-lead-popup"
        id="landingLeadPopup"
        aria-hidden="true">

        <div
            class="landing-lead-popup-backdrop"
            data-lead-popup-close>
        </div>

        <div
            class="landing-lead-popup-dialog"
            role="dialog"
            aria-modal="true"
            aria-label="Register Your Interest">

            <button
                type="button"
                class="landing-lead-popup-close"
                data-lead-popup-close
                aria-label="Close">
                ×
            </button>

            @include('partials.lead-form-aldar-new', [
            'formId' => 'landing-popup-form',
            'heading' => 'Get The Grounds price list',

            'buttonText' => 'Send Me the Price List',

            'propertyId' => $property->id,
            'developerId' => $property->developer_id,
            'action' => route('landing.leads.store'),
            ])

        </div>

    </div>


    {{-- =====================================================
    DEVELOPER + COMMUNITY
===================================================== --}}

    <section>
        <div class="landing-gallery-container ghadeer-enquiry-section">

            <div class="ghadeer-enquiry-left"        style="--aldar-bg-image: url('{{ asset('assets/img/landing/aldar-new/aldar-new-footer-img.webp') }}');">
                <span class="footer-eyebrow">ALDAR’S NEW DUBAI COMMUNITY</span>

                <h2 class="footer-heading">Be First in Line for Aldar’s New Dubai Community</h2>

                <p class="footer-description">
                    Join the priority list to receive launch prices, floor plans,
                    the payment plan and location details on WhatsApp as soon as
                    they are announced.
                </p>

                <button
                    type="button"
                    data-lead-popup-open
                    data-lead-source="aldar_dubai_footer_priority_list">
                    Join the Priority List
                </button>
            </div>


            <div class="ghadeer-enquiry-right">
                <div class="landing-side-form-inner form-width-80">
                    @include('partials.lead-form-aldar-new', [
                    'formId' => 'landing-image-form',
                    'heading' => 'Get The Grounds price list',
                    'source' => 'footer_form',

                    'propertyId' => $property->id,
                    'developerId' => $property->developer_id,
                    ])
                </div>
            </div>
        </div>
    </section>




    <section class="landing-developer-community landing-about-v2 footer-section" id="about-dev">

        <div class="landing-gallery-container">


            <div class="landing-footer-disclaimer">

                <strong>
                    DISCLAIMER
                </strong>

                <p>
                    This page is operated by Avanor Capital L.L.C, a licensed Dubai real estate brokerage (RERA : 63012
                    ORN: 63296 ), and is not the official website of Aldar Properties or Dubai Holding.
                    Information is based on public reports and may change. The project name, prices, payment

                    plans and availability have not yet been announced and are subject to the developer’s terms.
                    Project names and trademarks belong to their respective owners.
                </p>

            </div>

            <div class="landing-footer-bottom">

                <span>
                    © {{ date('Y') }} Avanor Capital. All Rights Reserved.
                </span>

                <div>
                    <a href="{{ route('landing.privacy-policy') }}">
                        Privacy Policy
                    </a>

                    <a href="{{ route('landing.terms-and-conditions') }}">
                        Terms &amp; Conditions
                    </a>
                </div>

            </div>
        </div>

    </section>
    {{-- =====================================================
            MAIN FOOTER
        ===================================================== --}}



    <a
        href="https://wa.me/971555342535?text=Hi%2C%20I%27d%20like%20The%20Grounds%20by%20Aldar%20price%20list%20and%20floor%20plans."
        class="landing-whatsapp-float whatsapp-track"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp">
        <svg width="44px" height="44px" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M16 31C23.732 31 30 24.732 30 17C30 9.26801 23.732 3 16 3C8.26801 3 2 9.26801 2 17C2 19.5109 2.661 21.8674 3.81847 23.905L2 31L9.31486 29.3038C11.3014 30.3854 13.5789 31 16 31ZM16 28.8462C22.5425 28.8462 27.8462 23.5425 27.8462 17C27.8462 10.4576 22.5425 5.15385 16 5.15385C9.45755 5.15385 4.15385 10.4576 4.15385 17C4.15385 19.5261 4.9445 21.8675 6.29184 23.7902L5.23077 27.7692L9.27993 26.7569C11.1894 28.0746 13.5046 28.8462 16 28.8462Z" fill="#BFC8D0"></path>
                <path d="M28 16C28 22.6274 22.6274 28 16 28C13.4722 28 11.1269 27.2184 9.19266 25.8837L5.09091 26.9091L6.16576 22.8784C4.80092 20.9307 4 18.5589 4 16C4 9.37258 9.37258 4 16 4C22.6274 4 28 9.37258 28 16Z" fill="url(#paint0_linear_87_7264)"></path>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M16 30C23.732 30 30 23.732 30 16C30 8.26801 23.732 2 16 2C8.26801 2 2 8.26801 2 16C2 18.5109 2.661 20.8674 3.81847 22.905L2 30L9.31486 28.3038C11.3014 29.3854 13.5789 30 16 30ZM16 27.8462C22.5425 27.8462 27.8462 22.5425 27.8462 16C27.8462 9.45755 22.5425 4.15385 16 4.15385C9.45755 4.15385 4.15385 9.45755 4.15385 16C4.15385 18.5261 4.9445 20.8675 6.29184 22.7902L5.23077 26.7692L9.27993 25.7569C11.1894 27.0746 13.5046 27.8462 16 27.8462Z" fill="white"></path>
                <path d="M12.5 9.49989C12.1672 8.83131 11.6565 8.8905 11.1407 8.8905C10.2188 8.8905 8.78125 9.99478 8.78125 12.05C8.78125 13.7343 9.52345 15.578 12.0244 18.3361C14.438 20.9979 17.6094 22.3748 20.2422 22.3279C22.875 22.2811 23.4167 20.0154 23.4167 19.2503C23.4167 18.9112 23.2062 18.742 23.0613 18.696C22.1641 18.2654 20.5093 17.4631 20.1328 17.3124C19.7563 17.1617 19.5597 17.3656 19.4375 17.4765C19.0961 17.8018 18.4193 18.7608 18.1875 18.9765C17.9558 19.1922 17.6103 19.083 17.4665 19.0015C16.9374 18.7892 15.5029 18.1511 14.3595 17.0426C12.9453 15.6718 12.8623 15.2001 12.5959 14.7803C12.3828 14.4444 12.5392 14.2384 12.6172 14.1483C12.9219 13.7968 13.3426 13.254 13.5313 12.9843C13.7199 12.7145 13.5702 12.305 13.4803 12.05C13.0938 10.953 12.7663 10.0347 12.5 9.49989Z" fill="white"></path>
                <defs>
                    <linearGradient id="paint0_linear_87_7264" x1="26.5" y1="7" x2="4" y2="28" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#5BD066"></stop>
                        <stop offset="1" stop-color="#27B43E"></stop>
                    </linearGradient>
                </defs>
            </g>
        </svg>
    </a>

</main>

@endsection
@push('scripts')
@vite('resources/js/landing/aldar-new.js')

@endpush