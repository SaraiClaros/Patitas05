@extends('layouts.navigation')

@section('title', 'Mapa')

@section('content')
<style>
.hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between { 
    display: none !important; 
}

body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #fafafa;
  height: 100vh;
  overflow: hidden;
}

/* CONTENEDOR GENERAL */
.mapa-wrapper {
  display: flex;
  height: 95vh;
  width: 100%;
}

.mapa-container {
  width: 70%;
  height: 100%;
}

.info-panel {
  width: 30%;
  height: 100%;
  background: white;
  border-left: 1px solid #ddd;
  overflow-y: auto;
  padding: 20px;
  display: block;
}

/* Texto */
.info-title {
  font-size: 22px;
  font-weight: 700;
  color: #111;
  margin-bottom: 10px;
}

.info-text {
  color: #222;
  font-size: 15px;
  line-height: 1.6;
}

.info-text b {
  color: #000;
}

#map { width: 100%; height: 100%; }

/* CAMPO MANUAL */
#manualLocationBox {
  margin-top: 20px;
}

#manualLocationBox input {
  width: 90%;
  padding: 8px;
  border-radius: 8px;
  border: 1px solid #bbb;
}

#manualLocationBox button {
  margin-top: 5px;
  padding: 8px 12px;
  background: #3b82f6;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

/* Imagenes del panel */
.place-photo {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 10px;
}
</style>

<div class="mapa-wrapper">
  <div class="mapa-container"><div id="map"></div></div>

  <div id="infoPanel" class="info-panel">
      <div class="info-title">Buscando tu ubicación…</div>
      <div class="info-text">
          Permite el acceso al GPS o ingresa tu dirección manualmente.
      </div>

      <div id="manualLocationBox" style="display:none;">
          <input type="text" id="manualAddress" placeholder="Ejemplo: San Salvador, El Salvador">
          <button onclick="useManualLocation()">Usar dirección</button>
      </div>
  </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC9tPgcmkeC8IS3KY-agLTXnj03QoBMvzM&libraries=places&callback=initMap" async defer></script>

<script>
// ---------------------------
// VARIABLES
// ---------------------------
let map;
let userMarker;

// ---------------------------
// INICIAR MAPA
// ---------------------------
function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 13,
        center: { lat: 13.69, lng: -89.21 }
    });

    getUserLocation();
}

// ---------------------------
// OBTENER GPS
// ---------------------------
function getUserLocation() {
    if (!navigator.geolocation) {
        showManual();
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (pos) => {
            const userPos = {
                lat: pos.coords.latitude,
                lng: pos.coords.longitude
            };

            updatePanel(
                "Ubicación encontrada ✔",
                "Mostrando clínicas y refugios cercanos…"
            );

            placeUserMarker(userPos);
            searchNearby(userPos);
        },
        () => showManual()
    );
}

// ---------------------------
// MOSTRAR CAMPO MANUAL
// ---------------------------
function showManual() {
    document.getElementById("manualLocationBox").style.display = "block";
    updatePanel(
        "No se pudo acceder al GPS",
        "Ingresa tu dirección manualmente."
    );
}

// ---------------------------
// USAR DIRECCIÓN MANUAL
// ---------------------------
function useManualLocation() {
    let address = document.getElementById("manualAddress").value;
    if (!address) return;

    const geocoder = new google.maps.Geocoder();

    geocoder.geocode({ address }, (results, status) => {
        if (status !== "OK") {
            alert("Dirección no encontrada");
            return;
        }

        const userPos = results[0].geometry.location;

        updatePanel("Ubicación establecida ✔", "Buscando lugares cercanos…");

        placeUserMarker(userPos);
        searchNearby({ lat: userPos.lat(), lng: userPos.lng() });
    });
}

// ---------------------------
// MARCAR MI UBICACIÓN
// ---------------------------
function placeUserMarker(pos) {
    if (userMarker) userMarker.setMap(null);

    userMarker = new google.maps.Marker({
        map,
        position: pos,
        icon: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png",
        title: "Tu ubicación"
    });

    map.setCenter(pos);
}

// ---------------------------
// BUSCAR REFUGIOS / CLÍNICAS
// ---------------------------
function searchNearby(userPos) {
    const service = new google.maps.places.PlacesService(map);

    service.nearbySearch({
        location: userPos,
        radius: 20000,
        keyword: "animales clinica"
    }, (results, status) => {
        if (status !== google.maps.places.PlacesServiceStatus.OK) return;

        const ordered = results
            .map(r => ({
                ...r,
                distance: getDistance(
                    userPos.lat,
                    userPos.lng,
                    r.geometry.location.lat(),
                    r.geometry.location.lng()
                )
            }))
            .sort((a, b) => a.distance - b.distance);

        updatePanel(
            "Lugares encontrados",
            "Selecciona uno en el mapa para ver más información."
        );

        ordered.forEach(r => {
            const marker = new google.maps.Marker({
                map,
                position: r.geometry.location,
                title: r.name
            });

            marker.addListener("click", () => showPlaceInfo(r.place_id));
        });
    });
}

// ---------------------------
// MOSTRAR INFORMACIÓN REAL + FOTOS
// ---------------------------
function showPlaceInfo(placeId) {
    const panel = document.getElementById("infoPanel");
    const service = new google.maps.places.PlacesService(document.createElement("div"));

    service.getDetails({
        placeId,
        fields: [
            "name", "formatted_address", "formatted_phone_number",
            "rating", "opening_hours", "website", "photos"
        ]
    }, (place, status) => {
        if (status !== google.maps.places.PlacesServiceStatus.OK) return;

        // FOTO PRINCIPAL
        let photoHTML = "";
        if (place.photos && place.photos.length > 0) {
            const photoUrl = place.photos[0].getUrl({ maxWidth: 500, maxHeight: 300 });
            photoHTML = `<img src="${photoUrl}" class="place-photo">`;
        }

        panel.innerHTML = `
            <div class="info-title">${place.name}</div>
            ${photoHTML}

            <div class="info-text">
                <b>Dirección:</b> ${place.formatted_address || "No disponible"}<br><br>
                <b>Teléfono:</b> ${place.formatted_phone_number || "No disponible"}<br><br>
                <b>Rating:</b> ${place.rating || "No disponible"} ⭐<br><br>
                <b>Horario:</b><br>
                ${place.opening_hours ? place.opening_hours.weekday_text.join("<br>") : "No disponible"}<br><br>
                <b>Web:</b> ${place.website ? `<a href="${place.website}" target="_blank">Sitio web</a>` : "No disponible"}
            </div>
        `;
    });
}

// ---------------------------
// CALCULAR DISTANCIA
// ---------------------------
function getDistance(lat1, lon1, lat2, lon2) {
    const R = 6371;
    let dLat = (lat2 - lat1) * Math.PI / 180;
    let dLon = (lon2 - lon1) * Math.PI / 180;

    let a =
        Math.sin(dLat/2) ** 2 +
        Math.cos(lat1*Math.PI/180) *
        Math.cos(lat2*Math.PI/180) *
        Math.sin(dLon/2) ** 2;

    return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// ---------------------------
function updatePanel(title, text) {
    document.querySelector(".info-title").innerText = title;
    document.querySelector(".info-text").innerHTML = text;
}
</script>

@endsection
