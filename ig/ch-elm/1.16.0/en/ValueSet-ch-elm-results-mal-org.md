# CH ELM Results Mal Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Mal Org 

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
  "id" : "ch-elm-results-mal-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-mal-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsMalOrg",
  "title" : "CH ELM Results Mal Org",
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
  "description" : "The \"CH ELM Results Mal Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Mal Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "30020004",
        "display" : "Plasmodium falciparum (organism)"
      },
      {
        "code" : "74746009",
        "display" : "Plasmodium vivax (organism)"
      },
      {
        "code" : "49918008",
        "display" : "Plasmodium knowlesi (organism)"
      },
      {
        "code" : "786826006",
        "display" : "Plasmodium ovale or Plasmodium vivax (finding)"
      },
      {
        "code" : "18508006",
        "display" : "Plasmodium ovale (organism)"
      },
      {
        "code" : "56395006",
        "display" : "Plasmodium malariae (organism)"
      },
      {
        "code" : "34706006",
        "display" : "Plasmodium (organism)"
      }]
    }]
  }
}

```
