# Diagnose Fraktur - CH EMS (R4) v2.0.1

## Example Observation: Diagnose Fraktur



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "DiagnoseFraktur",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "5558000",
      "display" : "Working diagnosis"
    }],
    "text" : "Arbeitsdiagnose"
  },
  "subject" : {
    "reference" : "Patient/PatientExample"
  },
  "encounter" : {
    "reference" : "Encounter/EncounterExample"
  },
  "effectiveDateTime" : "2016-12-10T12:25:00.000+01:00",
  "valueCodeableConcept" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000239",
      "display" : "Closed fracture"
    }],
    "text" : "Fraktur geschlossen"
  },
  "bodySite" : {
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-laterality",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "7771000",
          "display" : "Left (qualifier value)"
        }]
      }
    }],
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "14975008",
      "display" : "Forearm structure"
    }],
    "text" : "Unterarm links"
  }
}

```
