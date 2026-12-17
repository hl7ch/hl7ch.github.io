# Radiologieinstitut - CH Core (R4) v7.0.0

## Example Organization: Radiologieinstitut

Profiles: [CH Core Organization](StructureDefinition-ch-core-organization.md), [CH Core Organization EPR](StructureDefinition-ch-core-organization-epr.md)

RoDiag Radiologieinstitut (Diagnostic institution) (urn:oid:2.51.1.3#GLN#7601000618627)

-------

| | |
| :--- | :--- |
| Type: | Diagnostic institution |
| Contact Detail | Röntgenstr. 1 Musterhausen 8888 CH (work) |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "Radiologieinstitut",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization",
    "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization-epr"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000618627"
  }],
  "type" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "722171005",
      "display" : "Diagnostic institution"
    }]
  }],
  "name" : "RoDiag Radiologieinstitut",
  "address" : [{
    "use" : "work",
    "line" : ["Röntgenstr.", "1"],
    "city" : "Musterhausen",
    "postalCode" : "8888",
    "country" : "CH"
  }]
}

```
