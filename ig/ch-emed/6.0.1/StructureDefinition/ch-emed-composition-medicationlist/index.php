<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.html');
else 
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-composition-medicationlist.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
