# Otto Rderfiller@Happy Hospital - CH eTOC (R4) v3.0.2

## Example PractitionerRole: Otto Rderfiller@Happy Hospital

Profile: [CH Core PractitionerRole](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitionerrole.html)

Otto Rderfiller (official) at Innere Medizin Klinik Happy Hospital

-------

| | |
| :--- | :--- |
| Practitioner: | [Otto Rderfiller (official)](Practitioner-ORderfiller.md) |
| Organization: | [Innere Medizin Klinik Happy Hospital](Organization-HappyHospital.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "ORderfillerHappyHospital",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/ORderfiller"
  },
  "organization" : {
    "reference" : "Organization/HappyHospital"
  }
}

```
