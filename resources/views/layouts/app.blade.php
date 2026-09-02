<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <title>
        @yield('title', 'Bibliothèque - Catalogue documentaire')
    </title>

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

<body class="pt-16 m-0 p-0 bg-gradient-to-br from-gray-50 via-white to-gray-100 text-gray-800 relative overflow-x-hidden">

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

            <span>🕘 Lundi -Jeudi : 08h40 - 12h00 / 14h10 - 17h</span>

            <span>🕘 Vendredi : 08h40 - 11h45</span>


             <!--

             <span>🕘 Horaires d'ouverture**</span>
            <span>🕘 Dimanche : 08h00 - 12h00 / 14h00 - 17h30</span>
            <span>🕘 Lundi : 09h30 - 11h00 / 13h00 - 18h30</span>
            <span>🕘 Mardi - Jeudi : 08h00 - 18h30</span>
            <span>🕘 Vendredi : 08h00 - 12h00</span>

            <span>📚 Prêt et la prolongation de prêt</span>
            <span>🕘 Dimanche : Aucun service</span>
            <span>🕘 Lundi : 09h30 - 10h45 / 13h30 - 17h15</span>
            <span>🕘 Mardi - Jeudi : 08h00 - 11h45 / 13h30 - 17h15</span>
            <span>🕘 Vendredi : 08h00 - 11h45</span>
            -->


        </div>

    </div>



    <!-- ================================= -->
    <!-- ANNONCE TEMPORAIRE - VACANCES -->
    <!-- ================================= -->

<div
    id="holidayAnnouncement"
    style="
        position: fixed;
        bottom: 70px;
        right: 20px;
        z-index: 10000;
        width: 340px;
        max-width: calc(100vw - 1.5rem);
        background: rgba(255, 255, 255, 0.94);
        border-radius: 14px;
        box-shadow: 0 15px 40px rgba(0,0,0,.22);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    "
