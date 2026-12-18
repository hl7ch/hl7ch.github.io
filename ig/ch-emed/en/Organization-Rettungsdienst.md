# Rettungsdienst - CH EMED (R4) v6.0.1

## Example Organization: Rettungsdienst

Profile: [CH EMED Organization](StructureDefinition-ch-emed-organization.md)

Rettungsdienst (urn:oid:2.51.1.3#GLN#7601000000514)

-------

| | |
| :--- | :--- |
| Contact Detail | Rettungsgasse 2 Bern 3006 CH |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "Rettungsdienst",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000514"
  }],
  "name" : "Rettungsdienst",
  "address" : [{
    "line" : ["Rettungsgasse 2"],
    "city" : "Bern",
    "postalCode" : "3006",
    "country" : "CH"
  }]
}

```
