# CH ELM Results Completion Vs - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Completion Vs 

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
  "id" : "ch-elm-results-completion-vs",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-completion-vs",
  "version" : "1.16.0",
  "name" : "ChElmResultsCompletionVs",
  "title" : "CH ELM Results Completion Vs",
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
  "description" : "This CH ELM value set includes the value set URLs as codes to map in the concept maps the leading codes, which must be completed with additional codes.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-elm/CodeSystem/ch-elm-results-completion-vs",
      "concept" : [{
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-complete-spec"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-geni-spec"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-lis-spec"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-sterile-spec"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-bru-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-camp-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-chol-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-cjd-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-diph-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-haem-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-hanta-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-influenza-hxny-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-leg-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-lis-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-mal-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-maldi-tof-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-mea-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-men-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-mpox-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-pneu-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-sal-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-sal-org-complete"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-shi-nent-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-shi-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-tub-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-tul-org"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-virus-cult-org"
      }]
    }]
  }
}

```
