# 4.2 Practitioner - CH VACD (R4) v7.0.0

## Example Practitioner: 4.2 Practitioner

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Detlef Demo (urn:oid:2.51.1.3#GLN#7601000000309)

-------

| | |
| :--- | :--- |
| Active: | true |
| Contact Detail | Hilfgasse 7 Hilferswil BE 3456 CH |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "4-2-Practitioner",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000309"
  }],
  "active" : true,
  "name" : [{
    "family" : "Demo",
    "given" : ["Detlef"]
  }],
  "address" : [{
    "id" : "12-6-Address",
    "line" : ["Hilfgasse 7"],
    "city" : "Hilferswil",
    "state" : "BE",
    "postalCode" : "3456",
    "country" : "CH"
  }]
}

```
