# CH VACD Travel Information Code - CH VACD (R4) v7.0.0

## ValueSet: CH VACD Travel Information Code 

 **References** 

* [CH VACD Travel Information](StructureDefinition-ch-vacd-travel-information.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-travel-code-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-travel-code-vs",
  "version" : "7.0.0",
  "name" : "CHVACDTravelCodeVS",
  "title" : "CH VACD Travel Information Code",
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
  "description" : "The code for travel information code.",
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
        "code" : "129018004",
        "display" : "Traveling"
      }]
    }]
  }
}

```
