# CH ELM Interpretation Codes Vs - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Interpretation Codes Vs 

 **References** 

This value set is not used here; it may be used elsewhere (e.g. specifications and/or implementations that use this content)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-elm-interpretation-codes-vs",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-vs",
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
  "description" : "This CH ELM value set includes the value set URLs as interpretation codes to map in the concept maps the leading codes.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-elm/CodeSystem/ch-elm-interpretation-codes-vs",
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
    }]
  }
}

```
