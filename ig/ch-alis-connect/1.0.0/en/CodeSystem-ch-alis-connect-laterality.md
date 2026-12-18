# CH ALIS Laterality - CH ALIS Connect (R4) v1.0.0

## CodeSystem: CH ALIS Laterality 

This Code system is referenced in the definition of the following value sets:

* This CodeSystem is not used here; it may be used elsewhere (e.g. specifications and/or implementations that use this content)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-alis-connect-laterality",
  "url" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-laterality",
  "version" : "1.0.0",
  "name" : "ChAlisLaterality",
  "title" : "CH ALIS Laterality",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "This code system defines the values of the ALIS Diagnosis Laterality (3.20.6 Seitigkeit).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "count" : 3,
  "concept" : [{
    "code" : "l",
    "display" : "left",
    "definition" : "Links"
  },
  {
    "code" : "r",
    "display" : "right",
    "definition" : "Rechts"
  },
  {
    "code" : "b",
    "display" : "both",
    "definition" : "Beidseits"
  }]
}

```
