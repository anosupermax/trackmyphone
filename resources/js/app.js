import './bootstrap';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

window.L = L;

const NIGERIA_CENTER = [9.082, 8.6753];
const TILE_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const TILE_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors';

function parseJsonScript(id) {
    const node = document.getElementById(id);

    if (!node) {
        return null;
    }

    try {
        return JSON.parse(node.textContent);
    } catch {
        return null;
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    }[character]));
}

function popupHtml({ title, meta = '', time = '', note = '' }) {
    return `
        <div style="min-width:190px">
            <p style="margin:0;font-size:13px;font-weight:800;color:#071b33">${escapeHtml(title)}</p>
            ${meta ? `<p style="margin:3px 0 0;font-size:12px;color:#51647e">${escapeHtml(meta)}</p>` : ''}
            ${time ? `<p style="margin:2px 0 0;font-size:11px;color:#94a9c2">${escapeHtml(time)}</p>` : ''}
            ${note ? `<p style="margin:8px 0 0;font-size:11px;line-height:1.5;color:#94a9c2">${escapeHtml(note)}</p>` : ''}
        </div>
    `;
}

function currentPinIcon(status) {
    const stateClass = status === 'paused' ? ' is-paused' : status === 'completed' ? ' is-completed' : '';

    return L.divIcon({
        className: 'tmp-div-icon',
        html: `<div class="tmp-pin-wrap"><span class="tmp-pin-ping${stateClass}"></span><span class="tmp-pin${stateClass}"></span></div>`,
        iconSize: [42, 46],
        iconAnchor: [21, 37],
        popupAnchor: [0, -34],
    });
}

function historyPinIcon(number) {
    return L.divIcon({
        className: 'tmp-div-icon',
        html: `<div class="tmp-history-pin">${Number(number) || ''}</div>`,
        iconSize: [24, 24],
        iconAnchor: [12, 12],
        popupAnchor: [0, -14],
    });
}

function createBaseMap(element) {
    const map = L.map(element, {
        zoomControl: false,
        scrollWheelZoom: false,
    });

    L.control.zoom({ position: 'topright' }).addTo(map);
    L.tileLayer(TILE_URL, { maxZoom: 19, attribution: TILE_ATTRIBUTION }).addTo(map);

    map.on('click', () => map.scrollWheelZoom.enable());
    map.on('mouseout', () => map.scrollWheelZoom.disable());

    if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(() => map.invalidateSize());
        observer.observe(element);
    }

    window.setTimeout(() => map.invalidateSize(), 250);

    return map;
}

function initDrawers() {
    const setDrawer = (id, open) => {
        const sidebar = document.getElementById(id);

        if (!sidebar) {
            return;
        }

        const backdrop = document.querySelector(`[data-drawer-backdrop="${id}"]`);

        sidebar.classList.toggle('-translate-x-full', !open);

        if (backdrop) {
            backdrop.classList.toggle('hidden', !open);
        }

        document.querySelectorAll(`[data-drawer-toggle="${id}"]`).forEach((toggle) => {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        document.body.classList.toggle('overflow-hidden', open);
    };

    document.querySelectorAll('[data-drawer-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const id = toggle.dataset.drawerToggle;
            const sidebar = document.getElementById(id);

            if (!sidebar) {
                return;
            }

            setDrawer(id, sidebar.classList.contains('-translate-x-full'));
        });
    });

    document.querySelectorAll('[data-drawer-close]').forEach((button) => {
        button.addEventListener('click', () => setDrawer(button.dataset.drawerClose, false));
    });

    document.querySelectorAll('[data-drawer-backdrop]').forEach((backdrop) => {
        backdrop.addEventListener('click', () => setDrawer(backdrop.dataset.drawerBackdrop, false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('[data-drawer-backdrop]:not(.hidden)').forEach((backdrop) => {
            setDrawer(backdrop.dataset.drawerBackdrop, false);
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth < 1024) {
            return;
        }

        document.querySelectorAll('[data-drawer-backdrop]:not(.hidden)').forEach((backdrop) => {
            setDrawer(backdrop.dataset.drawerBackdrop, false);
        });
    });
}

function initMenuToggles() {
    document.querySelectorAll('[data-menu-toggle]').forEach((toggle) => {
        const target = document.getElementById(toggle.dataset.menuToggle);

        if (!target) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isHidden = target.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });

        target.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                target.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);

        if (!input) {
            return;
        }

        const showIcon = button.querySelector('[data-password-icon="show"]');
        const hideIcon = button.querySelector('[data-password-icon="hide"]');

        button.addEventListener('click', () => {
            const reveal = input.type === 'password';

            input.type = reveal ? 'text' : 'password';
            showIcon?.classList.toggle('hidden', reveal);
            hideIcon?.classList.toggle('hidden', !reveal);
            button.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
        });
    });
}

