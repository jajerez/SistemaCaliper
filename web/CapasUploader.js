// Configuración y manejo de carga de archivos geoespaciales
class GeoFileUploader {
    constructor(map, options = {}) {
        this.map = map;
        this.options = {
            uploadUrl: '/SistemaCaliper/upload/upload.php',
            maxFileSize: 1024,
            allowedFormats: ['.geojson', '.gpx', '.kml'],
            styles: {
                color: 'red',
                opacity: 0.8,
                fillOpacity: 0.4,
                weight: 2,
                clickable: false
            },
            ...options
        };
        this.init();
    }

    init() {
        L.Control.FileLayerLoad.LABEL = '<img class="icon" src="folder.png" alt="file icon"/>';
        
        this.control = L.Control.fileLayerLoad({
            layer: L.geoJson,
            layerOptions: {
                style: this.options.styles,
                pointToLayer: (data, latlng) => {
                    return L.circleMarker(latlng, {
                        style: this.options.styles
                    });
                }
            },
            addToMap: true,
            fileSizeLimit: this.options.maxFileSize,
            formats: this.options.allowedFormats
        }).addTo(this.map);

        this.setupEventListeners();
    }

    setupEventListeners() {
        this.control.loader.on('data:loaded', async (event) => {
            try {
                // Obtener el GeoJSON de la capa
                const geoJsonContent = event.layer.toGeoJSON();
                
                // Agregar al control de capas
                if (window.layerControl) {
                    window.layerControl.addOverlay(event.layer, event.filename);
                }

                // Guardar como GeoJSON en el servidor
                await this.saveFileToServer(geoJsonContent, event.filename);

            } catch (error) {
                console.error('Error al procesar el archivo:', error);
                alert('Error al procesar el archivo: ' + error.message);
            }
        });

        this.control.loader.on('data:error', (error) => {
            console.error('Error al cargar el archivo:', error);
            alert(error.error.message);
        });
    }

    async saveFileToServer(geoJsonContent, originalFilename) {
        try {
            // Crear nuevo nombre con extensión .geojson
            const newFilename = originalFilename.split('.')[0] + '.geojson';
            
            // Asegurarse de que el GeoJSON tenga la estructura correcta
            const validGeoJson = this.validateGeoJSON(geoJsonContent);
            
            const formData = new FormData();
            formData.append('file', new Blob(
                [JSON.stringify(validGeoJson, null, 2)], 
                { type: 'application/geo+json' }
            ), newFilename);
            
            const response = await fetch(this.options.uploadUrl, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error('Error al guardar el archivo en el servidor');
            }

            const result = await response.json();
            if (result.success) {
                console.log('Archivo guardado exitosamente:', result.filepath);
            } else {
                throw new Error(result.error || 'Error desconocido al guardar el archivo');
            }

        } catch (error) {
            console.error('Error al guardar el archivo:', error);
            throw error;
        }
    }

    validateGeoJSON(geoJson) {
        // Si ya es un objeto GeoJSON válido, lo devolvemos tal cual
        if (geoJson.type === 'FeatureCollection' && Array.isArray(geoJson.features)) {
            return geoJson;
        }

        // Si es un Feature individual, lo envolvemos en una FeatureCollection
        if (geoJson.type === 'Feature') {
            return {
                type: 'FeatureCollection',
                features: [geoJson]
            };
        }

        // Si es una geometría individual, la convertimos en un Feature
        if (['Point', 'LineString', 'Polygon', 'MultiPoint', 'MultiLineString', 'MultiPolygon'].includes(geoJson.type)) {
            return {
                type: 'FeatureCollection',
                features: [{
                    type: 'Feature',
                    geometry: geoJson,
                    properties: {}
                }]
            };
        }

        // Si es un array de features, lo envolvemos en una FeatureCollection
        if (Array.isArray(geoJson)) {
            return {
                type: 'FeatureCollection',
                features: geoJson
            };
        }

        throw new Error('Formato GeoJSON no válido');
    }
}