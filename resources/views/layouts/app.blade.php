<!DOCTYPE html>
<html lang="es-PY">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoTitle = trim(strip_tags($__env->yieldContent('title', 'Descargar audio de YouTube y playlists')));
        $seoDescription = trim(strip_tags($__env->yieldContent('descripcion', 'Aplicación web para preparar descargas de audio desde videos y listas de reproducción de YouTube.')));
        $seoCanonical = rtrim(secure_url('/'), '/') . '/';
        $seoImage = secure_asset('images/social/multitubemp3-og.png');
        $seoSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => $seoCanonical . '#website',
                    'url' => $seoCanonical,
                    'name' => 'MultiTubeMP3',
                    'description' => $seoDescription,
                    'inLanguage' => 'es-PY',
                ],
                [
                    '@type' => 'WebApplication',
                    '@id' => $seoCanonical . '#webapp',
                    'url' => $seoCanonical,
                    'name' => 'MultiTubeMP3',
                    'description' => $seoDescription,
                    'applicationCategory' => 'MultimediaApplication',
                    'operatingSystem' => 'Any',
                    'inLanguage' => 'es-PY',
                    'isAccessibleForFree' => true,
                    'featureList' => [
                        'Preparar descargas de audio desde varios enlaces de YouTube',
                        'Revisar videos y listas de reproducción antes de descargar',
                        'Seleccionar elementos de una playlist',
                        'Consultar el estado de las tareas en una cola de descargas',
                    ],
                ],
            ],
        ];
    @endphp

    <title>{{ $seoTitle }} | MultiTubeMP3</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
    <meta name="theme-color" content="#2196F3">
    <meta name="application-name" content="MultiTubeMP3">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <meta property="og:locale" content="es_PY">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="MultiTubeMP3">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:title" content="{{ $seoTitle }} | MultiTubeMP3">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:secure_url" content="{{ $seoImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="MultiTubeMP3: descarga múltiple de audio desde videos y playlists de YouTube">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }} | MultiTubeMP3">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <meta name="twitter:image:alt" content="MultiTubeMP3: descarga múltiple de audio desde videos y playlists de YouTube">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <script type="application/ld+json">{!! json_encode($seoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <script src="{{ asset('js/jquery-3.3.1.slim.js') }}" defer></script>
    <script src="{{ asset('js/popper.min.js') }}" defer></script>
    <script src="{{ asset('js/bootstrap.min.js') }}" defer></script>
    <script src="{{ asset('js/smooth-scroll.polyfills.min.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
</head>
<body id="body" class="bg-blue-50 container-full-page row p-0 m-0 justify-content-center">
    @include('layouts/header')

    <div class="row container justify-content-center">
        @if(in_array(Request::path(), ['login', 'register']))
            <main id="main" class="col-12 col-sm-8 col-md-8 col-lg-5 justify-content-center my-4">
                <div class="rounded-xl sm:rounded shadow-xl bg-white py-4">
                    @yield('content')
                </div>
            </main>
        @else
            <main id="main" class="col-12 col-md-8 justify-content-center my-4">
                <div class="rounded-xl sm:rounded shadow-xl bg-white py-4">
                    @yield('content')
                </div>
            </main>
            <aside class="col-12 col-md-4 aside align-self-start">
                @include('layouts/aside')
            </aside>
        @endif
    </div>

    @include('layouts/footer')

    <script src="{{ asset('js/devbrary.js') }}" defer></script>
    <script src="{{ asset('js/mdtoast.min.js') }}" defer></script>
    <script src="{{ asset('js/plugin-min.js') }}" defer></script>
    <script src="{{ asset('js/custom-min.js') }}" defer></script>
    @include('layouts/scripts')
</body>
</html>
