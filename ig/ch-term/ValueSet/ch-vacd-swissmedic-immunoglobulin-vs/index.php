<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.html');
else 
  Redirect('https://fhir.ch/ig/ch-term/3.5.0/ValueSet-ch-vacd-swissmedic-immunoglobulin-vs.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
