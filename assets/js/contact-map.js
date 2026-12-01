(function () {
 'use strict';
 window.stayoraCreateLocationMap = function (element, options) {
  if (!window.L || element._leaflet_id) return function () {};
  const lat = Number(options.latitude), lng = Number(options.longitude);
  const popup = document.createElement('div'); popup.className = 'stayora-map-popup';
  const name = document.createElement('strong'); name.textContent = options.locationName;
  const link = document.createElement('a');link.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(lat + ',' + lng);
  link.target = '_blank'; link.rel = 'noopener noreferrer'; link.textContent = options.buttonText; link.className = 'stayora-map-button';popup.append(name, link);
  const map = L.map(element,{scrollWheelZoom:false}).setView([lat,lng],15);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'}).addTo(map);
  const marker = L.marker([lat,lng],{icon:L.divIcon({className:'stayora-map-marker',html:'<span class="stayora-map-pin" aria-hidden="true"></span>',iconSize:[44,52],iconAnchor:[22,48],popupAnchor:[0,-48]}),title:options.locationName,alt:options.locationName,keyboard:true}).addTo(map);
  marker.bindPopup(popup);marker.on('popupopen',function(){link.focus();});
  map.on('popupclose',function(){const pin=marker.getElement();if(pin)pin.focus();});
  const observer=window.ResizeObserver?new ResizeObserver(function(){map.invalidateSize();}):null;
  if(observer)observer.observe(element);
  return function(){if(observer)observer.disconnect();map.remove();};
 };
 function init() {
  document.querySelectorAll('.wp-block-stayora-location-map .stayora-leaflet-map, .stayora-room-location-map .stayora-leaflet-map').forEach(function(element){
   const d=element.dataset;
   window.stayoraCreateLocationMap(element,{latitude:d.latitude,longitude:d.longitude,locationName:d.locationName,buttonText:d.buttonText});
   const fallback=element.parentNode.querySelector('.stayora-map-fallback');if(fallback)fallback.hidden=true;
  });
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
