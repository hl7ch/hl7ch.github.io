# CH ALIS Laterality (SNOMED CT) - CH ALIS Connect (R4) v1.0.0

## ValueSet: CH ALIS Laterality (SNOMED CT) 

 **References** 

* [CH ALIS Condition Profile](StructureDefinition-ch-alis-connect-condition.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-alis-connect-laterality-snomed",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ValueSet/ch-alis-connect-laterality-snomed",
  "version" : "1.0.0",
  "name" : "ChAlisLateralitySnomed",
  "title" : "CH ALIS Laterality (SNOMED CT)",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:47:43+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "SNOMED CT laterality qualifiers used in Condition.bodySite for the ALIS Diagnosis Laterality (l, r, b). See the ConceptMap CH ALIS Laterality to SNOMED CT.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "7771000",
        "display" : "Left"
      },
      {
        "code" : "24028007",
        "display" : "Right"
      },
      {
        "code" : "51440002",
        "display" : "Right and left"
      }]
    }]
  }
}

```
