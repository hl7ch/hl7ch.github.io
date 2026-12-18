# CDSS Organization - CH VACD (R4) v7.0.0

## Example Organization: CDSS Organization

Profile: [CH Core Organization](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization.html)

Immunization CDS Service (urn:oid:2.51.1.3#GLN#7601000000781)

-------

| | |
| :--- | :--- |
| Contact Detail | Mustergasse 99 Beispielen SG 9876 CH |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "CDSS-Organization",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000000781"
  }],
  "name" : "Immunization CDS Service",
  "address" : [{
    "line" : ["Mustergasse 99"],
    "city" : "Beispielen",
    "state" : "SG",
    "postalCode" : "9876",
    "country" : "CH"
  }]
}

```
