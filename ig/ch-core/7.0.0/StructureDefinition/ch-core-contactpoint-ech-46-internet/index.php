<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.html');
else 
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-contactpoint-ech-46-internet.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
