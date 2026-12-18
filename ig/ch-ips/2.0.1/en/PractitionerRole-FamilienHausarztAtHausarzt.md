# UC 1.1: Familien Hausarzt @ Hausarzt - CH IPS (R4) v2.0.1

## Example PractitionerRole: UC 1.1: Familien Hausarzt @ Hausarzt

Profile: [CH IPS PractitionerRole](StructureDefinition-ch-ips-practitionerrole.md)

Familien Hausarzt (urn:oid:2.51.1.3#GLN#7601000121219) at Hausarzt (urn:oid:2.51.1.3#GLN#7601000121219)

-------

| | |
| :--- | :--- |
| Practitioner: | [Familien Hausarzt (urn:oid:2.51.1.3#GLN#7601000121219)](Practitioner-FamilienHausarzt.md) |
| Organization: | [Hausarzt (urn:oid:2.51.1.3#GLN#7601000121219)](Organization-Hausarzt.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "FamilienHausarztAtHausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/FamilienHausarzt"
  },
  "organization" : {
    "reference" : "Organization/Hausarzt"
  }
}

```
