<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.html');
else 
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
