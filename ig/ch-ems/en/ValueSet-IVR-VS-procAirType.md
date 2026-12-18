# IVR Procedure Airway Type - CH EMS (R4) v2.0.1

## ValueSet: IVR Procedure Airway Type 

 **References** 

* [CH EMS Procedure: Airways](StructureDefinition-ch-ems-procedure-airways.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-procAirType",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-procAirType",
  "version" : "2.0.1",
  "name" : "IVRVSprocAirType",
  "title" : "IVR Procedure Airway Type",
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
  "description" : "List of procedures for securing the airway.",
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
        "code" : "52765003",
        "display" : "Intubation"
      },
      {
        "code" : "230040009",
        "display" : "Airway suctioning"
      },
      {
        "code" : "710971000",
        "display" : "Maintaining airway clearance"
      },
      {
        "code" : "232666000",
        "display" : "Jaw thrust"
      },
      {
        "code" : "706177004",
        "display" : "Inhalation therapy device"
      }]
    }]
  }
}

```
