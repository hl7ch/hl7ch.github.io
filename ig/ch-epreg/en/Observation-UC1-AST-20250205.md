# UC 1: AST 43 U/L (05.02.2025) - CH EPREG (R4) v1.0.2

## Example Observation: UC 1: AST 43 U/L (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-AST-20250205",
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
      "code" : "1920-8",
      "display" : "Aspartate aminotransferase [Enzymatic activity/volume] in Serum or Plasma"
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
    "value" : 43,
    "unit" : "enzyme unit per liter",
    "system" : "http://unitsofmeasure.org",
    "code" : "U/L"
  }
}

```
