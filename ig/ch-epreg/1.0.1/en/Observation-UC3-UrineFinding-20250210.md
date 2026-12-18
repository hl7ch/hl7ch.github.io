# UC 3: Bland (10.02.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 3: Bland (10.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC3-UrineFinding-20250210",
  "language" : "de-CH",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "417597005",
      "display" : "Urine dipstick test finding (finding)"
    }]
  },
  "subject" : {
    "reference" : "Patient/UC3-SophieDoppelherz"
  },
  "encounter" : {
    "reference" : "Encounter/UC3-EncounterMother20250210"
  },
  "effectiveDateTime" : "2025-02-10",
  "performer" : [{
    "reference" : "PractitionerRole/UC3-ClaudiaFruehblickAtFrauenzimmer"
  }],
  "valueString" : "bland"
}

```
