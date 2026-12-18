# IVR Pretreatment Type - CH EMS (R4) v2.0.0

## ValueSet: IVR Pretreatment Type 

 **References** 

* [CH EMS Procedure: Pretreatment](StructureDefinition-ch-ems-procedure-pretreatment.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-preTreatType",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-preTreatType",
  "version" : "2.0.0",
  "name" : "PreTreatType",
  "title" : "IVR Pretreatment Type",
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
  "description" : "List of types of pretreatment.",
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
        "code" : "373784005",
        "display" : "Dispensing medication"
      },
      {
        "code" : "260413007",
        "display" : "None"
      },
      {
        "code" : "386308007",
        "display" : "First aid"
      },
      {
        "code" : "266700009",
        "display" : "Ventilation Assistance"
      },
      {
        "code" : "89666000",
        "display" : "Cardiopulmonary resuscitation"
      },
      {
        "code" : "19257004",
        "display" : "Defibrillator"
      },
      {
        "code" : "74964007",
        "display" : "Other"
      }]
    }]
  }
}

```
