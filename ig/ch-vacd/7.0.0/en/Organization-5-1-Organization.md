# 5.1 Organization - CH VACD (R4) v7.0.0

## Example Organization: 5.1 Organization

Profile: [CH Core Organization EPR](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization-epr.html)

Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)

-------

| | |
| :--- | :--- |
| Contact Detail | * ph: tel:+41.32.234.55.66(Work)
* fax: fax:+41.32.234.55.67(Work)
* [mailto:bereit@gruppenpraxis.ch](mailto:mailto:bereit@gruppenpraxis.ch)
* [http://www.gruppenpraxis.ch](http://www.gruppenpraxis.ch)
* Doktorgasse 2 Musterhausen ZH 8888 CH 
 |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "5-1-Organization",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization-epr"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601888888884"
  }],
  "name" : "Gruppenpraxis CH",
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
    "line" : ["Doktorgasse 2"],
    "city" : "Musterhausen",
    "state" : "ZH",
    "postalCode" : "8888",
    "country" : "CH"
  }]
}

```
