<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.html');
else 
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/StructureDefinition-ch-emed-medicationstatement-changed-list.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
