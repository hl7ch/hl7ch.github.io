# Stabilo Boss - CH ORF (R4) v3.0.3

## Example Practitioner: Stabilo Boss

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Stabilo Boss

-------

| | |
| :--- | :--- |
| Contact Detail | * ph: 044 333 22 12
* [stabilo.boss@praxisseeblick.ch](mailto:stabilo.boss@praxisseeblick.ch)
 |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "StabiloBoss",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "name" : [{
    "family" : "Boss",
    "given" : ["Stabilo"]
  }],
  "telecom" : [{
    "system" : "phone",
    "value" : "044 333 22 12"
  },
  {
    "system" : "email",
    "value" : "stabilo.boss@praxisseeblick.ch"
  }]
}

```
