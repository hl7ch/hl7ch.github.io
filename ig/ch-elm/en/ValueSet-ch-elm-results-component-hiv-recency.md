# CH ELM Results HIV Recency - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results HIV Recency 

 **References** 

* [CH ELM Observation Results for HIV Recency Testing (strict)](StructureDefinition-ch-elm-observation-results-hiv-recency-strict.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-elm-results-component-hiv-recency",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-hiv-recency",
  "version" : "1.16.0",
  "name" : "ChElmResultsComponentHivRecency",
  "title" : "CH ELM Results HIV Recency",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-11-30T10:22:50+00:00",
  "publisher" : "Federal Office of Public Health FOPH",
  "contact" : [{
    "name" : "Federal Office of Public Health FOPH",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.bag.admin.ch/bag/en/home/das-bag/kontakt-standort.html"
    }]
  }],
  "description" : "The \"CH ELM Results HIV Recency\" group provides a curated set codes needed to capture and report HIV recency test results.",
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
        "code" : "118040000",
        "display" : "Measurement of Human immunodeficiency virus 1 glycoprotein 120 antibody (procedure)"
      },
      {
        "code" : "118044009",
        "display" : "Measurement of Human immunodeficiency virus 1 glycoprotein 41 antibody (procedure)"
      },
      {
        "code" : "118052007",
        "display" : "Measurement of Human immunodeficiency virus 1 protein 31 antibody (procedure)"
      },
      {
        "code" : "117749009",
        "display" : "Measurement of Human immunodeficiency virus 1 protein 24 antibody (procedure)"
      },
      {
        "code" : "118047002",
        "display" : "Measurement of Human immunodeficiency virus 1 protein 17 antibody (procedure)"
      },
      {
        "code" : "118062000",
        "display" : "Measurement of Human immunodeficiency virus 2 glycoprotein 105 antibody (procedure)"
      },
      {
        "code" : "118067006",
        "display" : "Measurement of Human immunodeficiency virus 2 glycoprotein 36 antibody (procedure)"
      }]
    }]
  }
}

```
