# 2 Departure from scene - CH EMS (R4) v2.0.0

## Example Observation: 2 Departure from scene



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "2-DepartureFromScene",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000038",
      "display" : "Departure from scene"
    }],
    "text" : "Abfahrtszeit vom Einsatzort"
  },
  "subject" : {
    "reference" : "Patient/2-PatientUnbekannt"
  },
  "encounter" : {
    "reference" : "Encounter/2-Einsatz"
  },
  "valueDateTime" : "2016-12-10T12:48:00.000+01:00"
}

```
