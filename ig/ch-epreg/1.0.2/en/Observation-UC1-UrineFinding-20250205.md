# UC 1: Glucose positive, Nitrite positive (05.02.2025) - CH EPREG (R4) v1.0.2

## Example Observation: UC 1: Glucose positive, Nitrite positive (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-UrineFinding-20250205",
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
    "reference" : "Patient/UC1-KatrinKinderlieb"
  },
  "encounter" : {
    "reference" : "Encounter/UC1-EncounterMother20250205"
  },
  "effectiveDateTime" : "2025-02-05",
  "performer" : [{
    "reference" : "PractitionerRole/UC1-PetraSectionataAtFrauenzimmer"
  }],
  "component" : [{
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "25428-4",
        "display" : "Glucose [Presence] in Urine by Test strip"
      }]
    },
    "valueString" : "Zucker positiv"
  },
  {
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "5802-4",
        "display" : "Nitrite [Presence] in Urine by Test strip"
      }]
    },
    "valueString" : "Nitrit positiv"
  }]
}

```
