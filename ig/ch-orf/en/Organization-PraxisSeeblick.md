# Praxis Seeblick - CH ORF (R4) v3.0.3

## Example Organization: Praxis Seeblick

Profile: [CH Core Organization](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization.html)

Praxis Seeblick

-------

| | |
| :--- | :--- |
| Contact Detail | Seestrasse 133 Haus C Zürich 8000 Schweiz |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "PraxisSeeblick",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "name" : "Praxis Seeblick",
  "address" : [{
    "line" : ["Seestrasse 133", "Haus C"],
    "city" : "Zürich",
    "postalCode" : "8000",
    "country" : "Schweiz"
  }]
}

```
