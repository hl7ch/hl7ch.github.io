# UC 3: Examination 10.02.2025 - Child A - CH EPREG (R4) v1.0.1

## Example Encounter: UC 3: Examination 10.02.2025 - Child A



## Resource Content

```json
{
  "resourceType" : "Encounter",
  "id" : "UC3-EncounterChildA20250210",
  "language" : "de-CH",
  "status" : "finished",
  "class" : {
    "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
    "code" : "AMB",
    "display" : "ambulatory"
  },
  "subject" : {
    "reference" : "Patient/UC3-ChildA"
  },
  "participant" : [{
    "individual" : {
      "reference" : "PractitionerRole/UC3-ClaudiaFruehblickAtFrauenzimmer"
    }
  }],
  "period" : {
    "start" : "2025-02-10",
    "end" : "2025-02-10"
  },
  "partOf" : {
    "reference" : "Encounter/UC3-EncounterMother20250210"
  }
}

```
