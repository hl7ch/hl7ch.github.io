# IVR Event - CH EMS (R4) v2.0.0

## ValueSet: IVR Event 

 **References** 

* [CH EMS Observation: Anamnesis Event](StructureDefinition-ch-ems-observation-anamnesisevent.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-event",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-event",
  "version" : "2.0.0",
  "name" : "IVRVSevent",
  "title" : "IVR Event",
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
  "description" : "List of types of emergency events.",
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
        "code" : "39104002",
        "display" : "Illness"
      },
      {
        "code" : "52684005",
        "display" : "Assault"
      },
      {
        "code" : "19440001",
        "display" : "Explosion"
      },
      {
        "code" : "80032004",
        "display" : "Fire"
      },
      {
        "code" : "1912002",
        "display" : "Fall"
      },
      {
        "code" : "17542004",
        "display" : "Work accident"
      },
      {
        "code" : "57701003",
        "display" : "Sports Accident"
      },
      {
        "code" : "1631000175102",
        "display" : "Patient not asked"
      },
      {
        "code" : "79573009",
        "display" : "Household Accident"
      },
      {
        "code" : "418161006",
        "display" : "Vehicle accident"
      },
      {
        "code" : "74964007",
        "display" : "Other"
      },
      {
        "code" : "261665006",
        "display" : "Unknown"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000058",
        "display" : "No information"
      }]
    }]
  }
}

```
