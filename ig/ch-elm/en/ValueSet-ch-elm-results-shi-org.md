# CH ELM Results Shi Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Shi Org 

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
  "id" : "ch-elm-results-shi-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-shi-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsShiOrg",
  "title" : "CH ELM Results Shi Org",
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
  "description" : "The \"CH ELM Results Shi Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Shi Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "125020009",
        "display" : "Shigella flexneri, serovar X (organism)"
      },
      {
        "code" : "85729005",
        "display" : "Shigella flexneri (organism)"
      },
      {
        "code" : "43612004",
        "display" : "Shigella dysenteriae (organism)"
      },
      {
        "code" : "55462008",
        "display" : "Shigella boydii (organism)"
      },
      {
        "code" : "77352002",
        "display" : "Genus Shigella (organism)"
      },
      {
        "code" : "4298009",
        "display" : "Shigella sonnei (organism)"
      },
      {
        "code" : "125021008",
        "display" : "Shigella flexneri, serovar Y (organism)"
      }]
    }]
  }
}

```
