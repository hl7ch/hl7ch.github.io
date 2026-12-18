<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.html');
else 
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Observation-BloodGroupAB0RhD.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
