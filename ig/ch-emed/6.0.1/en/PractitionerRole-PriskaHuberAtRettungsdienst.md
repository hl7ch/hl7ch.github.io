# Priska Huber @ Rettungsdienst - CH EMED (R4) v6.0.1

## Example PractitionerRole: Priska Huber @ Rettungsdienst

Profile: [CH EMED PractitionerRole](StructureDefinition-ch-emed-practitionerrole.md)

Priska Huber (urn:oid:2.51.1.3#GLN#7601000121219) at Rettungsdienst (urn:oid:2.51.1.3#GLN#7601000000514)

-------

| | |
| :--- | :--- |
| Practitioner: | [Priska Huber (urn:oid:2.51.1.3#GLN#7601000121219)](Practitioner-PriskaHuber.md) |
| Organization: | [Rettungsdienst (urn:oid:2.51.1.3#GLN#7601000000514)](Organization-Rettungsdienst.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "PriskaHuberAtRettungsdienst",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/PriskaHuber"
  },
  "organization" : {
    "reference" : "Organization/Rettungsdienst"
  }
}

```
