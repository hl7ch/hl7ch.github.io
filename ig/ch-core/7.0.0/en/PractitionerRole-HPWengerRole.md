# Hanspeter Wenger @ Spital Seeblick - CH Core (R4) v7.0.0

## Example PractitionerRole: Hanspeter Wenger @ Spital Seeblick

Profile: [CH Core PractitionerRole EPR](StructureDefinition-ch-core-practitionerrole-epr.md)

Hanspeter Wenger (urn:oid:2.51.1.3#GLN#7601000050717): Physician at Spital Seeblick (Hospital) (urn:oid:2.51.1.3#GLN#7601000618306)

-------

| | |
| :--- | :--- |
| Practitioner: | [Hanspeter Wenger (urn:oid:2.51.1.3#GLN#7601000050717)](Practitioner-HanspeterWengerByBFH.md) |
| Organization: | [Spital Seeblick (Hospital) (urn:oid:2.51.1.3#GLN#7601000618306)](Organization-SpitalSeeblick.md) |
| Role: | Physician |
| Specialty: | General medical practitioner |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "HPWengerRole",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole-epr"]
  },
  "practitioner" : {
    "reference" : "Practitioner/HanspeterWengerByBFH"
  },
  "organization" : {
    "reference" : "Organization/SpitalSeeblick"
  },
  "code" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "309343006",
      "display" : "Physician"
    }]
  }],
  "specialty" : [{
    "coding" : [{
      "system" : "urn:oid:2.16.756.5.30.1.127.3.5",
      "code" : "1040",
      "display" : "General medical practitioner"
    }]
  }]
}

```
