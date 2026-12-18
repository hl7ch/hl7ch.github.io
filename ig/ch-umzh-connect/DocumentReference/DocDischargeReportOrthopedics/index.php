<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.html');
else 
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/DocumentReference-DocDischargeReportOrthopedics.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
