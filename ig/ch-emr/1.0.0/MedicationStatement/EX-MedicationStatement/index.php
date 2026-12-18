<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.html');
else 
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/MedicationStatement-EX-MedicationStatement.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
