# IVR Recovery Aid - CH EMS (R4) v2.0.0

## ValueSet: IVR Recovery Aid 

 **References** 

* [CH EMS Procedure: Transportation](StructureDefinition-ch-ems-procedure-transportation.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-actRecovAid",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-actRecovAid",
  "version" : "2.0.0",
  "name" : "ActRecovAid",
  "title" : "IVR Recovery Aid",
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
  "description" : "List of tools used during the rescue and transportation of the patient.",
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
        "code" : "156009",
        "display" : "Spine board"
      },
      {
        "code" : "63562005",
        "display" : "Cervical collar"
      },
      {
        "code" : "89149003",
        "display" : "Stretcher"
      },
      {
        "code" : "257389003",
        "display" : "Lap belt"
      },
      {
        "code" : "74964007",
        "display" : "Other"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000085",
        "display" : "Vacuum pillow"
      },
      {
        "code" : "1000086",
        "display" : "Vacuum mattress"
      },
      {
        "code" : "1000087",
        "display" : "Carrying chair"
      },
      {
        "code" : "1000088",
        "display" : "KED system"
      },
      {
        "code" : "1000089",
        "display" : "Sam Splint"
      },
      {
        "code" : "1000090",
        "display" : "Sam Sling"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "und ähnliche Baby-Transport-Systeme"
        }],
        "code" : "1000091",
        "display" : "Maxi Cosi"
      }]
    }]
  }
}

```
