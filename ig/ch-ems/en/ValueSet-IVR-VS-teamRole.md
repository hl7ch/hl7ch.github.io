# IVR Team Role - CH EMS (R4) v2.0.0

## ValueSet: IVR Team Role 

 **References** 

* [CH EMS Extension: Team Role](StructureDefinition-ch-ems-ext-teamrole.md)
* [CH EMS PractitionerRole](StructureDefinition-ch-ems-practitionerrole.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-teamRole",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-teamRole",
  "version" : "2.0.0",
  "name" : "IVRVSteamRole",
  "title" : "IVR Team Role",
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
  "description" : "List of the crew member's role.",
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
        "code" : "28411006",
        "display" : "Neonatologist"
      },
      {
        "code" : "224549000",
        "display" : "Neonatal nurse"
      },
      {
        "code" : "308040008",
        "display" : "pilot"
      },
      {
        "code" : "133932002",
        "display" : "Caregiver"
      },
      {
        "code" : "309343006",
        "display" : "Physician"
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
        "code" : "74964007",
        "display" : "Other"
      },
      {
        "code" : "62247001",
        "display" : "family doctor"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000138",
        "display" : "Flight assistant"
      },
      {
        "code" : "1000013",
        "display" : "Driver"
      },
      {
        "code" : "1000014",
        "display" : "Trainee"
      },
      {
        "code" : "1000016",
        "display" : "Attending doctor"
      },
      {
        "code" : "1000020",
        "display" : "Apprentice"
      },
      {
        "code" : "1000021",
        "display" : "Security force"
      }]
    }]
  }
}

```
