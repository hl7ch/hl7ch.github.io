# Doris Ataenterer@Happy Doctors - CH eTOC (R4) v3.0.2

## Example PractitionerRole: Doris Ataenterer@Happy Doctors

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Doris Ataenterer at Praxis Happy Docotors

-------

| | |
| :--- | :--- |
| Practitioner: | [Doris Ataenterer](Practitioner-DAtaenterer.md) |
| Organization: | [Praxis Happy Docotors](Organization-HappyDoctors.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "DAtaentererHappyDoctors",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/DAtaenterer"
  },
  "organization" : {
    "reference" : "Organization/HappyDoctors"
  }
}

```
