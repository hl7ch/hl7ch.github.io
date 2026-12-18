# IVR Offender - CH EMS (R4) v2.0.1

## ValueSet: IVR Offender 

 **References** 

* [CH EMS Extension: Violence](StructureDefinition-ch-ems-ext-violence.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-offender",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-offender",
  "version" : "2.0.1",
  "name" : "IVRVSoffender",
  "title" : "IVR Offender",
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
  "description" : "List of types of attackers on the rescue staff.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "125677006",
        "display" : "Relative"
      },
      {
        "code" : "116154003",
        "display" : "Patient"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000079",
        "display" : "Crowd"
      },
      {
        "code" : "1000080",
        "display" : "Person, unknown"
      },
      {
        "code" : "1000081",
        "display" : "Person, known"
      }]
    }]
  }
}

```
