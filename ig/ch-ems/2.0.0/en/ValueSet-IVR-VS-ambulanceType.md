# IVR Ambulance Type - CH EMS (R4) v2.0.0

## ValueSet: IVR Ambulance Type 

 **References** 

* [CH EMS Location: Ambulance](StructureDefinition-ch-ems-location-ambulance.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-ambulanceType",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-ambulanceType",
  "version" : "2.0.0",
  "name" : "IVRVSambulanceType",
  "title" : "IVR Ambulance Type",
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
  "description" : "List of possible rescue devices.",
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
        "code" : "83887000",
        "display" : "Rescue vehicle"
      },
      {
        "code" : "465341007",
        "display" : "Automobile ambulance"
      },
      {
        "code" : "55121009",
        "display" : "Light land transport vehicle"
      },
      {
        "code" : "469233002",
        "display" : "Helicopter ambulance"
      },
      {
        "code" : "73957001",
        "display" : "Air transport ambulance"
      }]
    }]
  }
}

```
