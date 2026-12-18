# UC5-Practitioner-Hausarzt - CH EMR (R4) v1.0.0

## Example Practitioner: UC5-Practitioner-Hausarzt



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "UC5-Practitioner-Hausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"]
  },
  "language" : "de-CH",
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000095"
  }],
  "name" : [{
    "use" : "official",
    "family" : "Hausarzt",
    "given" : ["UC5"],
    "prefix" : ["Dr. med."]
  }],
  "qualification" : [{
    "code" : {
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "309343006"
      }],
      "text" : "Arzt"
    }
  }]
}

```
