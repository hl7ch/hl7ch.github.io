<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.html');
else 
  Redirect('https://fhir.ch/ig/ch-emr/1.0.0/Condition-UC2-Condition-Gehbehinderung.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
