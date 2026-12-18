# IVR Diagnosis Type - CH EMS (R4) v2.0.1

## ValueSet: IVR Diagnosis Type 

 **References** 

* [CH EMS Observation: Diagnosis](StructureDefinition-ch-ems-observation-diagnosis.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-diagType",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-diagType",
  "version" : "2.0.1",
  "name" : "IVRVSdiagType",
  "title" : "IVR Diagnosis Type",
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
  "description" : "List of types of diagnosis.",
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
        "code" : "47965005",
        "display" : "differential diagnosis"
      },
      {
        "code" : "14657009",
        "display" : "established diagnosis"
      },
      {
        "code" : "2931005",
        "display" : "probable diagnosis"
      },
      {
        "code" : "5558000",
        "display" : "Working diagnosis"
      }]
    }]
  }
}

```
