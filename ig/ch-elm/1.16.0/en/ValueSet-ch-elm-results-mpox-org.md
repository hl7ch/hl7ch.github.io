# CH ELM Results Mpox Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Mpox Org 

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
  "id" : "ch-elm-results-mpox-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-mpox-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsMpoxOrg",
  "title" : "CH ELM Results Mpox Org",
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
  "description" : "The \"CH ELM Results Mpox Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Mpox Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "258368005",
        "display" : "Group 1B (qualifier value)"
      },
      {
        "code" : "258372009",
        "display" : "Group 2B (qualifier value)"
      },
      {
        "code" : "258367000",
        "display" : "Group 1A (qualifier value)"
      },
      {
        "code" : "258371002",
        "display" : "Group 2A (qualifier value)"
      },
      {
        "code" : "1156316003",
        "display" : "Cannot be determined (qualifier value)"
      }]
    }]
  }
}

```
