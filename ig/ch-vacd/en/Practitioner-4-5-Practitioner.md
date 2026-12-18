# 4.5 Practitioner (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example Practitioner: 4.5 Practitioner (Recommendation Request/Response)

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Detlef Demo (urn:oid:2.51.1.3#GLN#7601000000309)

-------

| | |
| :--- | :--- |
| Active: | true |
| Contact Detail | 3456 CH |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "4-5-Practitioner",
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
    "id" : "12-3-Address",
    "postalCode" : "3456",
    "country" : "CH"
  }]
}

```
