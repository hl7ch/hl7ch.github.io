# UC 1.1: Hausarzt - CH IPS (R4) v2.0.1

## Example Organization: UC 1.1: Hausarzt

Profile: [CH IPS Organization](StructureDefinition-ch-ips-organization.md)

Hausarzt (urn:oid:2.51.1.3#GLN#7601000121219)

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
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000121219"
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
