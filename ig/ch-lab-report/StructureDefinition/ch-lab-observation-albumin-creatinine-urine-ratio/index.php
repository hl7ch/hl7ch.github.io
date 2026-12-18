<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.html');
else 
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
