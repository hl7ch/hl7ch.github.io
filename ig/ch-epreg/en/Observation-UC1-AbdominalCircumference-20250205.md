# UC 1: 101 cm (05.02.2025) - CH EPREG (R4) v1.0.2

## Example Observation: UC 1: 101 cm (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-AbdominalCircumference-20250205",
  "language" : "de-CH",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "3941000175104",
      "display" : "Birth abdominal circumference (observable entity)"
    }]
  },
  "subject" : {
    "reference" : "Patient/UC1-KatrinKinderlieb"
  },
  "encounter" : {
    "reference" : "Encounter/UC1-EncounterMother20250205"
  },
  "effectiveDateTime" : "2025-02-05",
  "performer" : [{
    "reference" : "PractitionerRole/UC1-PetraSectionataAtFrauenzimmer"
  }],
  "valueQuantity" : {
    "value" : 160,
    "unit" : "centimeter",
    "system" : "http://unitsofmeasure.org",
    "code" : "cm"
  }
}

```
