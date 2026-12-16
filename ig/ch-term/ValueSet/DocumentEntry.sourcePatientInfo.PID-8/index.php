<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.html');
else 
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-DocumentEntry.sourcePatientInfo.PID-8.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
