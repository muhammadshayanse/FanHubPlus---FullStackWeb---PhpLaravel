/** Event discovery map, location overlays, clustering and map controls. */
(function () {
    'use strict';

    const cfg = window.FanHubEvents || {};
    const mapElement = document.getElementById('events-map');
    const countElement = document.getElementById('map-event-count');
    let map = null;
    let markerLayer = null;
    let clusterEnabled = true;
    let renderedEvents = [];
    let clusterButton = null;
    let userMarker = null;
    let accuracyCircle = null;
    let radiusCircle = null;
    let searchRadiusKm = 25;
    let resizeObserver = null;
    let activeTileLayer = null;
    let failedTiles = 0;
    let focusedMarker = null;
    const markersById = new Map();

    function validCoordinates(lat, lng) {
        if (lat === null || lat === undefined || lat === '' || lng === null || lng === undefined || lng === '') return false;
        return Number.isFinite(Number(lat)) && Number.isFinite(Number(lng))
            && Number(lat) >= -90 && Number(lat) <= 90
            && Number(lng) >= -180 && Number(lng) <= 180;
    }

    function makePopup(event) {
        const root = document.createElement('article');
        root.className = 'fh-event-popup';
        if (event.image) {
            const image = document.createElement('img');
            image.src = event.image;
            image.alt = event.title || 'Event';
            image.loading = 'lazy';
            image.className = 'fh-event-popup-image';
            if (event.fallback_image) image.addEventListener('error', () => { image.src = event.fallback_image; }, { once: true });
            root.appendChild(image);
        }

        const title = document.createElement('strong');
        title.className = 'fh-event-popup-title';
        title.textContent = event.title || 'Event';
        root.appendChild(title);

        const meta = document.createElement('p');
        meta.className = 'fh-event-popup-meta';
        meta.textContent = [event.date, event.status, event.category].filter(Boolean).join(' · ');
        root.appendChild(meta);

        const place = document.createElement('p');
        place.className = 'fh-event-popup-place';
        place.textContent = [event.venue, event.city, event.country].filter(Boolean).join(', ');
        if (place.textContent) root.appendChild(place);

        if (event.distance_km !== null && event.distance_km !== undefined) {
            const distance = document.createElement('p');
            distance.className = 'fh-event-popup-distance';
            distance.textContent = `${event.distance_km} km away`;
            root.appendChild(distance);
        }
        if (event.description) {
            const description = document.createElement('p');
            description.className = 'fh-event-popup-description';
            description.textContent = String(event.description).replace(/\s+/g, ' ').slice(0, 180);
            root.appendChild(description);
        }

        const links = document.createElement('div');
        links.className = 'fh-event-popup-links';
        if (event.url) {
            const view = document.createElement('a');
            view.href = event.url;
            view.textContent = 'Event details';
            links.appendChild(view);
        }
        if (validCoordinates(event.lat, event.lng)) {
            const directions = document.createElement('a');
            directions.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${event.lat},${event.lng}`)}`;
            directions.target = '_blank';
            directions.rel = 'noopener noreferrer';
            directions.textContent = 'Directions';
            links.appendChild(directions);
        }
        if (event.ticket_link && /^https?:\/\//i.test(event.ticket_link)) {
            const tickets = document.createElement('a');
            tickets.href = event.ticket_link;
            tickets.target = '_blank';
            tickets.rel = 'noopener noreferrer';
            tickets.textContent = 'Tickets';
            links.appendChild(tickets);
        } else if (event.ticket_login_url) {
            const tickets = document.createElement('a');
            tickets.href = event.ticket_login_url;
            tickets.textContent = 'Sign in for tickets';
            links.appendChild(tickets);
        }
        if (links.childElementCount) root.appendChild(links);
        return root;
    }

    function initializeMap(events) {
        if (!mapElement || map) return;
        if (!window.L) {
            mapElement.textContent = 'The event map could not load. Check your connection and refresh the page.';
            mapElement.setAttribute('role', 'status');
            mapElement.classList.add('grid', 'place-items-center', 'p-6', 'text-center', 'text-gray-300');
            return;
        }

        const defaultLocation = cfg.defaultLocation || {};
        const defaultCoords = validCoordinates(defaultLocation.latitude, defaultLocation.longitude)
            ? [Number(defaultLocation.latitude), Number(defaultLocation.longitude)] : null;
        const firstEvent = (Array.isArray(events) ? events : []).find(event => event && validCoordinates(event.lat, event.lng));
        map = L.map(mapElement, { scrollWheelZoom: false, preferCanvas: true });
        if (defaultCoords) map.setView(defaultCoords, 11);
        else if (firstEvent) map.setView([Number(firstEvent.lat), Number(firstEvent.lng)], 11);
        else map.fitWorld();

        const tileStatus = document.createElement('div');
        tileStatus.setAttribute('role', 'status');
        tileStatus.textContent = 'Trying a backup map source…';
        Object.assign(tileStatus.style, {
            display: 'none', position: 'absolute', zIndex: '1000', left: '12px', bottom: '12px',
            maxWidth: 'calc(100% - 24px)', padding: '8px 12px', borderRadius: '8px',
            color: '#fff', background: 'rgba(17, 17, 27, .92)', fontSize: '12px',
        });
        mapElement.appendChild(tileStatus);
        mapElement.style.position = 'relative';

        const lightTiles = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO', subdomains: 'abcd', maxZoom: 19,
        });
        const streetTiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a>', maxZoom: 19,
        });
        activeTileLayer = streetTiles.addTo(map);
        map.on('baselayerchange', event => {
            activeTileLayer = event.layer;
            failedTiles = 0;
            tileStatus.style.display = 'none';
        });
        L.control.layers({ 'Street map': streetTiles, 'Light map': lightTiles }, null, { position: 'topleft', collapsed: true }).addTo(map);

        const handleTileError = layer => {
            if (activeTileLayer !== layer) return;
            failedTiles += 1;
            if (failedTiles < 3) return;
            if (layer === streetTiles) {
                tileStatus.textContent = 'Street map is unavailable. Switched to the light map.';
                map.removeLayer(streetTiles);
                lightTiles.addTo(map);
                activeTileLayer = lightTiles;
                failedTiles = 0;
            } else {
                tileStatus.textContent = 'Map tiles are unavailable. Event details and directions are still available.';
                tileStatus.style.display = 'block';
            }
        };
        streetTiles.on('tileerror', () => handleTileError(streetTiles));
        lightTiles.on('tileerror', () => handleTileError(lightTiles));
        [streetTiles, lightTiles].forEach(layer => layer.on('tileload', () => {
            if (activeTileLayer === layer) { failedTiles = 0; tileStatus.style.display = 'none'; }
        }));

        createMarkerLayer();
        L.control.scale({ imperial: false, position: 'bottomleft', maxWidth: 120 }).addTo(map);

        const shell = document.getElementById('events-map-shell');
        const toolbar = L.control({ position: 'topright' });
        toolbar.onAdd = () => {
            const container = L.DomUtil.create('div', 'leaflet-bar fh-map-toolbar');
            const makeButton = (label, title, action) => {
                const button = L.DomUtil.create('button', 'fh-map-tool', container);
                button.type = 'button';
                button.textContent = label;
                button.title = title;
                button.setAttribute('aria-label', title);
                L.DomEvent.on(button, 'click', L.DomEvent.stopPropagation);
                L.DomEvent.on(button, 'click', L.DomEvent.preventDefault);
                L.DomEvent.on(button, 'click', action);
                return button;
            };
            makeButton('Fit', 'Show all events on the map', fitEvents);
            clusterButton = makeButton('Clusters: On', 'Toggle marker clustering', toggleClustering);
            clusterButton.setAttribute('aria-pressed', 'true');
            makeButton('◎', 'Center on your location', () => {
                if (userMarker) map.setView(userMarker.getLatLng(), Math.max(map.getZoom(), 12));
                else document.getElementById('use-my-location')?.click();
            });
            makeButton('⛶', 'Toggle map fullscreen', () => {
                if (!shell) return;
                shell.classList.toggle('is-fullscreen');
                document.body.classList.toggle('fh-map-fullscreen-open', shell.classList.contains('is-fullscreen'));
                window.setTimeout(() => map.invalidateSize({ animate: false }), 80);
            });
            return container;
        };
        toolbar.addTo(map);
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && shell?.classList.contains('is-fullscreen')) {
                shell.classList.remove('is-fullscreen');
                document.body.classList.remove('fh-map-fullscreen-open');
                window.setTimeout(() => map.invalidateSize({ animate: false }), 80);
            }
        });

        const refreshMapSize = () => {
            if (!map || !mapElement.clientWidth || !mapElement.clientHeight) return;
            map.invalidateSize({ animate: false, pan: false });
            if (activeTileLayer?.redraw) activeTileLayer.redraw();
        };
        if ('ResizeObserver' in window) {
            resizeObserver = new ResizeObserver(refreshMapSize);
            resizeObserver.observe(mapElement);
        }
        window.addEventListener('resize', refreshMapSize, { passive: true });
        requestAnimationFrame(() => requestAnimationFrame(refreshMapSize));
        window.setTimeout(refreshMapSize, 250);
    }

    function createMarkerLayer() {
        if (!map) return;
        if (markerLayer) map.removeLayer(markerLayer);
        markerLayer = clusterEnabled && window.L.markerClusterGroup
            ? L.markerClusterGroup({
                showCoverageOnHover: false,
                spiderfyOnMaxZoom: true,
                maxClusterRadius: 54,
                iconCreateFunction(cluster) {
                    return L.divIcon({
                        className: 'fh-event-cluster-wrap',
                        html: `<span class="fh-event-cluster">${cluster.getChildCount()}</span>`,
                        iconSize: [42, 42],
                    });
                },
            }).addTo(map)
            : L.layerGroup().addTo(map);
    }

    function toggleClustering() {
        clusterEnabled = !clusterEnabled;
        if (clusterButton) {
            clusterButton.textContent = `Clusters: ${clusterEnabled ? 'On' : 'Off'}`;
            clusterButton.setAttribute('aria-pressed', clusterEnabled ? 'true' : 'false');
        }
        createMarkerLayer();
        renderMarkers(renderedEvents);
    }

    function fitEvents() {
        if (!map || !markerLayer) return;
        let bounds = typeof markerLayer.getBounds === 'function' ? markerLayer.getBounds() : null;
        if (!bounds?.isValid()) {
            const coordinates = renderedEvents
                .filter(event => event && validCoordinates(event.lat, event.lng))
                .map(event => [Number(event.lat), Number(event.lng)]);
            if (coordinates.length) bounds = L.latLngBounds(coordinates);
        }
        if (bounds?.isValid()) map.fitBounds(bounds.pad(0.18), { maxZoom: 13, animate: true });
        else if (userMarker) map.setView(userMarker.getLatLng(), 11);
    }

    function renderMarkers(events) {
        renderedEvents = Array.isArray(events) ? events : [];
        const available = renderedEvents.filter(event => event && validCoordinates(event.lat, event.lng));
        if (countElement) countElement.textContent = String(available.length);
        initializeMap(available);
        if (!map || !markerLayer) return;

        markerLayer.clearLayers();
        markersById.clear();
        available.forEach(event => {
            const marker = L.marker([Number(event.lat), Number(event.lng)]);
            marker.bindPopup(makePopup(event), { maxWidth: 300, minWidth: 210 });
            marker.addTo(markerLayer);
            if (event.id !== undefined && event.id !== null) markersById.set(String(event.id), marker);
        });
        if (!userMarker && available.length) fitEvents();
        requestAnimationFrame(() => map?.invalidateSize({ animate: false, pan: false }));
    }

    function setSearchRadius(radiusKm) {
        const value = Number(radiusKm);
        if (Number.isFinite(value) && value > 0) searchRadiusKm = value;
        if (userMarker && radiusCircle) radiusCircle.setRadius(searchRadiusKm * 1000);
    }

    function setUserLocation(lat, lng, accuracy, radiusKm) {
        if (!validCoordinates(lat, lng)) return;
        initializeMap(cfg.mapEvents || []);
        if (!map) return;
        setSearchRadius(radiusKm);
        const position = [Number(lat), Number(lng)];
        userMarker?.remove();
        accuracyCircle?.remove();
        radiusCircle?.remove();
        userMarker = L.circleMarker(position, {
            radius: 8, color: '#f0abfc', weight: 2, fillColor: '#a855f7', fillOpacity: 0.95,
        }).bindPopup('Your location').addTo(map);
        radiusCircle = L.circle(position, {
            radius: searchRadiusKm * 1000, color: '#8b5cf6', weight: 2, dashArray: '7 7',
            fillColor: '#8b5cf6', fillOpacity: 0.045,
        }).addTo(map);
        const accuracyMeters = Number(accuracy);
        if (Number.isFinite(accuracyMeters) && accuracyMeters > 0) {
            accuracyCircle = L.circle(position, {
                radius: accuracyMeters, color: '#38bdf8', weight: 1, fillColor: '#38bdf8', fillOpacity: 0.13,
            }).addTo(map);
        }
        map.setView(position, 10);
    }

    function clearUserLocation() {
        userMarker?.remove();
        accuracyCircle?.remove();
        radiusCircle?.remove();
        userMarker = accuracyCircle = radiusCircle = null;
        const location = cfg.defaultLocation || {};
        if (map && validCoordinates(location.latitude, location.longitude)) map.setView([Number(location.latitude), Number(location.longitude)], 11);
    }

    function flyToCity(lat, lng) {
        if (!validCoordinates(lat, lng)) return;
        initializeMap(Array.isArray(cfg.mapEvents) ? cfg.mapEvents : []);
        if (map) map.flyTo([Number(lat), Number(lng)], 11, { duration: 0.8 });
    }

    function focusEvent(id) {
        const marker = markersById.get(String(id));
        if (!marker || !map) return;
        focusedMarker?.closePopup();
        focusedMarker = marker;
        if (markerLayer.zoomToShowLayer) markerLayer.zoomToShowLayer(marker, () => marker.openPopup());
        else { map.setView(marker.getLatLng(), Math.max(map.getZoom(), 13)); marker.openPopup(); }
    }

    function clearFocusedEvent() {
        focusedMarker?.closePopup();
        focusedMarker = null;
    }

    window.FanHubMap = { renderMarkers, setUserLocation, setSearchRadius, clearUserLocation, flyToCity, fitEvents, focusEvent, clearFocusedEvent };
})();
