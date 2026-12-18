# IVR Vigilanz (AVPU) - CH EMS (R4) v2.0.0

## ValueSet: IVR Vigilanz (AVPU) 

 **References** 

* [CH EMS Observation: AVPU](StructureDefinition-ch-ems-observation-avpu.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-vigilanzAvpu",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-vigilanzAvpu",
  "version" : "2.0.0",
  "name" : "Vigilanzavpu",
  "title" : "IVR Vigilanz (AVPU)",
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
  "description" : "List of the states of vigilance of a patient (AVPU).",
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
        "code" : "A",
        "display" : "Wach, ansprechbar und orientiert"
      },
      {
        "code" : "V",
        "display" : "Reaktion nur bei lauter Ansprache"
      },
      {
        "code" : "P",
        "display" : "Reaktion nur auf Schmerzreiz"
      },
      {
        "code" : "U",
        "display" : "Nicht ansprechbar, bewusstlos"
      }]
    }]
  }
}

```
