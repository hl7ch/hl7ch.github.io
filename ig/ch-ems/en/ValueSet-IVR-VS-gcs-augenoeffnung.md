# IVR GCS Eye Opening - CH EMS (R4) v2.0.0

## ValueSet: IVR GCS Eye Opening 

 **References** 

* [CH EMS Observation: GCS](StructureDefinition-ch-ems-observation-gcs.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-gcs-augenoeffnung",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcs-augenoeffnung",
  "version" : "2.0.0",
  "name" : "GcsAugenoeffnung",
  "title" : "IVR GCS Eye Opening",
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
  "description" : "List of GCS observations of the eye opening.",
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
        "code" : "260389003",
        "display" : "No reaction"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000150",
        "display" : "On pain stimulus"
      },
      {
        "code" : "1000151",
        "display" : "On request"
      },
      {
        "code" : "1000152",
        "display" : "Spontaneous"
      }]
    }]
  }
}

```
