# CH ELM Results Geni Spec - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Geni Spec 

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
  "id" : "ch-elm-results-geni-spec",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-geni-spec",
  "version" : "1.16.0",
  "name" : "ChElmResultsGeniSpec",
  "title" : "CH ELM Results Geni Spec",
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
  "description" : "The \"CH ELM Results Geni Spec\" material group provides a curated set of codes representing specific materials. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Geni Spec\" group should refer to the provided codes to ensure they capture and report material information correctly and consistently.",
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
        "code" : "119396006",
        "display" : "Specimen from endometrium (specimen)"
      },
      {
        "code" : "119324002",
        "display" : "Specimen of unknown material (specimen)"
      },
      {
        "code" : "119395005",
        "display" : "Specimen from uterine cervix (specimen)"
      },
      {
        "code" : "258527002",
        "display" : "Anal swab (specimen)"
      },
      {
        "code" : "122575003",
        "display" : "Urine specimen (specimen)"
      },
      {
        "code" : "257261003",
        "display" : "Swab (specimen)"
      },
      {
        "code" : "119393003",
        "display" : "Specimen from urethra (specimen)"
      },
      {
        "code" : "119347001",
        "display" : "Seminal fluid specimen (specimen)"
      },
      {
        "code" : "119394009",
        "display" : "Specimen from vagina (specimen)"
      },
      {
        "code" : "119344008",
        "display" : "Specimen from genital system (specimen)"
      }]
    }]
  }
}

```
