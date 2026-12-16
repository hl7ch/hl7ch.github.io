<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.html');
else 
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-EprRole.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
