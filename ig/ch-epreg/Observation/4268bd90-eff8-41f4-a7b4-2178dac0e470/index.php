<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.html');
else 
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.2/Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
