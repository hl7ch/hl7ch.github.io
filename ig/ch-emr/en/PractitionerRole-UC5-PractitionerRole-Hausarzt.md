# UC5-PractitionerRole-Hausarzt - CH EMR (R4) v1.0.0

## Example PractitionerRole: UC5-PractitionerRole-Hausarzt

Profile: [CH IPS PractitionerRole](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitionerrole.html)

UC5 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000095): Arzt at Hausarztpraxis UC5 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000101)

-------

| | |
| :--- | :--- |
| Active: | true |
| Practitioner: | [UC5 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000095)](Practitioner-UC5-Practitioner-Hausarzt.md) |
| Organization: | [Hausarztpraxis UC5 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000101)](Organization-UC5-Organization-Hausarztpraxis.md) |
| Role: | Arzt |
| Specialty: | Allgemeine Innere Medizin |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "UC5-PractitionerRole-Hausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
  },
  "active" : true,
  "practitioner" : {
    "reference" : "Practitioner/UC5-Practitioner-Hausarzt"
  },
  "organization" : {
    "reference" : "Organization/UC5-Organization-Hausarztpraxis"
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
