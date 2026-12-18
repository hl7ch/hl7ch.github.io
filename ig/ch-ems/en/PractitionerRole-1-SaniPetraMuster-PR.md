# 1 PractitionerRole Rettungssanitaeterin - CH EMS (R4) v2.0.0

## Example PractitionerRole: 1 PractitionerRole Rettungssanitaeterin



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "1-SaniPetraMuster-PR",
  "practitioner" : {
    "reference" : "Practitioner/1-SaniPetraMuster"
  },
  "organization" : {
    "reference" : "Organization/1-TeamRettungsdienst"
  },
  "code" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "133932002",
      "display" : "Caregiver (person)"
    }],
    "text" : "Betreuer"
  }]
}

```
