# Schreib Kraft @ Gruppenpraxis CH - CH Core (R4) v7.0.0

## Example PractitionerRole: Schreib Kraft @ Gruppenpraxis CH

Profile: [CH Core PractitionerRole](StructureDefinition-ch-core-practitionerrole.md)

Schreib Kraft (official) (urn:oid:2.999.1.2.3.4#0812763) at Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601000201041)

-------

| | |
| :--- | :--- |
| Practitioner: | [Schreib Kraft (official) (urn:oid:2.999.1.2.3.4#0812763)](Practitioner-SchreibKraft.md) |
| Organization: | [Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601000201041)](Organization-GruppenpraxisCH.md) |



## Resource Content

```json
{
  "resourceType" : "PractitionerRole",
  "id" : "SchreibKraftAtGruppenpraxisCH",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"]
  },
  "practitioner" : {
    "reference" : "Practitioner/SchreibKraft"
  },
  "organization" : {
    "reference" : "Organization/GruppenpraxisCH"
  }
}

```
