const CACHE_NAME = "erp-complex-v1";

const FILES_TO_CACHE = [
    "/complex/",
    "/complex/style.css",
    "/complex/css/bootstrap.min.css",
    "/complex/css/datatables.min.css",
    "/complex/js/jquery-3.3.1.min.js",
    "/complex/js/bootstrap.min.js"  
];


self.addEventListener("install", event => {

    event.waitUntil(
        caches.open(CACHE_NAME)
        .then(cache => {
            return cache.addAll(FILES_TO_CACHE);
        })
    );

});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request).then(response => {
            if (response) {
                return response;
            }

            return fetch(event.request).catch(() => {
                return new Response("Offline", {
                    status: 503,
                    statusText: "Offline"
                });
            });
        })
    );
});
