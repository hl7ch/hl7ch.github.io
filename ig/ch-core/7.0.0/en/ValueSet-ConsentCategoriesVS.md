# ConsentCategoriesVS - CH Core (R4) v7.0.0

## ValueSet: ConsentCategoriesVS 

 **References** 

* [CH Core Consent](StructureDefinition-CHCoreConsent.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ConsentCategoriesVS",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ConsentCategoriesVS",
  "version" : "7.0.0",
  "name" : "ConsentCategoriesVS",
  "title" : "ConsentCategoriesVS",
  "status" : "active",
  "date" : "2026-12-17T20:17:13+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    }]
  }],
  "description" : "ValueSet of all used codes for the Consent.category",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "59284-0",
        "display" : "Patient Consent"
      },
      {
        "code" : "64292-6",
        "display" : "Release of information consent"
      }]
    }]
  }
}

```
