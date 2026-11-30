# CH ELM Status - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Status 

 **References** 

* [Status of the processing of the document](StructureDefinition-ch-ext-elm-status.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-elm-status",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-status",
  "version" : "1.16.0",
  "name" : "ChElmStatus",
  "title" : "CH ELM Status",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-11-30T10:14:23+00:00",
  "publisher" : "Federal Office of Public Health FOPH",
  "contact" : [{
    "name" : "Federal Office of Public Health FOPH",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.bag.admin.ch/bag/en/home/das-bag/kontakt-standort.html"
    }]
  }],
  "description" : "This CH ELM value set includes the codes for the laboratory specialities.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://hl7.org/fhir/task-status",
      "version" : "4.0.1",
      "concept" : [{
        "code" : "in-progress",
        "display" : "In Progress"
      },
      {
        "code" : "failed",
        "display" : "Failed"
      },
      {
        "code" : "completed",
        "display" : "Completed"
      }]
    }]
  }
}

```
