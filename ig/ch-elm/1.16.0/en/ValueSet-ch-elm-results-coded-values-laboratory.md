# CH ELM Results Coded Values Laboratory - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Coded Values Laboratory 

 **References** 

* [CH ELM Observation Results: Laboratory](StructureDefinition-ch-elm-observation-results-laboratory.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-elm-results-coded-values-laboratory",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-coded-values-laboratory",
  "version" : "1.16.0",
  "name" : "ChElmResultsCodedValuesLaboratory",
  "title" : "CH ELM Results Coded Values Laboratory",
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
  "description" : "This CH ELM value set includes the codes for the laboratory test results (presence/absence).",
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
        "code" : "10828004",
        "display" : "Positive (qualifier value)"
      },
      {
        "code" : "260385009",
        "display" : "Negative (qualifier value)"
      }]
    }]
  }
}

```
