import L from 'leaflet';

const NTB_BOUNDS = [[-9.2, 115.7], [-8.0, 119.3]];
const IMAGERY_URL = 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';
const HILLSHADE_URL = 'https://server.arcgisonline.com/ArcGIS/rest/services/Elevation/World_Hillshade/MapServer/tile/{z}/{y}/{x}';
const LABELS_URL = 'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}';
const MARKER_CATEGORIES = ['bendungan', 'embung', 'irigasi'];
const GEOCODER_ATTRIBUTION = 'Geocoding &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>';

function initializeSdaMap(container) {
    const frame = container.closest('.sda-map-frame');
    const loadingIndicator = frame.querySelector('.sda-map-loading');
    const notice = frame.querySelector('.sda-map-notice');

    if (typeof L === 'undefined') {
        loadingIndicator.classList.add('is-hidden');
        notice.textContent = 'Peta tidak dapat dimuat. Periksa koneksi lalu muat ulang halaman.';
        notice.hidden = false;

        return;
    }

    const latitudeInput = document.getElementById(container.dataset.latitudeInput);
    const longitudeInput = document.getElementById(container.dataset.longitudeInput);
    const labelButton = frame.querySelector('.sda-map-label-toggle');
    const resetButton = frame.querySelector('.sda-map-reset');
    const fullscreenButton = frame.querySelector('.sda-map-fullscreen');
    const markerCategory = MARKER_CATEGORIES.includes(container.dataset.category)
        ? container.dataset.category
        : 'irigasi';

    const map = L.map(container, {
        center: [-8.6, 117.5],
        zoom: 8,
        minZoom: 6,
        maxZoom: 18,
        zoomControl: false,
        preferCanvas: true,
        zoomSnap: 0.5,
    });

    map.createPane('imageryPane').style.zIndex = '200';
    map.createPane('hillshadePane').style.zIndex = '250';
    map.createPane('labelsPane').style.zIndex = '400';

    const imagery = L.tileLayer(IMAGERY_URL, {
        attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community',
        pane: 'imageryPane',
        maxZoom: 18,
        maxNativeZoom: 18,
        keepBuffer: 3,
        updateWhenIdle: true,
    }).addTo(map);

    L.tileLayer(HILLSHADE_URL, {
        attribution: 'Hillshade &copy; Esri',
        pane: 'hillshadePane',
        opacity: 0.3,
        maxZoom: 18,
        maxNativeZoom: 18,
        keepBuffer: 3,
        updateWhenIdle: true,
    }).addTo(map);

    const labels = L.tileLayer(LABELS_URL, {
        attribution: 'Labels &copy; Esri, HERE, Garmin, (c) OpenStreetMap contributors, and the GIS user community',
        pane: 'labelsPane',
        maxZoom: 18,
        maxNativeZoom: 18,
        keepBuffer: 3,
        updateWhenIdle: true,
    });

    L.control.zoom({ position: 'topleft' }).addTo(map);
    L.control.scale({ position: 'bottomleft', metric: true, imperial: false, maxWidth: 120 }).addTo(map);

    let marker = null;
    let focusRequest = 0;
    let desaDebounce = null;

    const hideLoading = function () {
        loadingIndicator.classList.add('is-hidden');
    };

    imagery.once('tileload', hideLoading);
    imagery.once('tileerror', function () {
        loadingIndicator.textContent = 'Citra peta belum dapat dimuat.';
        window.setTimeout(hideLoading, 5000);
    });
    window.setTimeout(hideLoading, 15000);

    const setNotice = function (message) {
        notice.textContent = message;
        notice.hidden = message === '';
    };

    const coordinatePopup = function (latitude, longitude) {
        const content = document.createElement('div');
        content.className = 'sda-map-popup';

        const title = document.createElement('strong');
        title.textContent = 'Lokasi terpilih';

        const detail = document.createElement('div');
        detail.textContent = `${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;

        content.append(title, detail);

        return content;
    };

    const setMarker = function (latitude, longitude) {
        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
            return;
        }

        latitudeInput.value = latitude.toFixed(6);
        longitudeInput.value = longitude.toFixed(6);

        if (!marker) {
            const icon = L.divIcon({
                className: 'sda-map-marker-shell',
                html: `<span class="sda-map-marker sda-map-marker--${markerCategory}"></span>`,
                iconSize: [32, 42],
                iconAnchor: [16, 40],
                popupAnchor: [0, -38],
            });

            marker = L.marker([latitude, longitude], { icon, draggable: true }).addTo(map);
            marker.on('dragend', function (event) {
                const position = event.target.getLatLng();
                setMarker(position.lat, position.lng);
            });
        } else {
            marker.setLatLng([latitude, longitude]);
        }

        marker.bindPopup(coordinatePopup(latitude, longitude));
    };

    const selectedFields = function (selector) {
        return selector ? Array.from(document.querySelectorAll(selector)) : [];
    };

    const selectedValue = function (field) {
        if (field instanceof HTMLSelectElement) {
            return field.selectedOptions[0]?.dataset.kabupaten || field.value;
        }

        return field.value;
    };

    const countyQuery = function (county) {
        const name = county.trim();
        const qualifiedName = /^(kabupaten|kota)\s/i.test(name) ? name : `Kabupaten ${name}`;

        return `${qualifiedName}, Nusa Tenggara Barat, Indonesia`;
    };

    const locationQueries = function (level, village, district, county) {
        const queries = [];
        const countyLocation = county ? countyQuery(county) : '';

        if (level === 'desa' && village && countyLocation) {
            queries.push({
                query: district
                    ? `${village}, Kecamatan ${district}, ${countyLocation}`
                    : `${village}, ${countyLocation}`,
                zoom: 16,
            });
        }

        if ((level === 'desa' || level === 'kecamatan') && district && countyLocation) {
            queries.push({
                query: `Kecamatan ${district}, ${countyLocation}`,
                zoom: 13,
            });
        }

        if (countyLocation) {
            queries.push({ query: countyLocation, zoom: 11 });
        }

        return queries;
    };

    const geocode = async function (query) {
        const url = new URL(container.dataset.geocodeUrl, window.location.origin);
        url.searchParams.set('query', query);

        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            return { unavailable: true };
        }

        const result = await response.json();

        return { coordinates: result.coordinates ?? null };
    };

    const focusLocation = async function (queries) {
        if (queries.length === 0) {
            return;
        }

        const requestId = ++focusRequest;
        setNotice('');

        for (const candidate of queries) {
            let result;

            try {
                result = await geocode(candidate.query);
            } catch {
                result = { unavailable: true };
            }

            if (requestId !== focusRequest) {
                return;
            }

            if (result.unavailable) {
                setNotice('Pencarian lokasi sementara tidak tersedia.');

                return;
            }

            if (result.coordinates) {
                map.attributionControl.addAttribution(GEOCODER_ATTRIBUTION);
                map.flyTo(
                    [result.coordinates.latitude, result.coordinates.longitude],
                    candidate.zoom,
                    { duration: 1.1 },
                );

                return;
            }
        }

        setNotice('Lokasi wilayah tidak ditemukan. Peta tetap berada pada lokasi sebelumnya.');
    };

    const kabupatenSelector = container.dataset.kabupatenSelector;
    const kecamatanSelector = container.dataset.kecamatanSelector;
    const desaInput = container.dataset.desaInput
        ? document.querySelector(container.dataset.desaInput)
        : null;

    selectedFields(kabupatenSelector).forEach(function (field) {
        field.addEventListener('change', function () {
            if (field instanceof HTMLInputElement && !field.checked) {
                return;
            }

            const county = selectedValue(field);

            if (county) {
                focusLocation(locationQueries('kabupaten', '', '', county));
            }
        });
    });

    selectedFields(kecamatanSelector).forEach(function (field) {
        field.addEventListener('change', function () {
            if (field instanceof HTMLInputElement && !field.checked) {
                return;
            }

            const district = field.value;
            const county = field.dataset.kabupaten
                || selectedFields(kabupatenSelector).map(selectedValue).find(Boolean)
                || '';

            if (district && county) {
                focusLocation(locationQueries('kecamatan', '', district, county));
            }
        });
    });

    if (desaInput instanceof HTMLInputElement) {
        desaInput.addEventListener('input', function () {
            window.clearTimeout(desaDebounce);
            const village = desaInput.value.trim();

            if (!village) {
                return;
            }

            desaDebounce = window.setTimeout(function () {
                const district = selectedFields(kecamatanSelector)
                    .map(function (field) {
                        if (field instanceof HTMLInputElement && !field.checked) {
                            return '';
                        }

                        return field.value;
                    })
                    .find(Boolean) || '';
                const county = selectedFields(kabupatenSelector)
                    .filter(function (field) {
                        return !(field instanceof HTMLInputElement) || field.checked;
                    })
                    .map(selectedValue)
                    .find(Boolean) || '';

                focusLocation(locationQueries('desa', village, district, county));
            }, 900);
        });
    }

    labelButton.addEventListener('click', function () {
        if (map.hasLayer(labels)) {
            map.removeLayer(labels);
            labelButton.setAttribute('aria-pressed', 'false');
        } else {
            labels.addTo(map);
            labelButton.setAttribute('aria-pressed', 'true');
        }
    });

    resetButton.addEventListener('click', function () {
        focusRequest += 1;
        window.clearTimeout(desaDebounce);
        setNotice('');
        map.fitBounds(NTB_BOUNDS, { padding: [24, 24], animate: true });
    });

    fullscreenButton.addEventListener('click', async function () {
        try {
            if (document.fullscreenElement === frame) {
                await document.exitFullscreen();
            } else if (frame.requestFullscreen) {
                await frame.requestFullscreen();
            }
        } catch {
            setNotice('Mode layar penuh tidak tersedia pada peramban ini.');
        }

        window.setTimeout(function () {
            map.invalidateSize();
        }, 120);
    });

    frame.addEventListener('fullscreenchange', function () {
        const isFullscreen = document.fullscreenElement === frame;
        fullscreenButton.setAttribute('aria-pressed', String(isFullscreen));
        window.setTimeout(function () {
            map.invalidateSize();
        }, 120);
    });

    map.on('click', function (event) {
        setMarker(event.latlng.lat, event.latlng.lng);
    });

    const savedLatitude = Number.parseFloat(latitudeInput.value);
    const savedLongitude = Number.parseFloat(longitudeInput.value);

    if (Number.isFinite(savedLatitude) && Number.isFinite(savedLongitude)) {
        setMarker(savedLatitude, savedLongitude);
        map.setView([savedLatitude, savedLongitude], 13);
    } else {
        map.fitBounds(NTB_BOUNDS, { padding: [24, 24] });

        const county = selectedFields(kabupatenSelector)
            .filter(function (field) {
                return !(field instanceof HTMLInputElement) || field.checked;
            })
            .map(selectedValue)
            .find(Boolean) || '';
        const district = selectedFields(kecamatanSelector)
            .filter(function (field) {
                return !(field instanceof HTMLInputElement) || field.checked;
            })
            .map(function (field) {
                return field.value;
            })
            .find(Boolean) || '';
        const village = desaInput instanceof HTMLInputElement ? desaInput.value.trim() : '';

        if (village) {
            focusLocation(locationQueries('desa', village, district, county));
        } else if (district && county) {
            focusLocation(locationQueries('kecamatan', '', district, county));
        } else if (county) {
            focusLocation(locationQueries('kabupaten', '', '', county));
        }
    }

    window.setTimeout(function () {
        map.invalidateSize();
    }, 100);
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-sda-map]').forEach(initializeSdaMap);
});