function initConfirmForms() {
    const forms = document.querySelectorAll('form[data-confirm]');

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                if (form.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }

                form.dataset.submitting = 'true';
                form.querySelectorAll('button[type="submit"]').forEach((button) => {
                    button.disabled = true;
                });

                return;
            }

            event.preventDefault();

            if (window.confirm(form.dataset.confirm || 'Are you sure you want to continue?')) {
                form.dataset.confirmed = 'true';
                form.requestSubmit();
            }
        });
    });

    window.addEventListener('pageshow', () => {
        forms.forEach((form) => {
            delete form.dataset.confirmed;
            delete form.dataset.submitting;
            form.querySelectorAll('button[type="submit"]').forEach((button) => {
                button.disabled = false;
            });
        });
    });
}

function initFlash() {
    document.querySelectorAll('[data-flash]').forEach((flash) => {
        const dismiss = () => {
            if (!flash.isConnected) {
                return;
            }

            flash.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-4px)';
            window.setTimeout(() => flash.remove(), 260);
        };

        flash.querySelectorAll('[data-flash-dismiss]').forEach((button) => {
            button.addEventListener('click', dismiss);
        });

        if (!flash.classList.contains('alert-error')) {
            window.setTimeout(dismiss, 9000);
        }
    });
}

function initTrackingMethodToggle() {
    const radios = document.querySelectorAll('input[name="tracking_method"]');
    const fields = document.querySelectorAll('[data-tracking-field]');

    if (radios.length === 0 || fields.length === 0) {
        return;
    }

    const sync = () => {
        const selected = document.querySelector('input[name="tracking_method"]:checked')?.value || 'phone_number';

        fields.forEach((field) => {
            const active = field.dataset.trackingField === selected;
            field.classList.toggle('hidden', !active);

            field.querySelectorAll('input, select, textarea').forEach((input) => {
                input.disabled = !active;
                input.required = active;
            });
        });
    };

    radios.forEach((radio) => radio.addEventListener('change', sync));
    sync();
}

function initCityAutocomplete() {
    const stateSelect = document.querySelector('[data-city-state]');
    const cityInput = document.querySelector('[data-city-input]');
    const datalist = document.getElementById('city-suggestions');
    const data = parseJsonScript('locations-by-state');

    if (!stateSelect || !cityInput || !datalist || !data) {
        return;
    }

    const populate = () => {
        const cities = Array.isArray(data[stateSelect.value]) ? data[stateSelect.value] : [];

        datalist.replaceChildren(...cities.map((city) => {
            const option = document.createElement('option');
            option.value = city;

            return option;
        }));
    };

    stateSelect.addEventListener('change', populate);
    populate();
}

function initHomeMap() {
    const element = document.getElementById('home-map');
    const data = parseJsonScript('home-map-data');

    if (!element || !data || !Array.isArray(data.points)) {
        return;
    }

    const points = data.points
        .map((point) => ({
            city: String(point.city ?? ''),
            state: String(point.state ?? ''),
            lat: Number(point.lat),
            lng: Number(point.lng),
        }))
        .filter((point) => Number.isFinite(point.lat) && Number.isFinite(point.lng));

    const map = createBaseMap(element);

    if (points.length === 0) {
        map.setView(NIGERIA_CENTER, 6);
        return;
    }

    if (points.length > 1) {
        L.polyline(points.map((point) => [point.lat, point.lng]), {
            color: '#087bff',
            weight: 3,
            opacity: 0.75,
            dashArray: '6 9',
            lineCap: 'round',
            lineJoin: 'round',
        }).addTo(map);
    }

    points.forEach((point, index) => {
        const isLatest = index === points.length - 1;

        const marker = L.marker([point.lat, point.lng], {
            icon: isLatest ? currentPinIcon('active') : historyPinIcon(index + 1),
            zIndexOffset: isLatest ? 1000 : 0,
            title: `${point.city}, ${point.state}`,
            alt: `Location ${index + 1}: ${point.city}, ${point.state}`,
        }).addTo(map);

        marker.bindPopup(popupHtml({
            title: `${point.city}, ${point.state}`,
            meta: isLatest ? 'Latest illustrative point' : `Illustrative point #${index + 1}`,
        }));

        if (isLatest) {
            marker.openPopup();
        }
    });

    if (points.length === 1) {
        map.setView([points[0].lat, points[0].lng], 11);
    } else {
        map.fitBounds(L.latLngBounds(points.map((point) => [point.lat, point.lng])), {
            padding: [48, 48],
            maxZoom: 9,
        });
    }
}

