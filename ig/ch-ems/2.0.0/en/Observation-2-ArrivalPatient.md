# 2 Arrival Patient - CH EMS (R4) v2.0.0

## Example Observation: 2 Arrival Patient



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "2-ArrivalPatient",
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000037",
      "display" : "Arrival patient"
    }],
    "text" : "Ankunftszeit beim Patienten"
  },
  "subject" : {
    "reference" : "Patient/2-PatientUnbekannt"
  },
  "encounter" : {
    "reference" : "Encounter/2-Einsatz"
  },
  "valueDateTime" : "2016-12-10T12:17:00.000+01:00"
}

```
