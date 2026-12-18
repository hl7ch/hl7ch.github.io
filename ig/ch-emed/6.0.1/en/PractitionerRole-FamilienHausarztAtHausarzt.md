# Familien Hausarzt @ Hausarzt - CH EMED (R4) v6.0.1

## Example PractitionerRole: Familien Hausarzt @ Hausarzt

Profile: [CH EMED PractitionerRole](StructureDefinition-ch-emed-practitionerrole.md)

Familien Hausarzt (urn:oid:2.51.1.3#GLN#7601000234438) at Hausarzt (urn:oid:2.51.1.3#GLN#7601000618627)

-------

| | |
| :--- | :--- |
| Practitioner: | [Familien Hausarzt (urn:oid:2.51.1.3#GLN#7601000234438)](Practitioner-FamilienHausarzt.md) |
| Organization: | [Hausarzt (urn:oid:2.51.1.3#GLN#7601000618627)](Organization-Hausarzt.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "FamilienHausarztAtHausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/FamilienHausarzt"
  },
  "organization" : {
    "reference" : "Organization/Hausarzt"
  }
}

```
