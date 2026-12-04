<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07080a">

    @php
        $seoSetting = $seo ?? app(\App\Services\SeoSettingService::class)->getSettings();
        $websiteSetting = $websiteSetting ?? app(\App\Services\WebsiteSettingService::class)->getSettings();
        $canonicalUrl = rtrim(config('app.url') ?: url('/'), '/');
        $brandName = $websiteSetting->website_name ?: 'Programmer Brijesh';
        $personName = $profile->full_name ?: 'Brijesh Verma';

        // 1. Priority Resolution for Page Title & Description
        $seoTitle = $seoSetting->page_title ?: "{$personName} (@{$brandName}) | Official Portfolio";
        $seoDescription = $seoSetting->meta_description ?: ($profile->about_description ?: null);

        // 2. Priority Resolution for Social Metadata
        $ogTitle = $seoSetting->og_title ?: $seoTitle;
        $ogDescription = $seoSetting->og_description ?: $seoDescription;
        $ogImage = $seoSetting->og_image_url ?: ($profile->profile_image_url ?: null);

        $twitterCard = $seoSetting->twitter_card ?: 'summary_large_image';
        $twitterTitle = $seoSetting->twitter_title ?: $ogTitle;
        $twitterDescription = $seoSetting->twitter_description ?: $ogDescription;
        $twitterImage = $seoSetting->twitter_image_url ?: $ogImage;

        // 3. Robots Meta Directive Resolution
        if ($seoSetting->robots_index) {
            $robotsDirective = 'index, ' . ($seoSetting->robots_follow ? 'follow' : 'nofollow') . ', max-image-preview:large, max-snippet:-1, max-video-preview:-1';
        } else {
            $robotsDirective = 'noindex, ' . ($seoSetting->robots_follow ? 'follow' : 'nofollow');
        }

        $socialLinks = array_values(array_filter([
            $profile->github_url,
            $profile->linkedin_url,
            $profile->instagram_url,
            $profile->youtube_url,
            $profile->website_url,
        ], fn ($url) => ! empty($url) && filter_var($url, FILTER_VALIDATE_URL)));

        $personSchema = [
            '@type' => 'Person',
            '@id' => $canonicalUrl . '#person',
            'name' => $personName,
            'alternateName' => array_values(array_unique(array_filter(['Brijesh', $brandName]))),
            'url' => $canonicalUrl,
            'jobTitle' => $profile->professional_title ?: null,
            'description' => $profile->about_description ?: null,
            'image' => $ogImage ?: null,
            'email' => $profile->email ? 'mailto:' . $profile->email : null,
            'telephone' => $profile->phone ?: null,
        ];

        if (! empty($profile->location)) {
            $loc = trim($profile->location);
            if (str_contains($loc, ',')) {
                $parts = array_map('trim', explode(',', $loc));
                $personSchema['address'] = [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $parts[0],
                    'addressCountry' => end($parts),
                ];
            } else {
                $personSchema['address'] = [
                    '@type' => 'PostalAddress',
                    'addressCountry' => $loc,
                ];
            }
        }

        if (! empty($socialLinks)) {
            $personSchema['sameAs'] = $socialLinks;
        }

        $skillsList = \App\Models\Skill::published()->pluck('name')->values()->all();
        if (! empty($skillsList)) {
            $personSchema['knowsAbout'] = $skillsList;
        }

        $websiteSchema = [
            '@type' => 'WebSite',
            '@id' => $canonicalUrl . '#website',
            'url' => $canonicalUrl,
            'name' => $brandName,
            'publisher' => [
                '@id' => $canonicalUrl . '#person',
            ],
            'inLanguage' => str_replace('_', '-', app()->getLocale()),
        ];
        if ($seoDescription) {
            $websiteSchema['description'] = $seoDescription;
        }
        if (! empty($personName)) {
            $websiteSchema['alternateName'] = "{$personName} Portfolio";
        }

        $profilePageSchema = [
            '@type' => 'ProfilePage',
            '@id' => $canonicalUrl . '#profilepage',
            'url' => $canonicalUrl,
            'name' => $seoTitle,
            'isPartOf' => [
                '@id' => $canonicalUrl . '#website',
            ],
            'about' => [
                '@id' => $canonicalUrl . '#person',
            ],
            'mainEntity' => [
                '@id' => $canonicalUrl . '#person',
            ],
            'inLanguage' => str_replace('_', '-', app()->getLocale()),
        ];
        if ($seoDescription) {
            $profilePageSchema['description'] = $seoDescription;
        }

        $cleanNulls = function ($item) use (&$cleanNulls) {
            if (is_array($item)) {
                $cleaned = [];
                foreach ($item as $k => $v) {
                    if ($v === null || $v === '') continue;
                    $cleaned[$k] = is_array($v) ? $cleanNulls($v) : $v;
                }
                return $cleaned;
            }
            return $item;
        };

        $finalGraph = array_values(array_filter([
            $cleanNulls($personSchema),
            $cleanNulls($websiteSchema),
            $cleanNulls($profilePageSchema),
        ]));

        $schemaGraph = [
            '@context' => 'https://schema.org',
            '@graph' => $finalGraph,
        ];
    @endphp

    <title>@yield('title', $seoTitle)</title>

    @if($seoDescription)
        <meta name="description" content="@yield('meta_description', $seoDescription)">
    @endif
    @if($personName)
        <meta name="author" content="{{ $personName }} ({{ $brandName }})">
    @endif
    <meta name="robots" content="{{ $robotsDirective }}">
    <link rel="canonical" href="@yield('canonical', $canonicalUrl)">

    <!-- Browser Favicon -->
    @if(!empty($websiteSetting->favicon_url))
        <link rel="icon" href="{{ $websiteSetting->favicon_url }}">
        <link rel="shortcut icon" href="{{ $websiteSetting->favicon_url }}">
        <link rel="apple-touch-icon" href="{{ $websiteSetting->favicon_url }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="PROGRAMMER BRIJESH">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    @if($ogDescription)
        <meta property="og:description" content="{{ $ogDescription }}">
    @endif
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    @if($profile->full_name)
        @php
            $nameParts = explode(' ', trim($profile->full_name));
            $firstName = $nameParts[0] ?? null;
            $lastName = count($nameParts) > 1 ? end($nameParts) : null;
        @endphp
        @if($firstName)
            <meta property="profile:first_name" content="{{ $firstName }}">
        @endif
        @if($lastName)
            <meta property="profile:last_name" content="{{ $lastName }}">
        @endif
    @endif
    <meta property="profile:username" content="{{ $brandName }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ $twitterCard }}">
    <meta name="twitter:title" content="{{ $twitterTitle }}">
    @if($twitterDescription)
        <meta name="twitter:description" content="{{ $twitterDescription }}">
    @endif
    @if($twitterImage)
        <meta name="twitter:image" content="{{ $twitterImage }}">
    @endif

    <!-- Preconnect Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Modern Editorial Portfolio CSS -->
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ file_exists(public_path('css/portfolio.css')) ? filemtime(public_path('css/portfolio.css')) : time() }}">

    <!-- Scoped AI Portfolio Assistant CSS -->
    <link rel="stylesheet" href="{{ asset('css/ai-chat.css') }}?v={{ file_exists(public_path('css/ai-chat.css')) ? filemtime(public_path('css/ai-chat.css')) : time() }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {!! json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    @if(config('services.turnstile.site_key'))
        <!-- Cloudflare Turnstile API -->
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body>
    <div class="site-wrapper">
        @yield('content')
    </div>

    @include('public.partials.ai-chat-widget')

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- GSAP CDN -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <!-- Public Portfolio Scripts -->
    <script src="{{ asset('js/portfolio.js') }}?v={{ file_exists(public_path('js/portfolio.js')) ? filemtime(public_path('js/portfolio.js')) : time() }}"></script>

    <!-- Scoped AI Portfolio Assistant JS -->
    <script src="{{ asset('js/ai-chat.js') }}?v={{ file_exists(public_path('js/ai-chat.js')) ? filemtime(public_path('js/ai-chat.js')) : time() }}"></script>
</body>
</html>
