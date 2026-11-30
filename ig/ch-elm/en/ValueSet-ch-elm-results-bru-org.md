# CH ELM Results Bru Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Bru Org 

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
  "id" : "ch-elm-results-bru-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-bru-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsBruOrg",
  "title" : "CH ELM Results Bru Org",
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
  "description" : "The \"CH ELM Results Bru Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Bru Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "72829003",
        "display" : "Brucella melitensis (organism)"
      },
      {
        "code" : "38025008",
        "display" : "Brucella canis (organism)"
      },
      {
        "code" : "24224000",
        "display" : "Brucella abortus (organism)"
      },
      {
        "code" : "48317004",
        "display" : "Brucella suis (organism)"
      },
      {
        "code" : "26250004",
        "display" : "Genus Brucella (organism)"
      }]
    }]
  }
}

```
