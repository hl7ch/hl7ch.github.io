# 6.3 Practitioner Role - CH VACD (R4) v7.0.0

## Example PractitionerRole: 6.3 Practitioner Role

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Max Muster (urn:oid:2.51.1.3#GLN#7601000000316) at Praxis Muster (urn:oid:2.51.1.3#GLN#7601000000514)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Max Muster (urn:oid:2.51.1.3#GLN#7601000000316)](Practitioner-4-3-Practitioner.md) |
| Organization: | [Praxis Muster (urn:oid:2.51.1.3#GLN#7601000000514)](Organization-5-3-Organization.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "6-3-PractitionerRole",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/4-3-Practitioner"
  },
  "organization" : {
    "reference" : "Organization/5-3-Organization"
  }
}

```
