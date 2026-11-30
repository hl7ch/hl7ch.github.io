# CH ELM Results Gene Tb - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Gene Tb 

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
  "id" : "ch-elm-results-component-gene-tb",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-gene-tb",
  "version" : "1.16.0",
  "name" : "ChElmResultsComponentGeneTb",
  "title" : "CH ELM Results Gene Tb",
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
  "description" : "The \"CH ELM Results Gene Tb\" group provides a curated set of codes representing specific genotypes. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Gene Tb\" group should refer to the provided codes to ensure they capture and report antibiotic information correctly and consistently",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "46246-5",
        "display" : "Mycobacterium tuberculosis katG gene isoniazid high level resistance mutation [Identifier] by Molecular method"
      },
      {
        "code" : "46244-0",
        "display" : "Mycobacterium tuberculosis complex rpoB gene rifAMPin resistance mutation identified by Molecular method"
      },
      {
        "code" : "46245-7",
        "display" : "Mycobacterium tuberculosis pncA gene pyrazinamide resistance mutation [Identifier] by Molecular method"
      },
      {
        "code" : "46247-3",
        "display" : "Mycobacterium tuberculosis embB gene ethambutol resistance mutation [Identifier] by Molecular method"
      },
      {
        "code" : "63072-3",
        "display" : "Mycobacterium tuberculosis inhA gene isoniazid low level resistance mutation [Presence] by Molecular method"
      }]
    }]
  }
}

```
