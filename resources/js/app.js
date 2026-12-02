
// Gestion du Service Worker PWA
if ("serviceWorker" in navigator) {
    window.addEventListener("load", async () => {
        try {
            // MODE DÉVELOPPEMENT
            if (import.meta.env.DEV) {
                const registrations =
                    await navigator.serviceWorker.getRegistrations();

                for (const registration of registrations) {
                    await registration.unregister();
                }

                // Supprimer également les anciens caches PWA
                const cacheNames = await caches.keys();

                await Promise.all(
                    cacheNames.map((cacheName) =>
                        caches.delete(cacheName)
                    )
                );

                console.log("Service Worker désactivé en développement.");
                return;
            }

            // MODE PRODUCTION
            const registration = await navigator.serviceWorker.register(
                "/sw.js",
                { scope: "/" }
            );

            console.log(
                "Service Worker enregistré :",
                registration.scope
            );

        } catch (error) {
            console.error(
                "Erreur lors de la gestion du Service Worker :",
                error
            );
        }
    });
}
