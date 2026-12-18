# IVR Findings Airway - CH EMS (R4) v2.0.0

## ValueSet: IVR Findings Airway 

 **References** 

* [CH EMS Observation: Airways](StructureDefinition-ch-ems-observation-airways.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-findingsAirway",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-findingsAirway",
  "version" : "2.0.0",
  "name" : "IVRVSfindingsAirway",
  "title" : "IVR Findings Airway",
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
  "description" : "List of findings on the condition of the airways.",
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
        "code" : "23875004",
        "display" : "No pathologic finding"
      },
      {
        "code" : "263821009",
        "display" : "Obstructed"
      },
      {
        "code" : "68052005",
        "display" : "Pulmonary aspiration"
      },
      {
        "code" : "52765003",
        "display" : "Intubation"
      },
      {
        "code" : "48387007",
        "display" : "Tracheostomy"
      },
      {
        "code" : "301287002",
        "display" : "Expiratory stridor"
      },
      {
        "code" : "58596002",
        "display" : "Inspiratory stridor"
      },
      {
        "code" : "17621005",
        "display" : "Normal"
      }]
    }]
  }
}

```
