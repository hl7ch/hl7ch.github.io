# Ottilie Rderplacer@Happy Doctors - CH eTOC (R4) v3.0.2

## Example PractitionerRole: Ottilie Rderplacer@Happy Doctors

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Ottilie Rderplacer (official) (urn:oid:2.51.1.3#GLN#7601000050717) at Praxis Happy Docotors

-------

| | |
| :--- | :--- |
| Practitioner: | [Ottilie Rderplacer (official) (urn:oid:2.51.1.3#GLN#7601000050717)](Practitioner-ORderplacer.md) |
| Organization: | [Praxis Happy Docotors](Organization-HappyDoctors.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "ORderplacerHappyDoctors",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/ORderplacer"
  },
  "organization" : {
    "reference" : "Organization/HappyDoctors"
  }
}

```
