# Familien Hausarzt - CH EMED (R4) v6.0.1

## Example Practitioner: Familien Hausarzt

Profile: [CH EMED Practitioner](StructureDefinition-ch-emed-practitioner.md)

Familien Hausarzt (urn:oid:2.51.1.3#GLN#7601000234438)

-------



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "FamilienHausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000234438"
  }],
  "name" : [{
    "family" : "Hausarzt",
    "given" : ["Familien"]
  }]
}

```
