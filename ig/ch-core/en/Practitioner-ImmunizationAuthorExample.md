# Author example for immunization - CH Core (R4) v7.0.0

## Example Practitioner: Author example for immunization

Profile: [CH Core Practitioner](StructureDefinition-ch-core-practitioner.md)

Allzeit Bereit (urn:oid:2.51.1.3#GLN#7601888888884)

-------

| | |
| :--- | :--- |
| Active: | true |
| Contact Detail | * ph: tel:+41.32.234.55.66(Work)
* fax: fax:+41.32.234.55.67(Work)
* [mailto:bereit@gruppenpraxis.ch](mailto:mailto:bereit@gruppenpraxis.ch)
* [http://www.gruppenpraxis.ch](http://www.gruppenpraxis.ch)
* Doktorgasse 2 Musterhausen 8888 CH 
 |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "ImmunizationAuthorExample",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601888888884"
  }],
  "active" : true,
  "name" : [{
    "family" : "Bereit",
    "given" : ["Allzeit"],
    "prefix" : ["Dr. med."]
  }],
  "telecom" : [{
    "system" : "phone",
    "value" : "tel:+41.32.234.55.66",
    "use" : "work"
  },
  {
    "system" : "fax",
    "value" : "fax:+41.32.234.55.67",
    "use" : "work"
  },
  {
    "system" : "email",
    "value" : "mailto:bereit@gruppenpraxis.ch",
    "use" : "work"
  },
  {
    "system" : "url",
    "value" : "http://www.gruppenpraxis.ch",
    "use" : "work"
  }],
  "address" : [{
    "type" : "physical",
    "line" : ["Doktorgasse 2"],
    "city" : "Musterhausen",
    "postalCode" : "8888",
    "country" : "CH"
  }]
}

```
