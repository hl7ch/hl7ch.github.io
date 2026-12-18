# Ottilie Rderplacer - CH eTOC (R4) v3.0.2

## Example Practitioner: Ottilie Rderplacer

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Ottilie Rderplacer (official) (urn:oid:2.51.1.3#GLN#7601000050717)

-------

| | |
| :--- | :--- |
| Contact Detail | * [+41 44 333 22 11](tel:+41443332211)
* [o.rderplacer@happydoctors.ch](mailto:o.rderplacer@happydoctors.ch)
 |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "ORderplacer",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000050717"
  }],
  "name" : [{
    "use" : "official",
    "family" : "Rderplacer",
    "given" : ["Ottilie"],
    "prefix" : ["Dr. med."],
    "_prefix" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-EN-qualifier",
        "valueCode" : "AC"
      }]
    }]
  }],
  "telecom" : [{
    "system" : "phone",
    "value" : "+41 44 333 22 11"
  },
  {
    "system" : "email",
    "value" : "o.rderplacer@happydoctors.ch"
  }]
}

```
