# CH ELM Results Component Vs (CodeSystem) - CH ELM (R4) v1.16.0

## CodeSystem: CH ELM Results Component Vs (CodeSystem) 

This Code system is referenced in the definition of the following value sets:

* [CH ELM Results Component Vs](ValueSet-ch-elm-results-component-vs.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-elm-results-component-vs",
  "url" : "http://fhir.ch/ig/ch-elm/CodeSystem/ch-elm-results-component-vs",
  "version" : "1.16.0",
  "name" : "ChElmResultsComponentVs",
  "title" : "CH ELM Results Component Vs",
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
  "description" : "This CH ELM value set includes the value set URLs as codes to map in the concept maps the leading codes.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : false,
  "content" : "complete",
  "concept" : [{
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-gene-cpe"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-gene-tb"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-antibiotic-tb"
  }]
}

```
