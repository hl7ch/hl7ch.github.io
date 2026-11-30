# CH ELM Results Tub Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Tub Org 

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
  "id" : "ch-elm-results-tub-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-tub-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsTubOrg",
  "title" : "CH ELM Results Tub Org",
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
  "description" : "The \"CH ELM Results Tub Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Tub Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "113861009",
        "display" : "Mycobacterium tuberculosis (organism)"
      },
      {
        "code" : "113858008",
        "display" : "Mycobacterium tuberculosis complex (organism)"
      },
      {
        "code" : "51320008",
        "display" : "Mycobacterium africanum (organism)"
      },
      {
        "code" : "27142009",
        "display" : "Mycobacterium bovis (organism)"
      },
      {
        "code" : "33610009",
        "display" : "BCG variant of Mycobacterium bovis (organism)"
      },
      {
        "code" : "430579009",
        "display" : "Mycobacterium caprae (organism)"
      },
      {
        "code" : "110379001",
        "display" : "Mycobacterium, non-tuberculosis (organism)"
      }]
    }]
  }
}

```
