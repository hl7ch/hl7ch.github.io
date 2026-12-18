# UC4-PractitionerRole-Hausarzt - CH EMR (R4) v1.0.0

## Example PractitionerRole: UC4-PractitionerRole-Hausarzt

Profile: [CH IPS PractitionerRole](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitionerrole.html)

UC4 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000071): Arzt at Hausarztpraxis UC4 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000088)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [UC4 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000071)](Practitioner-UC4-Practitioner-Hausarzt.md) |
| Organization: | [Hausarztpraxis UC4 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000088)](Organization-UC4-Organization-Hausarztpraxis.md) |
| Role: | Arzt |
| Specialty: | Allgemeine Innere Medizin |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "UC4-PractitionerRole-Hausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/UC4-Practitioner-Hausarzt"
  },
  "organization" : {
    "reference" : "Organization/UC4-Organization-Hausarztpraxis"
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
