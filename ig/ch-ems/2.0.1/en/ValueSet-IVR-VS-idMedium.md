# IVR Identification Medium - CH EMS (R4) v2.0.1

## ValueSet: IVR Identification Medium 

 **References** 

* [CH EMS Extension: Identification](StructureDefinition-ch-ems-ext-identification.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-idMedium",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-idMedium",
  "version" : "2.0.1",
  "name" : "IVRVSidMedium",
  "title" : "IVR Identification Medium",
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
  "description" : "List of identification medium.",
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
        "code" : "1000053",
        "display" : "Identity card"
      },
      {
        "code" : "1000061",
        "display" : "Passport"
      },
      {
        "code" : "1000062",
        "display" : "Health insurance card"
      },
      {
        "code" : "1000063",
        "display" : "Driver license"
      },
      {
        "code" : "1000064",
        "display" : "Personal statement"
      },
      {
        "code" : "1000065",
        "display" : "Credit card"
      },
      {
        "code" : "1000066",
        "display" : "Other identification piece"
      }]
    }]
  }
}

```
