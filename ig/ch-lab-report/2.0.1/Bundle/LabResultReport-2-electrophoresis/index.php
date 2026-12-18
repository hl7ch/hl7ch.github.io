<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.html');
else 
  Redirect('https://fhir.ch/ig/ch-lab-report/2.0.1/Bundle-LabResultReport-2-electrophoresis.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
