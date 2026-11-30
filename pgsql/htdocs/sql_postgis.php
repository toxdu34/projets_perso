<?php

$sql = $_GET["sql"];

$conn = pg_connect("dbname='webmapping' user='postgres' password='postgres' host='localhost' port=5433");
if ($conn) {	
	# Build GeoJSON feature collection array
$geojson = array(
   'type'      => 'FeatureCollection',
   'features'  => array()
);

$req = pg_query($sql);

# Loop through rows to build feature arrays
while ($row = pg_fetch_assoc($req)) {
    $properties = $row;
	# Remove geojson and geometry fields from properties
    unset($properties['geom']);	
	unset($properties['geojson']);	
    $feature = array(
         'type' => 'Feature',
         'geometry' => json_decode($row['geojson'], true),
         'properties' => $properties
    );
    # Add feature arrays to feature collection array
    array_push($geojson['features'], $feature);
}
 
header('Content-type: application/json');
echo json_encode($geojson, JSON_NUMERIC_CHECK);
 
pg_close();
}
else echo("erreur de connection");


?>