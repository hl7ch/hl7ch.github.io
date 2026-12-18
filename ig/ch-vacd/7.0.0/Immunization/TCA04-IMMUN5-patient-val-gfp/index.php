<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.html');
else 
  Redirect('https://fhir.ch/ig/ch-vacd/7.0.0/Immunization-TCA04-IMMUN5-patient-val-gfp.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
