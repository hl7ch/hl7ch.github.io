# UC 1: 162 /min (05.02.2025) - CH EPREG (R4) v1.0.2

## Example Observation: UC 1: 162 /min (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-FetalHeartFeature-20250205",
  "language" : "de-CH",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "364620002",
      "display" : "Fetal heart feature (observable entity)"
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
  "valueString" : "162 /min"
}

```
