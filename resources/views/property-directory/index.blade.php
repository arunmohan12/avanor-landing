
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Explore Properties | Avanor</title>

    <meta name="description"
          content="Explore residential developments and property opportunities across the UAE with Avanor.">

    @vite([
        'resources/css/property-directory.css',
        'resources/js/property-directory.js'
    ])
</head>

<body>

<div class="directory-page">

    <!-- HEADER -->
    <header class="directory-header">
        <a href="/" class="directory-logo">SALES CENTER<span>.</span></a>

        <nav class="directory-nav">
            <span class="directory-nav-label">PROPERTY COLLECTION</span>
            <a href="mailto:info@avanor.com" class="header-contact">
                Contact Us <span>↗</span>
            </a>
        </nav>
    </header>

    <!-- INTRO -->
    <section class="directory-intro">
        <div class="intro-content">
            <span class="intro-label">DISCOVER YOUR NEXT ADDRESS</span>

            <h1>Find a place<br>to <em>belong.</em></h1>

            <p>
                Explore handpicked residential developments across
                the UAE, brought together in one place.
            </p>
        </div>

        <div class="intro-meta">
            <span class="intro-meta-number">
                {{ str_pad(count($properties), 2, '0', STR_PAD_LEFT) }}
            </span>
            <span class="intro-meta-label">SELECTED DEVELOPMENTS</span>
        </div>
    </section>

    <!-- SEARCH AND FILTERS -->
    <section class="directory-controls">

        <div class="controls-top">
            <div class="search-box">
                <span class="search-icon">⌕</span>

                <input
                    type="search"
                    id="property-search"
                    placeholder="Search by property, developer or location"
                    autocomplete="off"
                >

                <span class="search-shortcut">SEARCH</span>
            </div>
        </div>

        <div class="filter-row">

            <select id="developer-filter">
                <option value="">All Developers</option>
            </select>

            <select id="location-filter">
                <option value="">All Locations</option>
            </select>

            <select id="type-filter">
                <option value="">All Property Types</option>
            </select>

            <div class="sort-control">
                <span>Sort by</span>
                <select id="sort-filter">
                    <option value="default">Featured</option>
                    <option value="az">Name: A–Z</option>
                    <option value="za">Name: Z–A</option>
                </select>
            </div>

            <button type="button" id="reset-filters">
                Clear filters <span>×</span>
            </button>

        </div>

    </section>

    <!-- LISTING -->
    <section class="directory-listing">

        <div class="listing-heading">
            <div>
                <span class="section-kicker">THE COLLECTIONS</span>
                <h2>Explore developments</h2>
            </div>

            <span class="results-count" id="results-count">
                {{ count($properties) }} properties
            </span>
        </div>

        <div class="property-grid" id="property-grid">

            @foreach($properties as $property)

                <article
                    class="property-card"
                    data-name="{{ $property['name'] }}"
                    data-developer="{{ $property['developer'] }}"
                    data-location="{{ $property['location'] }}"
                    data-type="{{ $property['type'] }}"
                    data-url="{{ $property['url'] }}"
                >

                    <a
                        href="{{ $property['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="property-card-image"
                        aria-label="Explore {{ $property['name'] }}"
                    >

                        @if(!empty($property['image']))
                            <img
                                src="{{ $property['image'] }}"
                                alt="{{ $property['name'] }}"
                                loading="lazy"
                            >
                        @else
                            <div class="property-image-placeholder">
                                <span>AVANOR</span>
                            </div>
                        @endif

                        <span class="image-overlay"></span>

                        <span class="property-tag">DEVELOPMENT</span>

                        <span class="image-arrow">↗</span>

                    </a>

                    <div class="property-card-content">

                        <div class="property-card-heading">
                            <div>
                                @if($property['location'])
                                    <span class="property-location">
                                        {{ $property['location'] }}
                                    </span>
                                @endif

                                <h3>{{ $property['name'] }}</h3>
                            </div>
                        </div>

                        <div class="property-details">

                            @if($property['developer'])
                                <div class="detail-item">
                                    <span>DEVELOPER</span>
                                    <strong>{{ $property['developer'] }}</strong>
                                </div>
                            @endif

                            @if($property['type'])
                                <div class="detail-item">
                                    <span>PROPERTY TYPE</span>
                                    <strong>{{ $property['type'] }}</strong>
                                </div>
                            @endif

                        </div>

                        <div class="property-card-actions">

                            <a
                                href="{{ $property['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="view-property-btn"
                            >
                                Explore development
                                <span>↗</span>
                            </a>

                            <button
                                type="button"
                                class="copy-property-btn"
                                title="Copy property URL"
                                aria-label="Copy {{ $property['name'] }} URL"
                            >
                                <span>Copy link</span>
                            </button>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        <!-- EMPTY STATE -->
        <div class="no-results" id="no-results" hidden>
            <div class="empty-icon">⌕</div>
            <h3>No matching developments</h3>
            <p>Try a different search or adjust your filters.</p>
            <button type="button" id="empty-reset">Clear all filters</button>
        </div>

    </section>

    <!-- FOOTER -->
    <footer class="directory-footer">

        <a href="/" class="directory-logo">SALES CENTER<span>.</span></a>

        <div class="footer-middle">
            PROPERTY COLLECTION · UNITED ARAB EMIRATES
        </div>

        <p>© {{ date('Y') }} Avanor. All rights reserved.</p>

    </footer>

</div>

</body>
</html>
