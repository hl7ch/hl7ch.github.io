# UC 1: 12.5 kg (05.02.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 1: 12.5 kg (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-WeightGain-20250205",
  "language" : "de-CH",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "816161008",
      "display" : "Measured gestational weight gain (observable entity)"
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
    "value" : 12.5,
    "unit" : "kilogram",
    "system" : "http://unitsofmeasure.org",
    "code" : "kg"
  },
  "derivedFrom" : [{
    "reference" : "Observation/UC1-BodyWeight-20250205"
  }]
}

```
