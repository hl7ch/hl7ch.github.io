# UC 2: Glucose 3.9 mmol/L (27.03.2025) - CH EPREG (R4) v1.0.2

## Example Observation: UC 2: Glucose 3.9 mmol/L (27.03.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "b9145a94-ea12-479b-a031-b07d4ac9f297",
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
      "code" : "14771-0",
      "display" : "Fasting glucose [Moles/volume] in Serum or Plasma"
    }]
  },
  "subject" : {
    "reference" : "urn:uuid:76c2c5aa-3d7f-438d-b23d-56ce827695fd",
    "display" : "Fabienne Babyglück"
  },
  "effectiveDateTime" : "2025-03-27",
  "performer" : [{
    "reference" : "urn:uuid:89029102-999c-4b69-a836-e4dbfbd55527",
    "display" : "Tanja Allesgut @ Geburtsklinik"
  }],
  "valueQuantity" : {
    "value" : 3.9,
    "unit" : "millimole per liter",
    "system" : "http://unitsofmeasure.org",
    "code" : "mmol/L"
  },
  "interpretation" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
      "code" : "L",
      "display" : "Low"
    }]
  }]
}

```
