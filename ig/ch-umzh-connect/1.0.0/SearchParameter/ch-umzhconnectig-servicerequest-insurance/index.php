<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.html');
else 
  Redirect('https://fhir.ch/ig/ch-umzh-connect/1.0.0/SearchParameter-ch-umzhconnectig-servicerequest-insurance.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
