# PractitionerRole example for immunization - CH Core (R4) v7.0.0

## Example PractitionerRole: PractitionerRole example for immunization

Profile: [CH Core PractitionerRole](StructureDefinition-ch-core-practitionerrole.md)

Allzeit Bereit (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Allzeit Bereit (urn:oid:2.51.1.3#GLN#7601888888884)](Practitioner-ImmunizationAuthorExample.md) |
| Organization: | [Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)](Organization-ImmunizationOrganizationExample.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "ImmunizationPractitionerRoleExample",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/ImmunizationAuthorExample"
  },
  "organization" : {
    "reference" : "Organization/ImmunizationOrganizationExample"
  }
}

```
