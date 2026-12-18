# IVR Violence Result - CH EMS (R4) v2.0.0

## ValueSet: IVR Violence Result 

 **References** 

* [CH EMS Extension: Violence](StructureDefinition-ch-ems-ext-violence.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-violenceResult",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-violenceResult",
  "version" : "2.0.0",
  "name" : "IVRVSviolenceResult",
  "title" : "IVR Violence Result",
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
  "description" : "List of the consequences of violence against emergency service personnel.",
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
        "code" : "260413007",
        "display" : "None"
      },
      {
        "code" : "52684005",
        "display" : "Assault"
      },
      {
        "code" : "74964007",
        "display" : "Other"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000094",
        "display" : "Obstruction of mission"
      },
      {
        "code" : "1000093",
        "display" : "Violation of personal integrity"
      },
      {
        "code" : "1000092",
        "display" : "Property damage"
      }]
    }]
  }
}

```
