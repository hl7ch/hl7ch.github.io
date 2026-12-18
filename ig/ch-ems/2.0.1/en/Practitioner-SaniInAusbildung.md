# 1 Practitioner Rettungssanitaeter in Ausbildung - CH EMS (R4) v2.0.1

## Example Practitioner: 1 Practitioner Rettungssanitaeter in Ausbildung



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "SaniInAusbildung",
  "name" : [{
    "family" : "Sanitaeter",
    "given" : ["Azubi"]
  }],
  "qualification" : [{
    "code" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
        "code" : "1000010",
        "display" : "Paramedic-on-training"
      }],
      "text" : "Rettungssanitäter/in in Ausbildung"
    }
  }]
}

```