function initTrackingMap() {
    const element = document.querySelector('[data-tracking-map]');

    if (!element) {
        return;
    }

    const data = parseJsonScript('tracking-map-data');
    const points = (Array.isArray(data?.points) ? data.points : [])
        .map((point) => ({
            id: Number(point.id),
            number: Number(point.number),
            city: String(point.city ?? ''),
            state: String(point.state ?? ''),
            lat: Number(point.lat),
            lng: Number(point.lng),
            initial: Boolean(point.initial),
            time: point.time ? String(point.time) : '',
        }))
        .filter((point) => Number.isFinite(point.lat) && Number.isFinite(point.lng));

    const state = element.dataset.state || points[0]?.state || '';
    const status = element.dataset.status || 'active';
    const currentNumber = Number(element.dataset.currentNumber || 0);
    const currentHistoryId = Number(element.dataset.currentHistoryId || 0);
    const currentCity = element.dataset.city || '';
    const datasetLat = element.dataset.lat === '' || element.dataset.lat === undefined ? NaN : Number(element.dataset.lat);
    const datasetLng = element.dataset.lng === '' || element.dataset.lng === undefined ? NaN : Number(element.dataset.lng);
    const hasDatasetLocation = Number.isFinite(datasetLat) && Number.isFinite(datasetLng);

    let allPoints = points;

    if (allPoints.length === 0 && hasDatasetLocation) {
        allPoints = [{
            id: currentHistoryId,
            number: currentNumber,
            city: currentCity,
            state,
            lat: datasetLat,
            lng: datasetLng,
            initial: false,
            time: '',
        }];
    }

    const latestPoint = allPoints.find((point) => point.id === currentHistoryId && currentHistoryId > 0)
        ?? allPoints.reduce((latest, point) => (!latest || point.number > latest.number ? point : latest), null);
    const currentLatLng = latestPoint ? L.latLng(latestPoint.lat, latestPoint.lng) : null;

    const map = createBaseMap(element);
    const markers = new Map();

    if (allPoints.length > 1) {
        L.polyline(allPoints.map((point) => [point.lat, point.lng]), {
            color: '#087bff',
            weight: 3,
            opacity: 0.6,
            dashArray: '8 10',
            lineCap: 'round',
            lineJoin: 'round',
        }).addTo(map);
    }

    allPoints.forEach((point) => {
        const isCurrent = point === latestPoint;

        const marker = L.marker([point.lat, point.lng], {
            icon: isCurrent ? currentPinIcon(status) : historyPinIcon(point.number),
            zIndexOffset: isCurrent ? 1000 : 0,
            title: `${point.city}, ${point.state}`,
            alt: `${isCurrent ? 'Current' : 'Earlier'} location: ${point.city}, ${point.state}`,
        }).addTo(map);

        marker.bindPopup(popupHtml({
            title: `${point.city}, ${point.state}`,
            meta: `Update #${point.number}${point.initial ? ' · Initial point' : ''}${isCurrent ? ' · Latest' : ''}`,
            time: point.time ? `Updated ${point.time}` : '',
        }));

        markers.set(point.id, marker);
    });

    if (allPoints.length === 0) {
        map.setView(NIGERIA_CENTER, 6);
    } else if (allPoints.length === 1) {
        map.setView(currentLatLng, 12);
    } else {
        map.fitBounds(L.latLngBounds(allPoints.map((point) => [point.lat, point.lng])), {
            padding: [48, 48],
            maxZoom: 12,
        });
    }

    if (state && allPoints.length > 0) {
        const label = document.createElement('span');
        label.textContent = `State of ${state}`;

        L.tooltip({
            permanent: true,
            direction: 'center',
            className: 'tmp-state-label',
            interactive: false,
            offset: [0, -52],
        })
            .setLatLng(L.latLngBounds(allPoints.map((point) => [point.lat, point.lng])).getCenter())
            .setContent(label)
            .addTo(map);
    }

    const openMarker = (marker) => {
        if (!marker) {
            return;
        }

        window.setTimeout(() => marker.openPopup(), 650);
    };

    document.querySelectorAll('[data-map-fit]').forEach((button) => {
        button.addEventListener('click', () => {
            if (allPoints.length === 0) {
                map.setView(NIGERIA_CENTER, 6);
                return;
            }

            if (allPoints.length === 1) {
                map.setView(currentLatLng, 12);
                return;
            }

            map.fitBounds(L.latLngBounds(allPoints.map((point) => [point.lat, point.lng])), {
                padding: [48, 48],
                maxZoom: 12,
            });
        });
    });

    document.querySelectorAll('[data-map-latest]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!currentLatLng) {
                return;
            }

            map.flyTo(currentLatLng, Math.max(map.getZoom(), 12), { duration: 0.6 });
            openMarker(latestPoint ? markers.get(latestPoint.id) : null);
        });
    });

    document.querySelectorAll('[data-map-point]').forEach((button) => {
        button.addEventListener('click', () => {
            const marker = markers.get(Number(button.dataset.mapPoint));

            if (!marker) {
                return;
            }

            element.scrollIntoView({ behavior: 'smooth', block: 'center' });
            map.flyTo(marker.getLatLng(), Math.max(map.getZoom(), 12), { duration: 0.6 });
            openMarker(marker);
        });
    });
}

