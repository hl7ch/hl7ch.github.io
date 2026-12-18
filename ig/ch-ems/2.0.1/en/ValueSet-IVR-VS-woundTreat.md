# IVR Wound Treatment - CH EMS (R4) v2.0.1

## ValueSet: IVR Wound Treatment 

 **References** 

* [CH EMS Procedure: Wound Treatment](StructureDefinition-ch-ems-procedure-woundtreatment.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-woundTreat",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-woundTreat",
  "version" : "2.0.1",
  "name" : "IVRVSwoundTreat",
  "title" : "IVR Wound Treatment",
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
  "description" : "List of wound treatment types.",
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
        "code" : "386028003",
        "display" : "patch"
      },
      {
        "code" : "9458007",
        "display" : "Elastic bandage"
      },
      {
        "code" : "38141007",
        "display" : "Tourniquet"
      }]
    }]
  }
}

```
