const form = document.getElementById('laporanForm');
const namaCoffeeShopInput = document.getElementById('namaCoffeeShop');
const lokasiButton = document.getElementById('lokasiButton');
const lokasiPesan = document.getElementById('lokasiPesan');
const latitudeInput = document.getElementById('latitude');
const longitudeInput = document.getElementById('longitude');
const kirimButton = document.getElementById('kirimButton');
const googleMapsLinkInput = document.getElementById('googleMapsLink');
const googleMapsButton = document.getElementById('googleMapsButton');
const googleMapsPesan = document.getElementById('googleMapsPesan');
let resolvingGoogleMapsLink = false;

function updateLocationButtonStyle() {
  lokasiButton.classList.toggle('location-ready', namaCoffeeShopInput.value.trim().length > 0);
}

function parseCoordinatePair(value) {
  const match = value.match(/(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)/);
  if (!match) return null;

  const latitude = Number(match[1]);
  const longitude = Number(match[2]);
  if (latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
    return { error: 'Koordinat pada tautan berada di luar rentang yang valid.' };
  }
  return { latitude, longitude };
}

function coordinatesFromGoogleMapsLink(value) {
  const directPair = value.match(/^\s*(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)\s*$/);
  if (directPair) return parseCoordinatePair(value);

  let url;
  try {
    url = new URL(value);
  } catch {
    return { error: 'Masukkan tautan Google Maps lengkap atau pasangan latitude, longitude.' };
  }

  const host = url.hostname.toLowerCase();
  const isGoogleMapsHost =
    host === 'maps.app.goo.gl' ||
    host === 'goo.gl' ||
    /^(?:[a-z0-9-]+\.)*google\.(?:com|[a-z]{2,3}\.[a-z]{2}|[a-z]{2})$/i.test(host);
  if (!isGoogleMapsHost) {
    return { error: 'Tautan harus berasal dari Google Maps.' };
  }
  if (host === 'maps.app.goo.gl' || host === 'goo.gl') {
    return { resolveUrl: url.href };
  }

  const atCoordinates = url.href.match(/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/);
  const dataCoordinates = url.href.match(/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/);
  const coordinateSources = [
    dataCoordinates && `${dataCoordinates[1]},${dataCoordinates[2]}`,
    url.searchParams.get('query'),
    url.searchParams.get('q'),
    url.searchParams.get('destination'),
    url.searchParams.get('ll'),
    url.searchParams.get('center'),
    atCoordinates && `${atCoordinates[1]},${atCoordinates[2]}`
  ].filter(Boolean);

  for (const source of coordinateSources) {
    const coordinates = parseCoordinatePair(source);
    if (coordinates) return coordinates;
  }
  return { error: 'Koordinat tidak ditemukan. Pastikan link Maps memuat @latitude,longitude.' };
}

async function fillCoordinatesFromLink() {
  if (resolvingGoogleMapsLink) return;
  let result = coordinatesFromGoogleMapsLink(googleMapsLinkInput.value.trim());
  if (result.resolveUrl) {
    resolvingGoogleMapsLink = true;
    googleMapsButton.disabled = true;
    googleMapsPesan.textContent = 'Membaca tautan Google Maps...';
    try {
      const request = new FormData();
      request.append('url', result.resolveUrl);
      const response = await fetch('resolve_google_maps.php', {
        method: 'POST',
        body: request,
        headers: { Accept: 'application/json' }
      });
      const resolved = await response.json();
      if (!response.ok || !resolved.success) {
        throw new Error(resolved.message || 'Tautan Google Maps gagal dibaca.');
      }
      result = { latitude: resolved.latitude, longitude: resolved.longitude };
    } catch (error) {
      googleMapsPesan.textContent = error.message;
      return;
    } finally {
      resolvingGoogleMapsLink = false;
      googleMapsButton.disabled = false;
    }
  }

  if (result.error) {
    googleMapsPesan.textContent = result.error;
    return;
  }

  latitudeInput.value = String(result.latitude);
  longitudeInput.value = String(result.longitude);
  form.classList.remove('was-validated');
  googleMapsPesan.textContent =
    `Koordinat terisi: ${result.latitude.toFixed(6)}, ${result.longitude.toFixed(6)}`;
}

namaCoffeeShopInput.addEventListener('input', updateLocationButtonStyle);
googleMapsButton.addEventListener('click', fillCoordinatesFromLink);
googleMapsLinkInput.addEventListener('change', fillCoordinatesFromLink);
googleMapsLinkInput.addEventListener('paste', () => setTimeout(fillCoordinatesFromLink, 0));
latitudeInput.addEventListener('input', () => { googleMapsPesan.textContent = ''; });
longitudeInput.addEventListener('input', () => { googleMapsPesan.textContent = ''; });
updateLocationButtonStyle();

lokasiButton.addEventListener('click', () => {
  lokasiPesan.textContent = '';
  googleMapsPesan.textContent = '';

  if (!navigator.geolocation) {
    lokasiPesan.textContent = 'Browser tidak mendukung geolocation.';
    return;
  }

  lokasiButton.disabled = true;
  lokasiPesan.textContent = 'Mengambil lokasi...';
  navigator.geolocation.getCurrentPosition(
    (position) => {
      const latitude = position.coords.latitude;
      const longitude = position.coords.longitude;
      latitudeInput.value = String(latitude);
      longitudeInput.value = String(longitude);
      form.classList.remove('was-validated');
      lokasiPesan.textContent =
        `Lokasi didapat: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;
      lokasiButton.disabled = false;
    },
    (error) => {
      let message = 'Lokasi tidak dapat diperoleh.';
      if (error.code === error.PERMISSION_DENIED) {
        message = 'Izin lokasi ditolak. Aktifkan lokasi pada pengaturan browser.';
      } else if (error.code === error.POSITION_UNAVAILABLE) {
        message = 'Lokasi tidak tersedia. Periksa GPS atau koneksi perangkat.';
      } else if (error.code === error.TIMEOUT) {
        message = 'Permintaan lokasi waktu habis. Coba lagi.';
      }
      lokasiPesan.textContent = message;
      lokasiButton.disabled = false;
    },
    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
  );
});

form.addEventListener('submit', async (event) => {
  event.preventDefault();

  if (!form.checkValidity()) {
    form.classList.add('was-validated');
    return;
  }
  if (!latitudeInput.value || !longitudeInput.value) {
    lokasiPesan.textContent = 'Ambil koordinat lokasi sebelum mengirim laporan.';
    return;
  }

  kirimButton.disabled = true;
  const data = new FormData(form);
  try {
    const response = await fetch('simpan_laporan.php', {
      method: 'POST',
      body: data,
      headers: { 'Accept': 'application/json' }
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Laporan gagal dikirim.');
    }

    form.reset();
    form.classList.remove('was-validated');
    updateLocationButtonStyle();
    latitudeInput.value = '';
    longitudeInput.value = '';
    lokasiPesan.textContent = '';
    const modalElement = document.getElementById('laporanModal');
    bootstrap.Modal.getInstance(modalElement)?.hide();
    const toast = document.createElement('div');
    toast.className = 'alert alert-success position-fixed bottom-0 start-50 translate-middle-x m-3';
    toast.textContent = 'Laporan berhasil dikirim.';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
  } catch (error) {
    lokasiPesan.textContent = error.message;
  } finally {
    kirimButton.disabled = false;
  }
});
