# CH ELM Results Leg Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Leg Org 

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
  "id" : "ch-elm-results-leg-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-leg-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsLegOrg",
  "title" : "CH ELM Results Leg Org",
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
  "description" : "The \"CH ELM Results Leg Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Leg Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "103465003",
        "display" : "Legionella pneumophila serogroup 3 (organism)"
      },
      {
        "code" : "89605004",
        "display" : "Legionella longbeachae (organism)"
      },
      {
        "code" : "116380009",
        "display" : "Legionella micdadei (organism)"
      },
      {
        "code" : "7527002",
        "display" : "Genus Legionella (organism)"
      },
      {
        "code" : "103463005",
        "display" : "Legionella pneumophila serogroup 1 (organism)"
      },
      {
        "code" : "113721003",
        "display" : "Legionella gormanii (organism)"
      },
      {
        "code" : "103467006",
        "display" : "Legionella pneumophila serogroup 5 (organism)"
      },
      {
        "code" : "116379006",
        "display" : "Legionella maceachernii (organism)"
      },
      {
        "code" : "131325006",
        "display" : "Legionella pneumophilia serogroup 13 (organism)"
      },
      {
        "code" : "18214000",
        "display" : "Legionella anisa (organism)"
      },
      {
        "code" : "103469009",
        "display" : "Legionella pneumophila serogroup 7 (organism)"
      },
      {
        "code" : "450611004",
        "display" : "Legionella bozemanae (organism)"
      },
      {
        "code" : "58923007",
        "display" : "Legionella cincinnatiensis (organism)"
      },
      {
        "code" : "131322009",
        "display" : "Legionella pneumophilia serogroup 10 (organism)"
      },
      {
        "code" : "131324005",
        "display" : "Legionella pneumophilia serogroup 12 (organism)"
      },
      {
        "code" : "103448007",
        "display" : "Legionella brunensis (organism)"
      },
      {
        "code" : "103464004",
        "display" : "Legionella pneumophila serogroup 2 (organism)"
      },
      {
        "code" : "103468001",
        "display" : "Legionella pneumophila serogroup 6 (organism)"
      },
      {
        "code" : "80897008",
        "display" : "Legionella pneumophila (organism)"
      }]
    }]
  }
}

```
