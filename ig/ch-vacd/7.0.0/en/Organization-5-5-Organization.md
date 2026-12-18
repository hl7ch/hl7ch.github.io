# 5.5 Organization (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example Organization: 5.5 Organization (Recommendation Request/Response)

Profile: [CH Core Organization](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization.html)

Praxis Demo (urn:oid:2.51.1.3#GLN#7601000000415)

-------

| | |
| :--- | :--- |
| Contact Detail | 3456 CH |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "5-5-Organization",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000415"
  }],
  "name" : "Praxis Demo",
  "address" : [{
    "id" : "12-3-Address",
    "postalCode" : "3456",
    "country" : "CH"
  }]
}

```
