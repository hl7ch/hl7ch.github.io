# UC 1: Fetal RhD Rh+ (05.02.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 1: Fetal RhD Rh+ (05.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC1-FetalRhD-20250205",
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
      "code" : "77016-4",
      "display" : "Fetal RhD antigen in Plasma cell-free DNA by MS.MALDI-TOF"
    }]
  },
  "subject" : {
    "reference" : "Patient/UC1-KatrinKinderlieb"
  },
  "effectiveDateTime" : "2025-02-05",
  "performer" : [{
    "reference" : "Organization/UC1-LaborPipette"
  }],
  "valueCodeableConcept" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "LA22747-2",
      "display" : "RhD positive"
    }]
  }
}

```
