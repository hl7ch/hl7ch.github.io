# TC HCP3 ORG1 Role Author in C1 - CH VACD (R4) v7.0.0

## Example PractitionerRole: TC HCP3 ORG1 Role Author in C1

Profile: [CH Core PractitionerRole EPR](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole-epr.html)

Macht Gesund (urn:oid:2.51.1.3#GLN#7601077777777) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Macht Gesund (urn:oid:2.51.1.3#GLN#7601077777777)](Practitioner-TC-HCP3-C1.md) |
| Organization: | [Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](Organization-TC-ORG1.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "TC-HCP3-ORG1-ROLE-author",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole-epr"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/TC-HCP3-C1"
  },
  "organization" : {
    "reference" : "Organization/TC-ORG1"
  }
}

```
