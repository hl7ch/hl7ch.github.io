# CH ELM Results Influenza Hxny Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Influenza Hxny Org 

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
  "id" : "ch-elm-results-influenza-hxny-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-influenza-hxny-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsInfluenzaHxnyOrg",
  "title" : "CH ELM Results Influenza Hxny Org",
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
  "description" : "The \"CH ELM Results Influenza Hxny Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Influenza Hxny Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "446397006",
        "display" : "Influenza A virus subtype H2 (organism)"
      },
      {
        "code" : "446645007",
        "display" : "Influenza A virus subtype H3 (organism)"
      },
      {
        "code" : "1354812007",
        "display" : "Influenza A virus subtype H1N1v (organism)"
      },
      {
        "code" : "446649001",
        "display" : "Influenza A virus subtype H9 (organism)"
      },
      {
        "code" : "772827006",
        "display" : "Influenza A virus subtype H5N1 (organism)"
      },
      {
        "code" : "446647004",
        "display" : "Influenza A virus subtype H5 (organism)"
      },
      {
        "code" : "700349009",
        "display" : "Influenza A virus subtype H10 (organism)"
      },
      {
        "code" : "446648009",
        "display" : "Influenza A virus subtype H7 (organism)"
      }]
    }]
  }
}

```
