# IVR Identification Source - CH EMS (R4) v2.0.0

## ValueSet: IVR Identification Source 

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
  "id" : "IVR-VS-idSource",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-idSource",
  "version" : "2.0.0",
  "name" : "IVRVSidSource",
  "title" : "IVR Identification Source",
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
  "description" : "List of persons who identified the patient.",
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
        "code" : "116154003",
        "display" : "Patient"
      },
      {
        "code" : "125677006",
        "display" : "Relative"
      },
      {
        "code" : "14406004",
        "display" : "Police officer"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000022",
        "display" : "Witness"
      },
      {
        "code" : "1000067",
        "display" : "Identification impossible"
      }]
    }]
  }
}

```
