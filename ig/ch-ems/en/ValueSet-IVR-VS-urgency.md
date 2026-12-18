# IVR Urgency - CH EMS (R4) v2.0.1

## ValueSet: IVR Urgency 

 **References** 

* [CH EMS Encounter](StructureDefinition-ch-ems-encounter.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-urgency",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-urgency",
  "version" : "2.0.1",
  "name" : "Urgency",
  "title" : "IVR Urgency",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:51:14+00:00",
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
  "description" : "List of the mission's priorities.",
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
        "code" : "1000007",
        "display" : "With siren"
      },
      {
        "code" : "1000008",
        "display" : "Without siren"
      }]
    }]
  }
}

```
