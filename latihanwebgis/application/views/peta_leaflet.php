<h1> Muhammad Sanul Akbar NIM.11210930000104 </h1>
<div class="content">
    <div id="map" style="width: 100%; height: 530px; color:black;"></div>
</div>
<script>
    var prov = new L.LayerGroup();
    var sungai = new L.LayerGroup();
    var provin = new L.LayerGroup();
    var vapestore = new L.LayerGroup();
    var tangerangwil = new L.LayerGroup();

    var map = L.map('map', {
        center: [-1.7912604466772375, 116.42311966554416],
        zoom: 5,
        zoomControl: false,
        layers:[]
    });

    var GoogleSatelliteHybrid= L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        maxZoom: 22,
        attribution: 'Latihan Web GIS'
    }).addTo(map);

    var Esri_WorldStreetMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
	    attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
    });

    var GoogleMaps = new L.TileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { 
        opacity: 1.0, 
        attribution: 'Latihan Web GIS'
    });

    var GoogleRoads = new L.TileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}',{
        opacity: 1.0,
        attribution: 'Latihan Web GIS'
    })

    var baseLayers = {
        'Google Satellite Hybrid': GoogleSatelliteHybrid,
        'Esri World StreetMap': Esri_WorldStreetMap,
        'Google Maps': GoogleMaps,
        'Google Roads': GoogleRoads,
    };

    var groupedOverlays = {
        "Peta Dasar":{
            'Ibu Kota Provinsi' :prov,
            'Wilayah Provinsi': provin,
            'Vape Store' : vapestore,
            'Batasan Wilayah Tangerang' : tangerangwil,
        },
    };

    L.control.groupedLayers(baseLayers, groupedOverlays).addTo(map);

    var osmUrl='https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';
    var osmAttrib='Map data &copy; OpenStreetMap contributors';
    var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 13, attribution: osmAttrib });
    var rect1 = {color: "#ff1100", weight: 3};
    var rect2 = {color: "#0000AA", weight: 1, opacity:0, fillOpacity:0};
    var miniMap = new L.Control.MiniMap(osm2, {
        toggleDisplay: true, 
        position : "bottomright",
        aimingRectOptions : rect1, 
        shadowRectOptions: rect2
    }).addTo(map);

    L.Control.geocoder({position :"topleft", collapsed:true}).addTo(map);

    /* GPS enabled geolocation control set to follow the user's location */
    var locateControl = L.control.locate({
        position: "topleft",
        drawCircle: true,
        follow: true,
        setView: true,
        keepCurrentZoomLevel: true,
        markerStyle: {
            weight: 1,
            opacity: 0.8,
            fillOpacity: 0.8
        },
        circleStyle: {
            weight: 1,
            clickable: false
        },
        icon: "fa fa-location-arrow",
        metric: false,
        strings: {
            title: "My location",
            popup: "You are within {distance} {unit} from this point",
            outsideMapBoundsMsg: "You seem located outside the boundaries of the map"
        },
        locateOptions: {
            maxZoom: 18,
            watch: true,
            enableHighAccuracy: true,
            maximumAge: 10000,
            timeout: 10000
        }
    }).addTo(map);

    var zoom_bar = new L.Control.ZoomBar({position: 'topleft'}).addTo(map);
    
    L.control.coordinates({
        position:"bottomleft",
        decimals:2,
        decimalSeperator:",",
        labelTemplateLat:"Latitude: {y}",
        labelTemplateLng:"Longitude: {x}"
    }).addTo(map);
    /* scala */
    L.control.scale({metric: true, position: "bottomleft"}).addTo(map);

    var north = L.control({position: "bottomleft"});
    north.onAdd = function(map) {
        var div = L.DomUtil.create("div", "info legend");
        div.innerHTML = '<img src="<?=base_url()?>assets/arah-mata-angin.png"style=width:150px;>';
        return div; 
    }
    north.addTo(map);

    $.getJSON("<?=base_url()?>assets/provinsi.geojson",function(data){
        var ratIcon = L.icon({
            iconUrl: '<?=base_url()?>assets/1-Marker.png',
            iconSize: [10,20]
        });
        L.geoJson(data,{
            pointToLayer: function(feature,latlng){
                var marker = L.marker(latlng,{icon: ratIcon});
                marker.bindPopup(feature.properties.CITY_NAME);
                return marker;
            }
        }).addTo(prov);
    });

    $.getJSON("<?=base_url()?>assets/rsu.geojson",function(data){
        var ratIcon = L.icon({
            iconUrl: '<?=base_url()?>assets/2-Marker.png',
            iconSize: [5,10]
        });
        L.geoJson(data,{
            pointToLayer: function(feature,latlng){
                var marker = L.marker(latlng,{icon: ratIcon});
                marker.bindPopup(feature.properties.NAMOBJ);
                return marker;
            }
        }).addTo(faskes);
    });

    $.getJSON("<?=base_url()?>assets/poliklinik.geojson",function(data){
        var ratIcon = L.icon({
            iconUrl: '<?=base_url()?>assets/3-Marker.png',
            iconSize: [5,10]
        });
        L.geoJson(data,{
            pointToLayer: function(feature,latlng){
                var marker = L.marker(latlng,{icon: ratIcon});
                marker.bindPopup(feature.properties.NAMOBJ);
                return marker;
            }
        }).addTo(faskes);
    });

    $.getJSON("<?=base_url()?>assets/puskesmas.geojson",function(data){
        var ratIcon = L.icon({
            iconUrl: '<?=base_url()?>assets/4-Marker.png',
            iconSize: [5,10]
        });
        L.geoJson(data,{
            pointToLayer: function(feature,latlng){
                var marker = L.marker(latlng,{icon: ratIcon});
                marker.bindPopup(feature.properties.NAMOBJ);
                return marker;
            }
        }).addTo(faskes);
    });

    $.getJSON("<?=base_url()?>/assets/provinsi_poligon.geojson", function(kode){
        L.geoJson(kode, {
            style: function(feature){
                var fillColor,
                    kode = feature.properties.kode;
                if (kode > 34) fillColor = "#7fcdbb";
                else if (kode > 33) fillColor = "#edf8b1";
                else if (kode > 32) fillColor = "#fc9272";
                else if (kode > 31) fillColor = "#fee391";
                else if (kode > 30) fillColor = "#d0d1e6";
                else if (kode > 29) fillColor = "#0570b0";
                else if (kode > 28) fillColor = "#74c476";
                else if (kode > 27) fillColor = "#d73027";
                else if (kode > 26) fillColor = "#f46d43";
                else if (kode > 25) fillColor = "#4575b4";
                else if (kode > 24) fillColor = "#66c2a5";
                else if (kode > 23) fillColor = "#3288bd";
                else if (kode > 22) fillColor = "#abdda4";
                else if (kode > 21) fillColor = "#006837";
                else if (kode > 20) fillColor = "#fec44f";
                else if (kode > 19) fillColor = "#c2e699";
                else if (kode > 18) fillColor = "#fee0d2";
                else if (kode > 17) fillColor = "#756bb1";
                else if (kode > 16) fillColor = "#8c510a";
                else if (kode > 15) fillColor = "#01665e";
                else if (kode > 14) fillColor = "#e41a1c";
                else if (kode > 13) fillColor = "#636363";
                else if (kode > 12) fillColor = "#762a83";
                else if (kode > 11) fillColor = "#1b7837";
                else if (kode > 10) fillColor = "#d53e4f";
                else if (kode > 9) fillColor = "#67001f";
                else if (kode > 8) fillColor = "#c994c7";
                else if (kode > 7) fillColor = "#fdbb84";
                else if (kode > 6) fillColor = "#dd1c77";
                else if (kode > 5) fillColor = "#3182bd";
                else if (kode > 4) fillColor = "#f03b20";
                else if (kode > 3) fillColor = "#31a354";
                else if (kode > 2) fillColor = "#78c679";
                else if (kode > 1) fillColor = "#c2e699";
                else if (kode > 0) fillColor = "#ffffcc";
                else fillColor = "#f7f7f7"; // no data
                return { color: "#999", weight: 1, fillColor: fillColor, fillOpacity: 0.6 };
            },
            onEachFeature: function(feature, layer){
                layer.bindPopup(feature.properties.PROV);
            }
        }).addTo(provin);
    });

    $.getJSON("<?= base_url() ?>assets/vapestore.geojson", function (data) {
        var ratIcon = L.icon({
            iconUrl: '<?= base_url() ?>assets/vapelogo.png',
            iconSize: [20, 35]
        });

        L.geoJson(data, {
            pointToLayer: function (feature, latlng) {
                var marker = L.marker(latlng, { icon: ratIcon });

                // Periksa apakah properti ada dan tidak kosong
                if (feature.properties) {
                    let popupContent = `
                    <div style="
                        font-family: Arial, sans-serif; 
                        font-size: 14px; 
                        color: #333; 
                        line-height: 1.6; 
                        max-width: 300px; 
                        padding: 15px; 
                        border-radius: 8px; 
                        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); 
                        background-color: #fff;">
                `;

                    // Menambahkan Kode Vapestore
                    if (feature.properties.Nama_Cafe) {
                        popupContent += `
                        <h3 style="
                            font-size: 18px; 
                            margin: 0; 
                            margin-bottom: 10px; 
                            color: #007BFF; 
                            display: flex; 
                            align-items: center;">
                            <i class="fas fa-store" style="margin-right: 8px;"></i>
                            ${feature.properties.Nama_Cafe}
                        </h3>
                        `;
                    }

                    // Menambahkan Alamat Jalan
                    if (feature.properties.Jalan) {
                        popupContent += `
                        <p style="
                            margin: 0; 
                            margin-bottom: 8px;">
                            <strong>Jalan:</strong> ${feature.properties.Jalan}
                        </p>
                    `;
                    }

                    // Menambahkan Alamat Vapestore (Nama Kelurahan)
                    if (feature.properties.Kelurahan) {
                        popupContent += `
                        <p style="
                            margin: 0; 
                            margin-bottom: 8px;">
                            <strong>Kelurahan:</strong> ${feature.properties.Kelurahan}
                        </p>
                    `;
                    }

                    // Menambahkan Alamat Vapestore (Nama Kecamatan)
                    if (feature.properties.Kecamatan) {
                        popupContent += `
                        <p style="
                            margin: 0; 
                            margin-bottom: 8px;">
                            <strong>Kecamatan:</strong> ${feature.properties.Kecamatan}
                        </p>
                    `;
                    }

                    // Menambahkan Alamat Vapestore (Nama Kota)
                    if (feature.properties.Kota) {
                        popupContent += `
                        <p style="
                            margin: 0; 
                            margin-bottom: 8px;">
                            <strong>Kota:</strong> ${feature.properties.Kota}
                        </p>
                    `;
                    }

                    // Menambahkan Foto Vapestore
                    if (feature.properties.Gambar) {
                        let imagePath = "<?= base_url() ?>assets/Gambar_Vapestore/" + feature.properties.Gambar;
                        popupContent += `
                        <div style="margin-top: 15px; text-align: center;">
                            <img src="${imagePath}" alt="Foto Vapestore" 
                                style="
                                    width: 75%; 
                                    max-width: 100px; 
                                    height: auto; 
                                    border-radius: 5px; 
                                    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
                        </div>
                    `;
                    } else {
                        popupContent += `
                        <p style="
                            margin-top: 15px; 
                            text-align: center; 
                            font-style: italic; 
                            color: #888;">
                            Foto Vapestore tidak tersedia.
                        </p>
                    `;
                    }

                    popupContent += "</div>"; // Menutup div

                    marker.bindPopup(popupContent);
                } else {
                    marker.bindPopup("<div style='font-family: Arial, sans-serif; font-size: 14px; color: #444;'>Data Vapestore tidak tersedia.</div>");
                }
                return marker;
            }
        }).addTo(vapestore);
    });
    
    $.getJSON("<?=base_url()?>/assets/tangerangwil.geojson", function(kode) {
        L.geoJson(kode, {
            style: function(feature) {
                var kodeValue = feature.properties.kode; // Ambil nilai kode
                var fillColor;

            // Periksa nilai kode dan tetapkan warna acak
                if (kodeValue >= 1 && kodeValue <= 105) {
                    fillColor = getRandomColor(); // Warna acak untuk kode 1–34
                } else {
                    fillColor = "#cccccc"; // Warna default jika kode di luar rentang
                }

                return {
                    fillColor: fillColor,
                    fillOpacity: 0.7, // Opasitas warna
                    weight: 1,        // Ketebalan garis
                    color: '#000'     // Warna garis border
            };
            }
        }).addTo(tangerangwil);
    });

// Fungsi untuk menghasilkan warna acak
function getRandomColor() {
        var letters = '0123456789ABCDEF';
        var color = '#';
        for (var i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

</script>
