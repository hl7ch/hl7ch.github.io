# 1 Disposition - CH EMS (R4) v2.0.0

## Example Observation: 1 Disposition



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "1-Disposition",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000034",
      "display" : "Disposition"
    }],
    "text" : "Dispositionszeit"
  },
  "subject" : {
    "reference" : "Patient/1-ThomasMueller"
  },
  "encounter" : {
    "reference" : "Encounter/1-Einsatz"
  },
  "valueDateTime" : "2016-12-10T12:11:00.000+01:00"
}

```
