# IVR Formation - CH EMS (R4) v2.0.1

## ValueSet: IVR Formation 

 **References** 

* [CH EMS Practitioner](StructureDefinition-ch-ems-practitioner.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-formation",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-formation",
  "version" : "2.0.1",
  "name" : "IVRVSformation",
  "title" : "IVR Formation",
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
  "description" : "List of the formation of rescue personnel.",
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
        "code" : "397897005",
        "display" : "Paramedic"
      },
      {
        "code" : "159738005",
        "display" : "Ambulanceman"
      },
      {
        "code" : "309294001",
        "display" : "Accident and Emergency doctor"
      },
      {
        "code" : "309445003",
        "display" : "Anesthetic nurse"
      },
      {
        "code" : "309453006",
        "display" : "Registered midwife"
      },
      {
        "code" : "106292003",
        "display" : "Professional nurse"
      },
      {
        "code" : "224535009",
        "display" : "Registered nurse"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000010",
        "display" : "Paramedic-on-training"
      },
      {
        "code" : "1000011",
        "display" : "Ambulanceman-on-training"
      }]
    }]
  }
}

```
