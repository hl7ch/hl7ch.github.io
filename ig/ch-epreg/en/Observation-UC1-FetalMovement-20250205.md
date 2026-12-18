# UC 1: Normal (05.02.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 1: Normal (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-FetalMovement-20250205",
  "language" : "de-CH",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "249040004",
      "display" : "Fetal movement activity (observable entity)"
    }]
  },
  "subject" : {
    "reference" : "Patient/UC1-Child"
  },
  "encounter" : {
    "reference" : "Encounter/UC1-EncounterChild20250205"
  },
  "effectiveDateTime" : "2025-02-05",
  "performer" : [{
    "reference" : "PractitionerRole/UC1-PetraSectionataAtFrauenzimmer"
  }],
  "valueString" : "normal"
}

```
