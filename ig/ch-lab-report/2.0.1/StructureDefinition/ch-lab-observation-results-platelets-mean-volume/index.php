<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.html');
else 
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-results-platelets-mean-volume.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
