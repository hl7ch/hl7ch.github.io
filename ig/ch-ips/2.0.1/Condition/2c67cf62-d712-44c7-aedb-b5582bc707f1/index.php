<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.html');
else 
  Redirect('https://fhir.ch/ig/ch-ips/2.0.1/Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
