<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.html');
else 
  Redirect('https://fhir.ch/ig/ch-epreg/1.0.1/Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
