<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title>eScholar</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="http://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
   <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">  
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link type="text/css" href="dist/css/dataTables.checkboxes.css" rel="stylesheet" >

  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
<!-- select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
   <!-- overlayScrollbars -->
   <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
 <!-- iCheck for checkboxes and radio inputs -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css" integrity="sha512-8vq2g5nHE062j3xor4XxPeZiPjmRDh6wlufQlfC6pdQ/9urJkU07NM0tEREeymP++NczacJ/Q59ul+/K2eYvcg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- summernote -->
<link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
<link rel="stylesheet" href="dist/css/custom.css" /> 
 <style>
  input[readonly].classname{
  background-color:transparent; 
}
#customHeaderFont{
  font-size: 1.2em;
  color: rgb(51, 51, 51);
  font-weight: bold;
  fill: rgb(51, 51, 51);
  text-align: center;

}
.bg-custom{
  background-color: #4267b2;
  color: #fff;

}

</style>
<script>
function myMap() {
  
  var arrayVal = new Array();
  var lastLang= new google.maps.LatLng(7.106093, 125.6026841);
  var myLatLng = new google.maps.LatLng(7.106093, 125.6026841);
			var map = new google.maps.Map(document.getElementById('googleMap'), {
			zoom: 12,
			center: lastLang,
			mapTypeId: 'roadmap'
			});
         
        var infoWindow1 = new google.maps.InfoWindow();
        infoWindow1.setPosition(myLatLng);
        infoWindow1.setContent("Your current Location.");
        infoWindow1.open(map);
        
        map.setCenter(myLatLng);
        var marker = new google.maps.Marker({
        icon: {
        path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
        strokeColor: "red",
        scale: 3
        },
        position: myLatLng,
        map: map,
        title: 'Position'
        });
        marker.setMap(map);
            google.maps.event.addListener(marker, 'click', function () {
            infoWindow1.open(map, marker);
            });

      //    getSchools(map,myLatLng);
 

}

function handleLocationError(browserHasGeolocation, infoWindow, pos) {
infoWindow.setPosition(pos);
infoWindow.setContent(
  browserHasGeolocation
    ? "Error: The Geolocation service failed."
    : "Error: Your browser doesn't support geolocation."
);
infoWindow.open(map);
}
 function getSchools(map,pos){
  console.log('requesting nearby schools');
  var request = {
    location: pos,
    radius: '1000',
    keyword: 'schools',
    //type: ['restaurant']
  };

  service = new google.maps.places.PlacesService(map);
  service.nearbySearch(request, callback);

  function setMarker(pos, map){
  var marker = new google.maps.Marker({
        position: pos,
        map: map,
        title: 'School'
        });
        marker.setMap(map);
}

  function callback(results, status) {
    


  if (status == google.maps.places.PlacesServiceStatus.OK) {
    for (var i = 0; i < results.length; i++) {
      //createMarker(results[i]);
      var bounds = new google.maps.LatLngBounds();
      for (var i = 0; i < results.length; i++) {
        var x = pos;
        var y = results[i].geometry.location;
      //  document.getElementById("distance").innerHTML += "[" + i + "]  name:" + results[i].name + ", distance=" + (google.maps.geometry.spherical.computeDistanceBetween(x, y) / 1000).toFixed(2) + " km<br>";
        console.log(y);
        var marker = new google.maps.Marker({
          position: results[i].geometry.location,
          map: map,
          title: results[i].name
        });
        var distance = checkDistancenum((google.maps.geometry.spherical.computeDistanceBetween(x, y) / 1000).toFixed(2));

        const contentString =
        '<div id="content">' +
         '<div id="bodyContent">' +
        '<b> '+results[i].name+' </b><br/>'+
        '<span style="float: right;">DISTANCE: <b>'+ distance + '</b></span> <br/><br/>'+
        '<a style="float: right;" target="_blank" href="https://www.google.com/maps/search/'+results[i].name+'"> View on Google Maps </a>'+

        "</div>";
      
        addInfoWindow(marker, contentString);
        bounds.extend(marker.getPosition());
      }
      map.fitBounds(bounds);
    }
  }

 }

}
function checkDistancenum(distance){
  if(distance<1){
    return (distance*1000)+ "m";
  }else{
    return (distance)+ "km";
  }
}
function addInfoWindow(marker, message,map) {

var infoWindow = new google.maps.InfoWindow({
    content: message
});

google.maps.event.addListener(marker, 'click', function () {
    infoWindow.open(map, marker);
});
}

 </script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDBtmv62_ey0rShFsFwFgPShTeDq0Ypoe8&libraries=places,geometry&callback=myMap"></script>
 

</head> 
<?php 
include("php_operation/sessioncheck.php");
?>