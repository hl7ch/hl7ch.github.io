<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.html');
else 
  Redirect('https://fhir.ch/ig/ch-etoc/3.0.2/Patient-SUfferer.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
