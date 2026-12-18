# Notification Contact Sabine Meier - CH ORF (R4) v3.0.3

## Example Practitioner: Notification Contact Sabine Meier

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Sabine Meier

-------

| | |
| :--- | :--- |
| Contact Detail | * ph: 044 333 22 11
* [sabine.meier@praxisseeblick.ch](mailto:sabine.meier@praxisseeblick.ch)
 |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "NotificationContactSabineMeier",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "name" : [{
    "family" : "Meier",
    "given" : ["Sabine"],
    "prefix" : ["Dr. med."],
    "_prefix" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-EN-qualifier",
        "valueCode" : "AC"
      }]
    }]
  }],
  "telecom" : [{
    "system" : "phone",
    "value" : "044 333 22 11"
  },
  {
    "system" : "email",
    "value" : "sabine.meier@praxisseeblick.ch"
  }]
}

```
