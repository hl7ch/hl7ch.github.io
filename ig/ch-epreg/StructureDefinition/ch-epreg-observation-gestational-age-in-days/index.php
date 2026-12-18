<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.html');
else 
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/StructureDefinition-ch-epreg-observation-gestational-age-in-days.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
