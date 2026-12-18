# UC 3: 7 Weeks (10.02.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 3: 7 Weeks (10.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC3-GestationalAgeInDays-20250210",
  "language" : "de-CH",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "49052-4",
      "display" : "Gestational age in days"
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
  "valueQuantity" : {
    "value" : 49,
    "unit" : "day",
    "system" : "http://unitsofmeasure.org",
    "code" : "d"
  }
}

```
