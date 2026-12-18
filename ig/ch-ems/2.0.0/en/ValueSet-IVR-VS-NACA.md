# IVR NACA - CH EMS (R4) v2.0.0

## ValueSet: IVR NACA 

 **References** 

* [CH EMS Observation: NACA](StructureDefinition-ch-ems-observation-naca.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-NACA",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-NACA",
  "version" : "2.0.0",
  "name" : "NACA",
  "title" : "IVR NACA",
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
  "description" : "List of NACA score states.",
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
        "code" : "0",
        "display" : "Keine Verletzung oder Erkrankung"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "keine ärztliche Intervention erforderlich"
        }],
        "code" : "I",
        "display" : "Geringfügige Störung"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Ambulante ärztliche Abklärung, in der Regel aber keine notarztlichen Massnahmen erforderlich"
        }],
        "code" : "II",
        "display" : "Leichte bis mässig schwere Störung"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "nicht lebensbedrohlich; Stationäre Behandlung erforderlich, häufig auch notärztliche Massnahmen vor Ort"
        }],
        "code" : "III",
        "display" : "Mässige bis schwere Störung"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "kurzfristige Entwicklung einer Lebensbedrohung kann nicht ausgeschlossen werden; in den überwiegenden Fällen ist eine notärtzliche Versorgung notwendig"
        }],
        "code" : "IV",
        "display" : "Schwere Störung, lebensbedrohlich"
      },
      {
        "code" : "NACA-V",
        "display" : "Akute Lebensgefahr"
      },
      {
        "code" : "VI",
        "display" : "Reanimation"
      },
      {
        "code" : "VII",
        "display" : "Tod"
      }]
    }]
  }
}

```
