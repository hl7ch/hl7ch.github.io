# Second-degree Frostbite - CH EMS (R4) v2.0.1

## Example Observation: Second-degree Frostbite



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "ObservationSecondDegreeFrostbite",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "370977006",
      "display" : "Frostbite (disorder)"
    }]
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
      "code" : "1000144",
      "display" : "Second-degree frostbite"
    }],
    "text" : "Erfrierung 2. Grades"
  }
}

```
