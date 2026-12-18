# CH ALIS PersonTyp ValueSet - CH ALIS Connect (R4) v1.0.0

## ValueSet: CH ALIS PersonTyp ValueSet 

 **References** 

* [CH ALIS ChargeItem Profile](StructureDefinition-ch-alis-connect-chargeitem.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-alis-connect-persontyp",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ValueSet/ch-alis-connect-persontyp",
  "version" : "1.0.0",
  "name" : "ChAlisPersonTyp",
  "title" : "CH ALIS PersonTyp ValueSet",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "This value set defines the PersonTyp.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-persontyp",
      "concept" : [{
        "code" : "ResponsiblePhysician"
      },
      {
        "code" : "ProvidingPhysician"
      },
      {
        "code" : "TreatingPhysician"
      },
      {
        "code" : "FeePhysician"
      },
      {
        "code" : "AssistingPhysician1"
      },
      {
        "code" : "AssistingPhysician2"
      },
      {
        "code" : "AssistingPhysician3"
      },
      {
        "code" : "AssistingPhysician4"
      },
      {
        "code" : "AssistingPhysician5"
      },
      {
        "code" : "AssistingPhysician6"
      },
      {
        "code" : "AssistingPhysician7"
      },
      {
        "code" : "AssistingPhysician8"
      },
      {
        "code" : "AssistingPhysician9"
      }]
    }]
  }
}

```
