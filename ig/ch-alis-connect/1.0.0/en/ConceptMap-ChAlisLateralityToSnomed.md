# CH ALIS Laterality to SNOMED CT - CH ALIS Connect (R4) v1.0.0

## ConceptMap: CH ALIS Laterality to SNOMED CT 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "ChAlisLateralityToSnomed",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/ChAlisLateralityToSnomed",
  "version" : "1.0.0",
  "name" : "ChAlisLateralityToSnomed",
  "title" : "CH ALIS Laterality to SNOMED CT",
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
  "description" : "Maps the ALIS Diagnosis Laterality (l, r, b) to the SNOMED CT laterality qualifiers used in Condition.bodySite.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "targetCanonical" : "http://fhir.ch/ig/ch-alis-connect/ValueSet/ch-alis-connect-laterality-snomed",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-laterality",
    "target" : "http://snomed.info/sct",
    "element" : [{
      "code" : "l",
      "display" : "left",
      "target" : [{
        "code" : "7771000",
        "display" : "Left",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "r",
      "display" : "right",
      "target" : [{
        "code" : "24028007",
        "display" : "Right",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "b",
      "display" : "both",
      "target" : [{
        "code" : "51440002",
        "display" : "Right and left",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
