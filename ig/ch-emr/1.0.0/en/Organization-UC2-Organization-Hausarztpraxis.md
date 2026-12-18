# UC2-Organization-Hausarztpraxis - CH EMR (R4) v1.0.0

## Example Organization: UC2-Organization-Hausarztpraxis

Profile: [CH IPS Organization](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-organization.html)

Hausarztpraxis UC2 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000040)

-------

| | |
| :--- | :--- |
| Active: | true |
| Type: | Allgemeine Innere Medizin |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "UC2-Organization-Hausarztpraxis",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000040"
  }],
  "active" : true,
  "type" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "394802001"
    }],
    "text" : "Allgemeine Innere Medizin"
  }],
  "name" : "Hausarztpraxis UC2"
}

```
