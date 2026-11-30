# CH ELM Interpretation Codes Vs (CodeSystem) - CH ELM (R4) v1.16.0

## CodeSystem: CH ELM Interpretation Codes Vs (CodeSystem) 

This Code system is referenced in the definition of the following value sets:

* [CH ELM Interpretation Codes Vs](ValueSet-ch-elm-interpretation-codes-vs.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-elm-interpretation-codes-vs",
  "url" : "http://fhir.ch/ig/ch-elm/CodeSystem/ch-elm-interpretation-codes-vs",
  "version" : "1.16.0",
  "name" : "ChElmInterpretationCodesVs",
  "title" : "CH ELM Interpretation Codes Vs",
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
  "description" : "The codes contained in this code system represent URLs of value sets that can be used as target codes in ConceptMaps. These value sets define the codes that are permitted to indicate the observation interpretation in relation to the leading code.",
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
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-avidity"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-neg"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-pos"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-pos-neg"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-res"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-res-sus"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-sero"
  },
  {
    "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-titer"
  }]
}

```
