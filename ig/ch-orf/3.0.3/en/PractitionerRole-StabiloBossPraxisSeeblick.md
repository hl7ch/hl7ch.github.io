# Stabilo Boss @ Praxis Seeblick - CH ORF (R4) v3.0.3

## Example PractitionerRole: Stabilo Boss @ Praxis Seeblick

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Stabilo Boss at Praxis Seeblick

-------

| | |
| :--- | :--- |
| Practitioner: | [Stabilo Boss](Practitioner-StabiloBoss.md) |
| Organization: | [Praxis Seeblick](Organization-PraxisSeeblick.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "StabiloBossPraxisSeeblick",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/StabiloBoss"
  },
  "organization" : {
    "reference" : "Organization/PraxisSeeblick"
  }
}

```
