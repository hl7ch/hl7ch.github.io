<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.html');
else 
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Bundle-1-3-VaccinationRecord.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
