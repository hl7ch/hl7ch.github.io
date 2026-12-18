# 3.2 Patient - CH VACD (R4) v7.0.0

## Example Patient: 3.2 Patient

Profile: [CH Core Patient EPR](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-patient-epr.html)

Monika Wegmueller Female, DoB: 1967-03-10 ( Medical record number: 12345678)

-------

| | |
| :--- | :--- |
| Contact Detail | 9876 |



## Resource Content

```json
{
  "resourceType" : "Patient",
  "id" : "3-2-Patient",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient-epr"]
  },
  "identifier" : [{
    "type" : {
      "coding" : [{
        "system" : "http://terminology.hl7.org/CodeSystem/v2-0203",
        "code" : "MR"
      }]
    },
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "12345678"
  }],
  "name" : [{
    "family" : "Wegmueller",
    "given" : ["Monika"]
  }],
  "gender" : "female",
  "birthDate" : "1967-03-10",
  "address" : [{
    "postalCode" : "9876"
  }]
}

```
