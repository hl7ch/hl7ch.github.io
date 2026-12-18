<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.html');
else 
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Immunization-19efd704-3461-4120-b3cf-a76ae046e150.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