function initCountdown() {
    const countdown = document.querySelector('[data-countdown]');
    const bar = document.querySelector('[data-countdown-bar]');
    const mapElement = document.querySelector('[data-tracking-map]');
    const trackingUrl = mapElement?.dataset.trackingUrl || '';
    const initialHistoryId = Number(mapElement?.dataset.currentHistoryId || 0);
    const initialStatus = mapElement?.dataset.status || '';
    const nextUpdateRaw = countdown?.dataset.nextUpdate || '';
    const target = nextUpdateRaw ? new Date(nextUpdateRaw) : null;
    const hasCountdown = countdown !== null && target !== null && !Number.isNaN(target.getTime());

    if (!hasCountdown && !trackingUrl) {
        return;
    }

    const parsedInterval = bar ? Number(bar.dataset.intervalMinutes || 30) : 30;
    const intervalMinutes = Number.isFinite(parsedInterval) && parsedInterval > 0 ? parsedInterval : 30;
    const totalSeconds = intervalMinutes * 60;
    let polling = false;
    let lastPollAt = 0;

    const checkForUpdates = async (force = false) => {
        if (!trackingUrl || polling) {
            return;
        }

        const now = Date.now();

        if (!force && now - lastPollAt < 5000) {
            return;
        }

        polling = true;
        lastPollAt = now;

        let payload = null;

        try {
            const response = await fetch(trackingUrl, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (response.ok) {
                payload = await response.json();
            }
        } catch {
            payload = null;
        }

        polling = false;

        if (!payload) {
            return;
        }

        const latestId = Number(payload.last_history_id || 0);

        if (latestId > initialHistoryId || payload.simulation_status !== initialStatus) {
            window.location.reload();
        }
    };

    const pad = (value) => String(value).padStart(2, '0');

    if (hasCountdown) {
        const tick = () => {
            const remaining = Math.max(0, Math.floor((target.getTime() - Date.now()) / 1000));

            if (remaining <= 0) {
                countdown.textContent = 'Update due — applying…';

                if (bar) {
                    bar.style.width = '0%';
                }

                checkForUpdates(true);
                return;
            }

            countdown.textContent = `${pad(Math.floor(remaining / 3600))}:${pad(Math.floor((remaining % 3600) / 60))}:${pad(remaining % 60)}`;

            if (bar) {
                bar.style.width = `${Math.min(100, Math.max(0, (remaining / totalSeconds) * 100))}%`;
            }
        };

        tick();
        window.setInterval(tick, 1000);
    }

    if (trackingUrl) {
        window.setInterval(() => checkForUpdates(), 20000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                checkForUpdates();
            }
        });
        window.addEventListener('focus', () => checkForUpdates());
    }
}

function init() {
    initDrawers();
    initMenuToggles();
    initPasswordToggles();
    initConfirmForms();
    initFlash();
    initTrackingMethodToggle();
    initCityAutocomplete();
    initHomeMap();
    initTrackingMap();
    initCountdown();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
