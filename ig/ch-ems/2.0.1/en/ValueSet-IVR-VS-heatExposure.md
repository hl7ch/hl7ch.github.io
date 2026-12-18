# IVR Heat Exposure - CH EMS (R4) v2.0.1

## ValueSet: IVR Heat Exposure 

 **References** 

* [CH EMS Observation: Heat Exposure](StructureDefinition-ch-ems-observation-heatexposure.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-heatExposure",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-heatExposure",
  "version" : "2.0.1",
  "name" : "IVRVSheatExposure",
  "title" : "IVR Heat Exposure",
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
  "description" : "List of degrees of burning.",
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
        "code" : "1000149",
        "display" : "Third-degree burn"
      },
      {
        "code" : "1000148",
        "display" : "Second-degree burn"
      },
      {
        "code" : "1000147",
        "display" : "First-degree burn"
      }]
    }]
  }
}

```
