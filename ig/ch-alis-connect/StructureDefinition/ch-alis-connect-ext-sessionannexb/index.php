<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.html');
else 
  Redirect('https://fhir.ch/ig/ch-alis-connect/1.0.0/StructureDefinition-ch-alis-connect-ext-sessionannexb.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
