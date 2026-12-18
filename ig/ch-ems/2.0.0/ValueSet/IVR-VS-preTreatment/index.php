<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.html');
else 
  Redirect('https://fhir.ch/ig/ch-ems/2.0.0/ValueSet-IVR-VS-preTreatment.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
