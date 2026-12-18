# Hausarzt - CH EMED (R4) v6.0.1

## Example Organization: Hausarzt

Profile: [CH EMED Organization](StructureDefinition-ch-emed-organization.md)

Hausarzt (urn:oid:2.51.1.3#GLN#7601000618627)

-------

| | |
| :--- | :--- |
| Contact Detail | Krankenstrasse 2 Zürich 8005 CH |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "Hausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000618627"
  }],
  "name" : "Hausarzt",
  "address" : [{
    "line" : ["Krankenstrasse 2"],
    "city" : "Zürich",
    "postalCode" : "8005",
    "country" : "CH"
  }]
}

```
