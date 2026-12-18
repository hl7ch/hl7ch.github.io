# 5.6 Organization (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example Organization: 5.6 Organization (Recommendation Request/Response)

Profile: [CH Core Organization](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization.html)

Praxis Muster (urn:oid:2.51.1.3#GLN#7601000000514)

-------

| | |
| :--- | :--- |
| Contact Detail | 9876 CH |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "5-6-Organization",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000514"
  }],
  "name" : "Praxis Muster",
  "address" : [{
    "postalCode" : "9876",
    "country" : "CH"
  }]
}

```
