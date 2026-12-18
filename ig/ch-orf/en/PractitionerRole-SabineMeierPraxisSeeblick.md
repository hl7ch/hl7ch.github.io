# Sabine Meier @ Praxis Seeblick - CH ORF (R4) v3.0.3

## Example PractitionerRole: Sabine Meier @ Praxis Seeblick

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Sabine Meier (urn:oid:2.51.1.3#GLN#7601000618627) at Praxis Seeblick

-------

| | |
| :--- | :--- |
| Practitioner: | [Sabine Meier (urn:oid:2.51.1.3#GLN#7601000618627)](Practitioner-SabineMeier.md) |
| Organization: | [Praxis Seeblick](Organization-PraxisSeeblick.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "SabineMeierPraxisSeeblick",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/SabineMeier"
  },
  "organization" : {
    "reference" : "Organization/PraxisSeeblick"
  }
}

```
