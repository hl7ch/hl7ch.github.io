<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.html');
else 
  Redirect('https://fhir.ch/ig/ch-emed/6.0.1/MedicationRequest-MedReq-ChangeMedication.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
