# 4.6 Practitioner (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example Practitioner: 4.6 Practitioner (Recommendation Request/Response)

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Max Muster (urn:oid:2.51.1.3#GLN#7601000000514)

-------

| | |
| :--- | :--- |
| Active: | true |
| Contact Detail | 9876 CH |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "4-6-Practitioner",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000514"
  }],
  "active" : true,
  "name" : [{
    "family" : "Muster",
    "given" : ["Max"]
  }],
  "address" : [{
    "postalCode" : "9876",
    "country" : "CH"
  }]
}

```
