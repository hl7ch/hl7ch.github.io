# Consent Status CodeSystem - CH ORF (R4) v3.0.3

## CodeSystem: Consent Status CodeSystem 

This Code system is referenced in the definition of the following value sets:

* [Consent Status](ValueSet-ch-orf-vs-consentstatus.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-orf-cs-consentstatus",
  "url" : "http://fhir.ch/ig/ch-orf/CodeSystem/ch-orf-cs-consentstatus",
  "version" : "3.0.3",
  "name" : "ChOrfConsentStatus",
  "title" : "Consent Status CodeSystem",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:31:02+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Value Set for CH ORF Consent Status",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "count" : 2,
  "concept" : [{
    "code" : "ExplicitAgreement",
    "display" : "Patient is informed and has explicitly agreed"
  },
  {
    "code" : "Other",
    "display" : "Other situation such as 'implicit agreement', 'agreed by legal guardian' etc."
  }]
}

```
