# 1 PractitionerRole Notarzt - CH EMS (R4) v2.0.0

## Example PractitionerRole: 1 PractitionerRole Notarzt



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "1-NotarztPierreUrgentiste-PR",
  "practitioner" : {
    "reference" : "Practitioner/1-NotarztPierreUrgentiste"
  },
  "organization" : {
    "reference" : "Organization/1-TeamRettungsdienst"
  },
  "code" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "309343006",
      "display" : "Physician (occupation)"
    }],
    "text" : "Ärztin / Arzt"
  }]
}

```
