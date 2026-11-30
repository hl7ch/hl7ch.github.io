# CH ELM Results Tul Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Tul Org 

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
  "id" : "ch-elm-results-tul-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-tul-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsTulOrg",
  "title" : "CH ELM Results Tul Org",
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
  "description" : "The \"CH ELM Results Tul Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Tul Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "51526001",
        "display" : "Francisella tularensis (organism)"
      },
      {
        "code" : "60502008",
        "display" : "Francisella tularensis subspecies holarctica (organism)"
      },
      {
        "code" : "91508008",
        "display" : "Francisella tularensis subspecies tularensis (organism)"
      },
      {
        "code" : "23930001",
        "display" : "Francisella tularensis subspecies mediasiatica (organism)"
      }]
    }]
  }
}

```
