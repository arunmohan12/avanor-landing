@php
    $formId = $formId ?? 'lead-form-' . uniqid();

    $propertyId = $propertyId ?? null;
    $developerId = $developerId ?? null;

    $heading = $heading ?? 'Get The Grounds price list';
    $description = $description ?? '';

    $buttonText = $buttonText ?? 'Get the Price List';

    $source = $source ?? 'auto_popup';
@endphp

<div class="avanor-lead-form">

    <div class="avanor-lead-form-header">

        <div class="landing-about-v2-eyebrow">
            ENQUIRY
        </div>

        <h3 class="title">
            {{ $heading }}
        </h3>

        <p>{{ $description }}</p>

    </div>

    @if (session('lead_success'))
        <div class="avanor-lead-success">
            {{ session('lead_success') }}
        </div>
    @endif

    @error('form')
        <div class="avanor-lead-error">
            {{ $message }}
        </div>
    @enderror

    <form
        id="{{ $formId }}"
        method="POST"
        action="{{ route('landing.aldar-enquiry.store') }}"
        class="avanor-lead-form-element"
    >

        @csrf

        {{-- Context --}}

        @if ($propertyId)
            <input type="hidden" name="property_id" value="{{ $propertyId }}">
        @endif

        @if ($developerId)
            <input type="hidden" name="developer_id" value="{{ $developerId }}">
        @endif

        <input type="hidden" name="source" value="{{ $source }}">
        <input type="hidden" name="page_url" value="{{ url()->full() }}">

        {{-- Campaign Tracking --}}

        @foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid'] as $parameter)
            <input
                type="hidden"
                name="{{ $parameter }}"
                value="{{ request($parameter) }}"
            >
        @endforeach

        {{-- Full Name --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-name">Full Name</label>

            <input
                type="text"
                id="{{ $formId }}-name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                autocomplete="name"
                required
            >

            @error('name')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- Phone --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-phone">Phone</label>

            <input
                type="tel"
                id="{{ $formId }}-phone"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Phone number"
                autocomplete="tel"
                required
            >

            @error('phone')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- Email --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-email">Email</label>

            <input
                type="email"
                id="{{ $formId }}-email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                autocomplete="email"
                required
            >

            @error('email')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- I am a --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-interested-in">
                I am a
            </label>

            <select
                id="{{ $formId }}-interested-in"
                name="interested_in"
                required
            >
                <option value="" disabled {{ old('interested_in') ? '' : 'selected' }}>
                    Select an option
                </option>

                @foreach ([
                    'Home buyer',
                    'Investor',
                    'Real estate agent',
                ] as $option)
                    <option
                        value="{{ $option }}"
                        {{ old('interested_in') === $option ? 'selected' : '' }}
                    >
                        {{ $option }}
                    </option>
                @endforeach
            </select>

            @error('interested_in')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- Home Type --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-bedroom-type">
                Home Type
            </label>

            <select
                id="{{ $formId }}-bedroom-type"
                name="bedroom_type"
                required
            >
                <option value="" disabled {{ old('bedroom_type') ? '' : 'selected' }}>
                    Select home type
                </option>

                @foreach ([
                    '3-bed townhouse',
                    '4-bed townhouse',
                    '4-bed twin villa',
                    '3-bed standalone villa',
                    '4-bed standalone villa',
                    'Not sure yet',
                ] as $option)
                    <option
                        value="{{ $option }}"
                        {{ old('bedroom_type') === $option ? 'selected' : '' }}
                    >
                        {{ $option }}
                    </option>
                @endforeach
            </select>

            @error('bedroom_type')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- Budget --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-budget">
                Budget
            </label>

            <select
                id="{{ $formId }}-budget"
                name="budget"
                required
            >
                <option value="" disabled {{ old('budget') ? '' : 'selected' }}>
                    Select your budget
                </option>

                @foreach ([
                    'Under AED 3M',
                    'AED 3–4M',
                    'AED 4–5M',
                    'AED 5M+',
                ] as $option)
                    <option
                        value="{{ $option }}"
                        {{ old('budget') === $option ? 'selected' : '' }}
                    >
                        {{ $option }}
                    </option>
                @endforeach
            </select>

            @error('budget')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- Purchase Timeline --}}

        <div class="avanor-lead-field">

            <label for="{{ $formId }}-purchase-timeline">
                When are you planning to buy?
            </label>

            <select
                id="{{ $formId }}-purchase-timeline"
                name="purchase_timeline"
                required
            >
                <option value="" disabled {{ old('purchase_timeline') ? '' : 'selected' }}>
                    Select your purchase timeline
                </option>

                @foreach ([
                    'Ready to book at launch',
                    'Within 3 months',
                    'Just exploring',
                ] as $option)
                    <option
                        value="{{ $option }}"
                        {{ old('purchase_timeline') === $option ? 'selected' : '' }}
                    >
                        {{ $option }}
                    </option>
                @endforeach
            </select>

            @error('purchase_timeline')
                <span class="avanor-lead-error">{{ $message }}</span>
            @enderror

        </div>

        {{-- Submit --}}

        <button
            type="submit"
            id="{{ $formId }}-submit"
            data-lead-popup-submit
            class="avanor-lead-submit"
        >
            {{ strtoupper($buttonText) }}

            <x-landing-icon name="arrow-right" />
        </button>

        <p class="avanor-lead-consent">
            We'll only contact you about The Grounds. Your details are never shared.
        </p>

    </form>

</div>