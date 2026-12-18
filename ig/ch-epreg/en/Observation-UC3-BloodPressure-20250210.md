# UC 3: 120/75 mmHg (10.02.2025) - CH EPREG (R4) v1.0.1

## Example Observation: UC 3: 120/75 mmHg (10.02.2025)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC3-BloodPressure-20250210",
  "language" : "de-CH",
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
      "code" : "vital-signs",
      "display" : "Vital Signs"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "85354-9",
      "display" : "Blood pressure panel with all children optional"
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
  "component" : [{
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "8480-6",
        "display" : "Systolic blood pressure"
      }]
    },
    "valueQuantity" : {
      "value" : 120,
      "unit" : "millimeter of mercury",
      "system" : "http://unitsofmeasure.org",
      "code" : "mm[Hg]"
    }
  },
  {
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "8462-4",
        "display" : "Diastolic blood pressure"
      }]
    },
    "valueQuantity" : {
      "value" : 75,
      "unit" : "millimeter of mercury",
      "system" : "http://unitsofmeasure.org",
      "code" : "mm[Hg]"
    }
  }]
}

```
