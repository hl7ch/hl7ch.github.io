# IVR Transport Reason - CH EMS (R4) v2.0.0

## ValueSet: IVR Transport Reason 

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
  "id" : "IVR-VS-transReason",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-transReason",
  "version" : "2.0.0",
  "name" : "IVRVStransReason",
  "title" : "IVR Transport Reason",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:51:20+00:00",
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
  "description" : "List of triggers for a mission.",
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
        "code" : "1000110",
        "display" : "Emergency mission"
      },
      {
        "code" : "1000111",
        "display" : "Relocation"
      },
      {
        "code" : "1000112",
        "display" : "Shuttle for emergency doctor"
      },
      {
        "code" : "1000113",
        "display" : "Incubator transport"
      },
      {
        "code" : "1000114",
        "display" : "Neonatology mission"
      },
      {
        "code" : "1000003",
        "display" : "Stand-by mission"
      },
      {
        "code" : "1000115",
        "display" : "Return transport"
      },
      {
        "code" : "1000116",
        "display" : "Intervention mission police"
      },
      {
        "code" : "1000117",
        "display" : "Self-referral"
      },
      {
        "code" : "1000118",
        "display" : "Stretcher mission"
      },
      {
        "code" : "1000119",
        "display" : "Mission for partner"
      },
      {
        "code" : "1000120",
        "display" : "Involuntary commitment"
      },
      {
        "code" : "1000121",
        "display" : "Service on place"
      },
      {
        "code" : "1000122",
        "display" : "Referral by doctor"
      },
      {
        "code" : "1000123",
        "display" : "Refusal of transport"
      }]
    }]
  }
}

```
