# CH ELM Results Sal Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Sal Org 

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
  "id" : "ch-elm-results-sal-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-sal-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsSalOrg",
  "title" : "CH ELM Results Sal Org",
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
  "description" : "The \"CH ELM Results Sal Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Sal Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "85908006",
        "display" : "Salmonella Paratyphi B (organism)"
      },
      {
        "code" : "79128009",
        "display" : "Salmonella Paratyphi A (organism)"
      },
      {
        "code" : "5595000",
        "display" : "Salmonella Typhi"
      },
      {
        "code" : "1179072002",
        "display" : "Salmonella group C (organism)"
      },
      {
        "code" : "73525009",
        "display" : "Salmonella Enteritidis (organism)"
      },
      {
        "code" : "398467008",
        "display" : "Salmonella group O:4 (organism)"
      },
      {
        "code" : "32488009",
        "display" : "Salmonella Paratyphi C (organism)"
      },
      {
        "code" : "27268008",
        "display" : "Genus Salmonella (organism)"
      },
      {
        "code" : "1179032006",
        "display" : "Salmonella group D (organism)"
      },
      {
        "code" : "50136005",
        "display" : "Salmonella Typhimurium (organism)"
      }]
    }]
  }
}

```
