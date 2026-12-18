# IVR Pulse Result - CH EMS (R4) v2.0.0

## ValueSet: IVR Pulse Result 

 **References** 

* [CH EMS Observation: Heart Rate](StructureDefinition-ch-ems-observation-heartrate.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-pulesResult",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-pulesResult",
  "version" : "2.0.0",
  "name" : "IVRVSpulesResult",
  "title" : "IVR Pulse Result",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:45:43+00:00",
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
  "description" : "List of pulse findings.",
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
        "code" : "397829000",
        "display" : "Asystole"
      },
      {
        "code" : "3424008",
        "display" : "Tachycardia"
      },
      {
        "code" : "48867003",
        "display" : "Bradycardia"
      }]
    }]
  }
}

```
