# 4.3 Practitioner - CH VACD (R4) v7.0.0

## Example Practitioner: 4.3 Practitioner

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Max Muster (urn:oid:2.51.1.3#GLN#7601000000316)

-------

| | |
| :--- | :--- |
| Active: | true |
| Contact Detail | Mustergasse 99 Beispielen SG 9876 CH |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "4-3-Practitioner",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000316"
  }],
  "active" : true,
  "name" : [{
    "family" : "Muster",
    "given" : ["Max"]
  }],
  "address" : [{
    "line" : ["Mustergasse 99"],
    "city" : "Beispielen",
    "state" : "SG",
    "postalCode" : "9876",
    "country" : "CH"
  }]
}

```
