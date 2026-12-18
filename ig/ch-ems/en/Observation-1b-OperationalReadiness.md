# 1b Operational readiness - CH EMS (R4) v2.0.0

## Example Observation: 1b Operational readiness



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "1b-OperationalReadiness",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000042",
      "display" : "Operational readiness"
    }],
    "text" : "Zeit Einsatzbereit"
  },
  "subject" : {
    "reference" : "Patient/1-ThomasMueller"
  },
  "encounter" : {
    "reference" : "Encounter/1-Einsatz"
  },
  "valueDateTime" : "2016-12-10T13:40:00.000+01:00"
}

```
