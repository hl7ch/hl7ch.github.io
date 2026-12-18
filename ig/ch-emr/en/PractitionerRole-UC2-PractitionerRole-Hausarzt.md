# UC2-PractitionerRole-Hausarzt - CH EMR (R4) v1.0.0

## Example PractitionerRole: UC2-PractitionerRole-Hausarzt

Profile: [CH IPS PractitionerRole](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitionerrole.html)

UC2 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000033): Arzt at Hausarztpraxis UC2 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000040)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [UC2 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000033)](Practitioner-UC2-Practitioner-Hausarzt.md) |
| Organization: | [Hausarztpraxis UC2 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000040)](Organization-UC2-Organization-Hausarztpraxis.md) |
| Role: | Arzt |
| Specialty: | Allgemeine Innere Medizin |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "UC2-PractitionerRole-Hausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/UC2-Practitioner-Hausarzt"
  },
  "organization" : {
    "reference" : "Organization/UC2-Organization-Hausarztpraxis"
  },
  "code" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "309343006"
    }],
    "text" : "Arzt"
  }],
  "specialty" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "419772000"
    }],
    "text" : "Allgemeine Innere Medizin"
  }]
}

```
