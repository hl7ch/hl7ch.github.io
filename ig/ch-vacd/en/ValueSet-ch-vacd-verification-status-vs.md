# Verification Status Codes - CH VACD (R4) v7.0.0

## ValueSet: Verification Status Codes 

 **References** 

* [CH VACD Extension verificationStatus](StructureDefinition-ch-vacd-ext-verification-status.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-verification-status-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-verification-status-vs",
  "version" : "7.0.0",
  "name" : "CHVACDVerificationStatusVS",
  "title" : "Verification Status Codes",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T10:51:05+00:00",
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
    },
    {
      "system" : "email",
      "value" : "tc@hl7.ch",
      "use" : "work"
    }]
  }],
  "description" : "Definition the verification status codes for the extension ch-vacd-ext-verification-status.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "59156000",
        "display" : "Confirmed by (contextual qualifier) (qualifier value)"
      },
      {
        "code" : "76104008",
        "display" : "Not confirmed by (contextual qualifier) (qualifier value)"
      }]
    }]
  }
}

```
