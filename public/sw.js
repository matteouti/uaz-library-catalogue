
const CACHE_NAME = "uaz-library-v1";

const STATIC_ASSETS = [
    "/",
];

// Installation
self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS);
        })
    );

    self.skipWaiting();
});

// Activation
self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            )
        )
    );

    self.clients.claim();
});

// Interception des requêtes
self.addEventListener("fetch", (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Seulement les requêtes GET
    if (request.method !== "GET") return;

    // Ne jamais intercepter les ressources Vite
    if (
        url.port === "4000" ||
        url.pathname.startsWith("/@vite") ||
        url.pathname.includes("/resources/")
    ) {
        return;
    }

    // Ne pas intercepter les requêtes externes
    if (url.origin !== self.location.origin) return;

    // Network first
    event.respondWith(
        fetch(request)
            .then((response) => {
                if (response && response.ok) {
                    const copy = response.clone();

                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(request, copy);
                    });
                }

                return response;
            })
            .catch(async () => {
                const cached = await caches.match(request);

                return cached || Response.error();
            })
    );
});
