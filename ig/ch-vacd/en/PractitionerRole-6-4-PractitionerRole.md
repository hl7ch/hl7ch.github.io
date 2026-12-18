# 6.4 Practitioner Role (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example PractitionerRole: 6.4 Practitioner Role (Recommendation Request/Response)

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Max Muster (urn:oid:2.51.1.3#GLN#7601013000013) at CDSS Requesting Org (urn:oid:2.51.1.3#GLN#7601023000119)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [Max Muster (urn:oid:2.51.1.3#GLN#7601013000013)](Practitioner-4-4-Practitioner.md) |
| Organization: | [CDSS Requesting Org (urn:oid:2.51.1.3#GLN#7601023000119)](Organization-5-4-Organization.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "6-4-PractitionerRole",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/4-4-Practitioner"
  },
  "organization" : {
    "reference" : "Organization/5-4-Organization"
  }
}

```
