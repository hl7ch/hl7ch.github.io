<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.html');
else 
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Practitioner-UC1-PetraSectionata.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
