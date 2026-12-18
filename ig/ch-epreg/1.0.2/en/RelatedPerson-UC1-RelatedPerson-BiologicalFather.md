# UC 1: RelatedPerson Biological Father - CH EPREG (R4) v1.0.2

## Example RelatedPerson: UC 1: RelatedPerson Biological Father



## Resource Content

```json
{
  "resourceType" : "RelatedPerson",
  "id" : "UC1-RelatedPerson-BiologicalFather",
  "language" : "de-CH",
  "extension" : [{
    "extension" : [{
      "url" : "code",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "urn:iso:std:iso:3166",
          "code" : "CH",
          "display" : "Switzerland"
        }]
      }
    }],
    "url" : "http://hl7.org/fhir/StructureDefinition/patient-citizenship"
  }],
  "patient" : {
    "reference" : "Patient/UC1-Child"
  },
  "relationship" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "9947008",
      "display" : "Natural father (person)"
    }]
  }],
  "name" : [{
    "family" : "Kinderlieb",
    "given" : ["Pierre"]
  }],
  "birthDate" : "1987-07-21",
  "communication" : [{
    "language" : {
      "coding" : [{
        "system" : "urn:ietf:bcp:47",
        "code" : "de-CH",
        "display" : "German (Switzerland)"
      }]
    }
  }]
}

```
