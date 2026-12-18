# 6.1 Practitioner Role - CH VACD (R4) v7.0.0

## Example PractitionerRole: 6.1 Practitioner Role

Profile: [CH Core PractitionerRole EPR](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole-epr.html)

Allzeit Bereit (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Allzeit Bereit (urn:oid:2.51.1.3#GLN#7601888888884)](Practitioner-4-1-Practitioner.md) |
| Organization: | [Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)](Organization-5-1-Organization.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "6-1-PractitionerRole",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole-epr"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/4-1-Practitioner"
  },
  "organization" : {
    "reference" : "Organization/5-1-Organization"
  }
}

```
