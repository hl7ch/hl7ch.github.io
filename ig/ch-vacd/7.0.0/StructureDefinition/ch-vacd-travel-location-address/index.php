<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.html');
else 
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/StructureDefinition-ch-vacd-travel-location-address.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
