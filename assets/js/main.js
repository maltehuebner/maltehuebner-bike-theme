/**
 * Malte Races — Map initialization and polyline rendering
 */
(function () {
    'use strict';

    const TYPE_COLORS = {
        road: '#ff4d4d',
        gravel: '#ff8c42',
        crit: '#a855f7',
        tt: '#3b82f6',
        cx: '#22c55e',
        track: '#ec4899',
    };

    /**
     * Decode a Google Encoded Polyline into an array of [lat, lng] pairs
     */
    function decodePolyline(encoded) {
        const points = [];
        let index = 0, lat = 0, lng = 0;

        while (index < encoded.length) {
            let b, shift = 0, result = 0;
            do {
                b = encoded.charCodeAt(index++) - 63;
                result |= (b & 0x1f) << shift;
                shift += 5;
            } while (b >= 0x20);
            lat += (result & 1) ? ~(result >> 1) : (result >> 1);

            shift = 0;
            result = 0;
            do {
                b = encoded.charCodeAt(index++) - 63;
                result |= (b & 0x1f) << shift;
                shift += 5;
            } while (b >= 0x20);
            lng += (result & 1) ? ~(result >> 1) : (result >> 1);

            points.push([lat / 1e5, lng / 1e5]);
        }

        return points;
    }

    /**
     * Initialize a Leaflet map inside a container element
     */
    function initMap(container) {
        const polylineStr = container.dataset.polyline;
        const raceType = container.dataset.raceType || 'road';

        if (!polylineStr) return;

        const isSingle = container.id === 'map-single';

        const map = L.map(container, {
            zoomControl: false,
            attributionControl: true,
            dragging: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            touchZoom: false,
            boxZoom: false,
            keyboard: false,
        });

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 19,
        }).addTo(map);

        const coords = decodePolyline(polylineStr);
        const color = TYPE_COLORS[raceType] || TYPE_COLORS.road;

        // Glow layer
        L.polyline(coords, {
            color: color,
            weight: isSingle ? 10 : 8,
            opacity: 0.2,
            lineCap: 'round',
            lineJoin: 'round',
        }).addTo(map);

        // Main polyline
        const line = L.polyline(coords, {
            color: color,
            weight: isSingle ? 4 : 3,
            opacity: 0.9,
            lineCap: 'round',
            lineJoin: 'round',
        }).addTo(map);

        // Start marker (green)
        if (coords.length > 0) {
            L.circleMarker(coords[0], {
                radius: isSingle ? 7 : 5,
                color: '#4ade80',
                fillColor: '#4ade80',
                fillOpacity: 1,
                weight: 2,
            }).addTo(map);

            // Finish marker (red)
            L.circleMarker(coords[coords.length - 1], {
                radius: isSingle ? 7 : 5,
                color: '#ff4d4d',
                fillColor: '#ff4d4d',
                fillOpacity: 1,
                weight: 2,
            }).addTo(map);
        }

        map.fitBounds(line.getBounds(), {
            padding: isSingle ? [50, 50] : [30, 30],
        });
    }

    /**
     * Initialize all maps on the page
     */
    function initAllMaps() {
        const containers = document.querySelectorAll('[data-polyline]');
        containers.forEach(function (el) {
            if (el.dataset.polyline) {
                initMap(el);
            }
        });
    }

    /**
     * Counter roll animation for stat values
     */
    function initFlipCounters() {
        var counters = document.querySelectorAll('.flip-value');
        counters.forEach(function (el) {
            var target = el.dataset.target || '';
            if (!target) return;

            // Create a span for each character
            var chars = target.split('').map(function (ch) {
                var span = document.createElement('span');
                span.className = 'flip-char' + (/[.:,]/.test(ch) ? ' is-separator' : '');
                span.textContent = /[.:,]/.test(ch) ? ch : '0';
                el.appendChild(span);
                return { el: span, target: ch, isSep: /[.:,]/.test(ch) };
            });

            // Animate each digit with staggered timing
            var digitIndex = 0;
            chars.forEach(function (c, i) {
                if (c.isSep) return;

                var delay = 300 + digitIndex * 120;
                var targetDigit = parseInt(c.target, 10) || 0;
                var steps = Math.max(targetDigit + 3, 6);
                var step = 0;

                setTimeout(function () {
                    var interval = setInterval(function () {
                        step++;
                        c.el.textContent = step >= steps ? targetDigit : (step * 3 + i) % 10;
                        if (step >= steps) clearInterval(interval);
                    }, 80);
                }, delay);

                digitIndex++;
            });
        });
    }

    /**
     * Load more races via AJAX
     */
    function initLoadMore() {
        var btn = document.getElementById('load-more');
        if (!btn) return;

        btn.addEventListener('click', function () {
            var offset = parseInt(btn.dataset.offset, 10);
            btn.disabled = true;
            btn.textContent = 'Laden…';

            var data = new FormData();
            data.append('action', 'malte_races_load_more');
            data.append('nonce', window.malteRaces.nonce);
            data.append('offset', offset);

            fetch(window.malteRaces.ajaxUrl, { method: 'POST', body: data })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success && res.data.html) {
                        var grid = document.getElementById('race-grid');
                        var temp = document.createElement('div');
                        temp.innerHTML = res.data.html;

                        while (temp.firstChild) {
                            grid.appendChild(temp.firstChild);
                        }

                        // Init maps on new cards
                        grid.querySelectorAll('[data-polyline]').forEach(function (el) {
                            if (!el._leaflet_id && el.dataset.polyline) {
                                initMap(el);
                            }
                        });

                        btn.dataset.offset = offset + 6;
                        btn.disabled = false;
                        btn.textContent = 'Mehr anzeigen';

                        if (!res.data.hasMore) {
                            btn.parentNode.remove();
                        }
                    } else {
                        btn.parentNode.remove();
                    }
                });
        });
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initAllMaps();
            initFlipCounters();
            initLoadMore();
        });
    } else {
        initAllMaps();
        initFlipCounters();
        initLoadMore();
    }
})();
