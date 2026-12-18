# UC 1: 35 Weeks (23.01.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 1: 35 Weeks (23.01.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-GestationalAgeInDays-20250123",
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
    "reference" : "Patient/UC1-KatrinKinderlieb"
  },
  "encounter" : {
    "reference" : "Encounter/UC1-EncounterMother20250123"
  },
  "effectiveDateTime" : "2025-01-23",
  "performer" : [{
    "reference" : "PractitionerRole/UC1-PetraSectionataAtFrauenzimmer"
  }],
  "valueQuantity" : {
    "value" : 245,
    "unit" : "day",
    "system" : "http://unitsofmeasure.org",
    "code" : "d"
  }
}

```
