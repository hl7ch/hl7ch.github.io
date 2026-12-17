<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.html');
else 
  Redirect('https://fhir.ch/ig/ch-core/7.0.0/Organization-ImmunizationOrganizationExample.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
