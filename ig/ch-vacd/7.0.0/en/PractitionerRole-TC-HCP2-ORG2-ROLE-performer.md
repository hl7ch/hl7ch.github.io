# TC HCP2 ORG2 Role Performer - CH VACD (R4) v7.0.0

## Example PractitionerRole: TC HCP2 ORG2 Role Performer

Profile: [CH Core PractitionerRole EPR](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole-epr.html)

Gabriela Meier (urn:oid:2.51.1.3#GLN#7601999999998) at Praxis Dr. G. Meier (urn:oid:2.51.1.3#GLN#7601999999912)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Gabriela Meier (urn:oid:2.51.1.3#GLN#7601999999998)](Practitioner-TC-HCP2-C2.md) |
| Organization: | [Praxis Dr. G. Meier (urn:oid:2.51.1.3#GLN#7601999999912)](Organization-TC-ORG2.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "TC-HCP2-ORG2-ROLE-performer",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole-epr"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/TC-HCP2-C2"
  },
  "organization" : {
    "reference" : "Organization/TC-ORG2"
  }
}

```
