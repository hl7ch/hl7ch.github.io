# CH ELM Results Maldi-tof Org - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Maldi-tof Org 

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
  "id" : "ch-elm-results-maldi-tof-org",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-maldi-tof-org",
  "version" : "1.16.0",
  "name" : "ChElmResultsMaldiTofOrg",
  "title" : "CH ELM Results Maldi-tof Org",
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
  "description" : "The \"CH ELM Results Maldi-tof Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Maldi-tof Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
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
        "code" : "21927003",
        "display" : "Bacillus anthracis (organism)"
      },
      {
        "code" : "54365000",
        "display" : "Yersinia pestis (organism)"
      }]
    }]
  }
}

```
