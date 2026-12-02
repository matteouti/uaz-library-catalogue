<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        @yield('title', 'Bibliothèque - Catalogue documentaire')
    </title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_biblio.png') }}">

    <!-- ✅ TAILWIND
    <script src="https://cdn.tailwindcss.com"></script>
-->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- NProgress CSS -->
    <link rel="stylesheet" href="https://unpkg.com/nprogress/nprogress.css" />


    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/jsvectormap/dist/css/jsvectormap.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/jsvectormap"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap/dist/maps/world.js"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">




    <!-- ✅ ALPINE -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- NProgress JS -->
    <script src="https://unpkg.com/nprogress/nprogress.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        NProgress.start();
    });
    </script>

</head>

<body class="pt-16 pb-0 m-0 bg-gradient-to-br from-gray-50 via-white to-gray-100 text-gray-800 relative overflow-x-hidden">
    @include('components.navbar')

    <main >
        @yield('content')
    </main>

    @include('components.footer')

    <!-- ✅ SCRIPT ICI -->
    <script>
    NProgress.configure({
        showSpinner: false,
        trickleSpeed: 100
    });

    // START dès qu'on clique sur un lien
    document.querySelectorAll('a[href]').forEach(link => {
        link.addEventListener('click', function(e) {

            if (this.target === "_blank" || this.href.includes('#')) return;

            NProgress.start();
        });
    });

    // STOP quand page chargée
    window.addEventListener('load', () => {
        NProgress.done();
    });

    // BONUS : sur les formulaires
   /* document.querySelectorAll('form').forEach(f => {
        f.addEventListener('submit', () => NProgress.start());
    });*/
    </script>



    <!-- FIXED ANNOUNCEMENT BAR -->
    <div class="fixed bottom-0 left-0 w-full z-[9999] overflow-hidden border-t border-blue-500/20 bg-gradient-to-b from-gray-900 to-blackbackdrop-blur-xl">

        <!-- LIGHT EFFECT -->
        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 via-indigo-500/10 to-blue-500/5"></div>

        <!-- CONTENT -->
        <div class="marquee relative flex items-center gap-16 whitespace-nowrap py-3 text-sm font-semibold text-white">




             <span>🕘 Horaires d'ouverture</span>
            <span>🕘 Dimanche : 08h00 - 12h00 / 14h00 - 17h30</span>
            <span>🕘 Lundi : 09h30 - 11h00 / 13h00 - 18h30</span>
            <span>🕘 Mardi - Jeudi : 08h00 - 18h30</span>
            <span>🕘 Vendredi : 08h00 - 12h00</span>

            <span>📚 Prêt et la prolongation de prêt</span>
            <span>🕘 Dimanche : Aucun service</span>
            <span>🕘 Lundi : 09h30 - 10h45 / 13h30 - 17h15</span>
            <span>🕘 Mardi - Jeudi : 08h00 - 11h45 / 13h30 - 17h15</span>
            <span>🕘 Vendredi : 08h00 - 11h45</span>



        </div>

    </div>





    {{-- Scripts spécifiques aux pages --}}
    @stack('scripts')

    <script>
    if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/sw.js")
        .then(() => console.log("SW enregistré"))
        .catch(err => console.error(err));
    }
    </script>
</body>
</html>

<style>
    body{
    padding-bottom:52px;
}
/* barre */
#nprogress .bar {
    background: linear-gradient(to right, #3b82f6, #6366f1);
    height: 3px;
}

/* glow */
#nprogress .peg {
    box-shadow: 0 0 10px #3b82f6, 0 0 5px #6366f1;
}

/* enlever spinner */
#nprogress .spinner {
    display: none;
}
/*
#nprogress .bar {
    height: 2px;
}*/

.marquee{
    width:max-content;
    animation:marqueeScroll 55s linear infinite;
}

.marquee:hover{
    animation-play-state:paused;
}

@keyframes marqueeScroll{
    from{
        transform:translateX(100%);
    }
    to{
        transform:translateX(-100%);
    }
}


</style>
