<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.html');
else 
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/Observation-PharmaceuticalAdvice-ChangeMedicament.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
