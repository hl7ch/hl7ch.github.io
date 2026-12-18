# 6.5 Practitioner Role (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example PractitionerRole: 6.5 Practitioner Role (Recommendation Request/Response)

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Detlef Demo (urn:oid:2.51.1.3#GLN#7601000000309) at Praxis Demo (urn:oid:2.51.1.3#GLN#7601000000415)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Detlef Demo (urn:oid:2.51.1.3#GLN#7601000000309)](Practitioner-4-5-Practitioner.md) |
| Organization: | [Praxis Demo (urn:oid:2.51.1.3#GLN#7601000000415)](Organization-5-5-Organization.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "6-5-PractitionerRole",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/4-5-Practitioner"
  },
  "organization" : {
    "reference" : "Organization/5-5-Organization"
  }
}

```
