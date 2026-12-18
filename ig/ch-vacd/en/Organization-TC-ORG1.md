# TC Organization 1 - CH VACD (R4) v7.0.0

## Example Organization: TC Organization 1

Profile: [CH Core Organization EPR](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization-epr.html)

Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)

-------

| | |
| :--- | :--- |
| Contact Detail | * ph: tel:+41.32.234.55.66(Work)
* [mailto:bereit@gruppenpraxis.ch](mailto:mailto:bereit@gruppenpraxis.ch)
* [http://www.gruppenpraxis.ch](http://www.gruppenpraxis.ch)
* Grabenstrasse 2 Zürich ZH 8005 CH 
 |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "TC-ORG1",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization-epr"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601777777718"
  }],
  "name" : "Gruppenpraxis Müller",
  "telecom" : [{
    "system" : "phone",
    "value" : "tel:+41.32.234.55.66",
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
    "line" : ["Grabenstrasse 2"],
    "city" : "Zürich",
    "state" : "ZH",
    "postalCode" : "8005",
    "country" : "CH"
  }]
}

```
