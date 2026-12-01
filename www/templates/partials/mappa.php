<?php // Riceve $punti: array di [lat, lng, titolo, url] ?>
<div id="mappa" class="mappa" data-punti="<?= $this->e(json_encode($punti, JSON_UNESCAPED_UNICODE)) ?>"></div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= $this->url('/js/mappa.js') ?>"></script>
