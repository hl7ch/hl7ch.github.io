# Copy Receiver Sabine Meier @ Praxis Seeblick - CH ORF (R4) v3.0.3

## Example PractitionerRole: Copy Receiver Sabine Meier @ Praxis Seeblick

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Sabine Meier at Praxis Seeblick

-------

| | |
| :--- | :--- |
| Practitioner: | [Sabine Meier](Practitioner-CopyReceiverSabineMeier.md) |
| Organization: | [Praxis Seeblick](Organization-CopyReceiverPraxisSeeblick.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "CopyReceiverSabineMeierPraxisSeeblick",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/CopyReceiverSabineMeier"
  },
  "organization" : {
    "reference" : "Organization/CopyReceiverPraxisSeeblick"
  }
}

```
