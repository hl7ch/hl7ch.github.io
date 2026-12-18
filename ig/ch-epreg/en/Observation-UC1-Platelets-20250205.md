# UC 1: Platelets 130 (05.02.2025) - CH EPREG (R4) v1.0.2

## Example Observation: UC 1: Platelets 130 (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-Platelets-20250205",
  "language" : "de-CH",
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
      "code" : "laboratory",
      "display" : "Laboratory"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "777-3",
      "display" : "Platelets [#/volume] in Blood by Automated count"
    }]
  },
  "subject" : {
    "reference" : "Patient/UC1-KatrinKinderlieb"
  },
  "effectiveDateTime" : "2025-02-05",
  "performer" : [{
    "reference" : "Organization/UC1-LaborPipette"
  }],
  "valueQuantity" : {
    "value" : 130,
    "unit" : "Thousands Per MicroLiter",
    "system" : "http://unitsofmeasure.org",
    "code" : "10*3/uL"
  }
}

```
