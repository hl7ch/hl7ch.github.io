# CH ELM Results Chol Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Chol Org 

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
  "id" : "ch-elm-results-chol-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-chol-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsCholOrg",
  "title" : "CH ELM Results Chol Org",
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
  "description" : "The \"CH ELM Results Chol Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Chol Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "302576007",
        "display" : "Vibrio cholerae O1 classical Ogawa (organism)"
      },
      {
        "code" : "75953000",
        "display" : "Vibrio cholerae (organism)"
      },
      {
        "code" : "125048009",
        "display" : "Vibrio cholerae serogroup O139 (organism)"
      },
      {
        "code" : "62987004",
        "display" : "Vibrio cholerae, O1 (organism)"
      },
      {
        "code" : "302575006",
        "display" : "Vibrio cholerae O1 classical Inaba (organism)"
      },
      {
        "code" : "302572009",
        "display" : "Vibrio cholerae O1 El Tor Inaba (organism)"
      },
      {
        "code" : "302573004",
        "display" : "Vibrio cholerae O1 El Tor Ogawa (organism)"
      },
      {
        "code" : "415819003",
        "display" : "Vibrio cholerae, non-O1/non-O139 (organism)"
      },
      {
        "code" : "302577003",
        "display" : "Vibrio cholerae O1 classical Hikojima (organism)"
      },
      {
        "code" : "76436009",
        "display" : "Vibrio cholerae, classical biotype (organism)"
      },
      {
        "code" : "302574005",
        "display" : "Vibrio cholerae O1 El Tor Hikojima (organism)"
      },
      {
        "code" : "58735003",
        "display" : "Vibrio cholerae, El Tor biotype (organism)"
      }]
    }]
  }
}

```
