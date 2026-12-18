# Hans Röntgen @ Kantonsspital - CH ORF (R4) v3.0.3

## Example PractitionerRole: Hans Röntgen @ Kantonsspital

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Hans Röntgen (urn:oid:2.51.1.3#GLN#7601000201041) at Kantonsspital

-------

| | |
| :--- | :--- |
| Practitioner: | [Hans Röntgen (urn:oid:2.51.1.3#GLN#7601000201041)](Practitioner-HansRoentgen.md) |
| Organization: | [Kantonsspital](Organization-Kantonsspital.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "HansRoentgenKantonsspital",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/HansRoentgen"
  },
  "organization" : {
    "reference" : "Organization/Kantonsspital"
  }
}

```
