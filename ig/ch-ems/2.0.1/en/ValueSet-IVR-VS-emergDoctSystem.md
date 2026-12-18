# IVR Emergency Doctor System - CH EMS (R4) v2.0.1

## ValueSet: IVR Emergency Doctor System 

 **References** 

* [CH EMS Extension: Emergency Doctor System](StructureDefinition-ch-ems-ext-emergencydoctorsystem.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-emergDoctSystem",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-emergDoctSystem",
  "version" : "2.0.1",
  "name" : "EmergDoctSystem",
  "title" : "IVR Emergency Doctor System",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:46:58+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    }]
  }],
  "description" : "List of types of emergency doctor systems.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "immutable" : false,
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000004",
        "display" : "Residential EMS"
      },
      {
        "code" : "1000005",
        "display" : "Pickup by EMS"
      },
      {
        "code" : "1000006",
        "display" : "Rendezvous"
      }]
    }]
  }
}

```
