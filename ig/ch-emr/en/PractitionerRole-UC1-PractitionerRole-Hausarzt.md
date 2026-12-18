# UC1-PractitionerRole-Hausarzt - CH EMR (R4) v1.0.0

## Example PractitionerRole: UC1-PractitionerRole-Hausarzt

Profile: [CH IPS PractitionerRole](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitionerrole.html)

UC1 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000019): Arzt at Hausarztpraxis UC1 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000026)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [UC1 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000019)](Practitioner-UC1-Practitioner-Hausarzt.md) |
| Organization: | [Hausarztpraxis UC1 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000026)](Organization-UC1-Organization-Hausarztpraxis.md) |
| Role: | Arzt |
| Specialty: | Allgemeine Innere Medizin |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "UC1-PractitionerRole-Hausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/UC1-Practitioner-Hausarzt"
  },
  "organization" : {
    "reference" : "Organization/UC1-Organization-Hausarztpraxis"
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
