# ConsentProvisionCodesVS - CH Core (R4) v7.0.0

## ValueSet: ConsentProvisionCodesVS 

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
  "id" : "ConsentProvisionCodesVS",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ConsentProvisionCodesVS",
  "version" : "7.0.0",
  "name" : "ConsentProvisionCodesVS",
  "title" : "ConsentProvisionCodesVS",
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
  "description" : "ValueSet of all used codes for Consent.provision.code",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/ConsentProvisionCodesCS",
      "concept" : [{
        "code" : "GC",
        "display" : "General Consent"
      },
      {
        "code" : "PATPORTAL",
        "display" : "Patient Portal"
      }]
    }]
  }
}

```