>

    <div class="overflow-hidden rounded-[14px] border border-white/50 bg-white/80">

        <!-- HEADER -->
        <div class="flex items-center justify-between
                    bg-gradient-to-r from-blue-600 to-indigo-600
                    px-4 py-3">

            <div class="flex items-center gap-2.5 text-white">

                <div class="flex h-8 w-8 shrink-0 items-center justify-center
                            rounded-full bg-white/20 text-lg">
                    📢
                </div>

                <div>
                    <h3 class="font-bold text-sm">
                        Informations importantes
                    </h3>

                    <p class="text-[11px] text-blue-100">
                        Période de vacances
                    </p>
                </div>

            </div>

            <!-- FERMER -->
            <button
                type="button"
                id="closeHolidayAnnouncement"
                class="flex h-7 w-7 shrink-0 items-center justify-center
                       rounded-full text-white/80
                       hover:bg-white/20 hover:text-white transition"
                aria-label="Fermer"
            >
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>

        </div>


        <!-- CONTENU -->
        <div
            class="overflow-y-auto p-4 space-y-3"
            style="max-height: 430px;"
        >

            <!-- ACCUEIL -->
            <div>

                <h4 class="mb-1.5 font-semibold text-sm text-gray-800">
                    👥 Accueil pendant cette période
                </h4>

                <p class="text-xs leading-5 text-gray-600">
                    Pendant cette période de vacances, la bibliothèque
                    reste disponible pour accueillir :
                </p>

                <ul class="mt-1.5 space-y-1 text-xs leading-5 text-gray-600">
                    <li>• Les membres du personnel ;</li>

                    <li>
                        • Les étudiants officiellement inscrits
                        à un cours d’intersession ;
                    </li>

                    <li>
                        • Les étudiants du programme MDiv.
                    </li>
                </ul>

            </div>


            <!-- IMPORTANT -->
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">

                <h4 class="font-semibold text-xs text-amber-800">
                    📚 Important concernant les prêts
                </h4>

                <p class="mt-1 text-xs leading-5 text-amber-700">
                    Les livres empruntés pourront être rappelés à tout moment,
                    selon l’avancement de l’inventaire, qui demeure notre
                    priorité durant cette période.
                </p>

            </div>


            <!-- CONTACT -->
            <div>

                <h4 class="mb-1.5 font-semibold text-sm text-gray-800">
                    ✉️ Une demande particulière ?
                </h4>

                <p class="text-xs leading-5 text-gray-600">
                    Pour toute demande particulière ou situation exceptionnelle,
                    veuillez nous écrire à
                    <a
                        href="mailto:library@zurcher.edu.mg"
                        class="font-semibold text-blue-600 hover:text-blue-800"
                    >
                        library@zurcher.edu.mg
                    </a>
                    ou utiliser les coordonnées disponibles sur le site
                    de la bibliothèque.
                </p>

            </div>


            <!-- SERVICES -->
            <div>

                <h4 class="mb-1.5 font-semibold text-sm text-gray-800">
                    📚 Services disponibles
                </h4>

                <div class="rounded-lg bg-gray-50 px-3 py-2 text-xs text-gray-700">
                    Prêt et prolongation des prêts
                </div>

            </div>


            <!-- HORAIRES -->
            <div>

                <h4 class="mb-1.5 font-semibold text-sm text-gray-800">
                    🕘 Horaires d'ouverture
                </h4>

                <div class="space-y-1.5 text-xs">

                    <!-- LUNDI -->
                    <div class="flex justify-between gap-3 rounded-lg bg-gray-50 px-3 py-1.5">

                        <span class="font-medium">
                            Lundi - Jeudi
                        </span>

                        <span class="text-right text-gray-500">
                            08h40–12h<br>
                            14h10–17h
                        </span>

                    </div>



                    <!-- VENDREDI -->
                    <div class="flex justify-between gap-3 rounded-lg bg-gray-50 px-3 py-1.5">

                        <span class="font-medium">
                            Vendredi
                        </span>

                        <span class="text-gray-500">
                            08h40–11h45
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- FOOTER -->
        <div class="border-t bg-gray-50 px-4 py-2
                    text-center text-[11px] text-gray-500">

            📖 Merci de votre compréhension.

        </div>

    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const announcement = document.getElementById('holidayAnnouncement');
    const closeButton = document.getElementById('closeHolidayAnnouncement');

    if (!announcement || !closeButton) {
        return;
    }

    // Identifiant de l'annonce
    const storageKey = 'holidayAnnouncementClosed';

    // Réafficher après 1 heure
    const oneHour = 60 * 60 * 1000;

    // Récupérer la date de fermeture
    const closedAt = localStorage.getItem(storageKey);

    if (closedAt) {

        const elapsed = Date.now() - parseInt(closedAt);

        // Moins d'une heure : ne pas afficher
        if (elapsed < oneHour) {
            announcement.style.display = 'none';
            return;
        }

        // Une heure passée : supprimer l'ancien enregistrement
        localStorage.removeItem(storageKey);
    }

    // Animation d'ouverture
    announcement.style.opacity = '0';
    announcement.style.transform = 'translateY(20px) scale(0.95)';
    announcement.style.transition =
        'opacity 0.3s ease, transform 0.3s ease';

    requestAnimationFrame(() => {
        announcement.style.opacity = '1';
        announcement.style.transform = 'translateY(0) scale(1)';
    });

    // Fermeture
    closeButton.addEventListener('click', function () {

        // Enregistrer l'heure de fermeture
        localStorage.setItem(
            storageKey,
            Date.now().toString()
        );

        // Animation
        announcement.style.opacity = '0';
        announcement.style.transform =
            'translateY(20px) scale(0.95)';

        setTimeout(() => {
            announcement.style.display = 'none';
        }, 300);

    });

});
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

#holidayAnnouncement > div > div::-webkit-scrollbar {
    width: 5px;
}

#holidayAnnouncement > div > div::-webkit-scrollbar-track {
    background: transparent;
}

#holidayAnnouncement > div > div::-webkit-scrollbar-thumb {
    background: rgba(100, 116, 139, 0.35);
    border-radius: 999px;
}

#holidayAnnouncement > div > div::-webkit-scrollbar-thumb:hover {
    background: rgba(100, 116, 139, 0.55);
}
</style>
