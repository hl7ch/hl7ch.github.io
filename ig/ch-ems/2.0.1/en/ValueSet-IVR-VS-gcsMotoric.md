# IVR GCS Motoric Response - CH EMS (R4) v2.0.1

## ValueSet: IVR GCS Motoric Response 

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
  "id" : "IVR-VS-gcsMotoric",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcsMotoric",
  "version" : "2.0.1",
  "name" : "GcsMotoric",
  "title" : "IVR GCS Motoric Response",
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
  "description" : "List of GCS observations of the motoric response.",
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
        "code" : "1000153",
        "display" : "Stretching"
      },
      {
        "code" : "1000154",
        "display" : "Bending"
      },
      {
        "code" : "1000155",
        "display" : "Undirected defense"
      },
      {
        "code" : "1000156",
        "display" : "Directed defense"
      },
      {
        "code" : "1000157",
        "display" : "Take orders"
      }]
    }]
  }
}

```
