# Tomas Oppus GIS GeoJSON datasets

All datasets in this folder use GeoJSON (RFC 7946 style) with WGS 84 / CRS84 coordinates in [longitude, latitude] order. Coverage is intended for Tomas Oppus, Southern Leyte, Philippines.

## Files

| File | Layer | Features | Source |
|---|---|---:|---|
| barangay_boundaries.geojson | Barangay boundaries | 29 | Existing Tomas Oppus barangay boundary dataset; see feature attributes for source metadata |
| roads.geojson | Roads | 78 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| hospitals_rhu.geojson | Hospitals / RHU / clinics | 1 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| evacuation_centers.geojson | Evacuation / assembly points | 1 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| fire_stations.geojson | Fire stations | 0 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| police_stations.geojson | Police stations | 0 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| schools.geojson | Schools | 16 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| buildings.geojson | Buildings | 1,843 | OpenStreetMap (ODbL), snapshot 2026-06-01 |
| flood_hazard.geojson | Flood susceptibility | 58 | Mines and Geosciences Bureau (MGB), detailed flood susceptibility FeatureServer |
| landslide_hazard.geojson | Rain-induced landslide susceptibility | 205 | Mines and Geosciences Bureau (MGB), detailed rain-induced landslide susceptibility FeatureServer |

## Source links

- Barangay boundary source file: https://github.com/janejane2003/mdrrmo-api/blob/main/public/gis/tomas_oppus_brgys.geojson
- OpenStreetMap: https://www.openstreetmap.org/copyright
- MGB flood layer: https://controlmap.mgb.gov.ph/arcgis/rest/services/GeospatialDataInventory/GDI_Detailed_Flood_Susceptibility/FeatureServer/0
- MGB rain-induced landslide layer: https://controlmap.mgb.gov.ph/arcgis/rest/services/GeospatialDataInventory/GDI_Detailed_Rain_induced_Landslide_Susceptibility/FeatureServer/0

## Important limitations

- OSM is community-mapped. Zero features for a category means none were found in this extract; it does **not** prove that no facility exists. Confirm hospitals/RHU, evacuation centers, fire stations, and police stations with Tomas Oppus LGU/MDRRMO before operational use.
- The OSM extract was filtered against the available barangay polygons. Roads were retained where at least one vertex falls inside a barangay; building polygons are closed OSM building ways whose center falls inside.
- MGB layers are susceptibility maps, not live hazard conditions. The exported hazard features were selected from a municipality-area bounding envelope and retained when their centroid or at least one vertex falls inside a barangay. They were generalized to reduce file size and are not exact clipped boundary geometries.
- Validate positional accuracy, map scale, source dates, and LGU-approved facility locations before using these layers for emergency dispatch or life-safety decisions.
- OSM data is available under the Open Database License (ODbL); retain attribution and comply with its share-alike requirements where applicable.
