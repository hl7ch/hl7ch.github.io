# IVR Transport Bedding - CH EMS (R4) v2.0.1

## ValueSet: IVR Transport Bedding 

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
  "id" : "IVR-VS-bedding",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-bedding",
  "version" : "2.0.1",
  "name" : "ECH0207bedding",
  "title" : "IVR Transport Bedding",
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
  "description" : "List of possible positions of the patient during the mission.",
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
        "code" : "423212001",
        "display" : "Trendelenburg positioning"
      },
      {
        "code" : "74964007",
        "display" : "Other"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000101",
        "display" : "Seated"
      },
      {
        "code" : "1000102",
        "display" : "Partly lying"
      },
      {
        "code" : "1000103",
        "display" : "Lying"
      },
      {
        "code" : "1000104",
        "display" : "Legs up"
      },
      {
        "code" : "1000105",
        "display" : "Legs down"
      },
      {
        "code" : "1000106",
        "display" : "Knee kick"
      },
      {
        "code" : "1000107",
        "display" : "Abdominal position"
      },
      {
        "code" : "1000108",
        "display" : "Side position left"
      },
      {
        "code" : "1000109",
        "display" : "Side position right"
      }]
    }]
  }
}

```
