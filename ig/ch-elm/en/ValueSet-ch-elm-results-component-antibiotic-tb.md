# CH ELM Results Antibiotic Tb - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Antibiotic Tb 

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
  "id" : "ch-elm-results-component-antibiotic-tb",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-antibiotic-tb",
  "version" : "1.16.0",
  "name" : "ChElmResultsComponentAntibioticTb",
  "title" : "CH ELM Results Antibiotic Tb",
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
  "description" : "The \"ch elm results antibiotic tb\" group provides a curated set of codes representing specific antibiotics. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"ch elm results antibiotic tb\" group should refer to the provided codes to ensure they capture and report antibiotic information correctly and consistently",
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
        "code" : "18934-0",
        "display" : "Isoniazid [Susceptibility]"
      },
      {
        "code" : "18921-7",
        "display" : "Ethambutol [Susceptibility]"
      },
      {
        "code" : "18974-6",
        "display" : "rifAMPin [Susceptibility]"
      },
      {
        "code" : "18973-8",
        "display" : "Pyrazinamide [Susceptibility]"
      }]
    }]
  }
}

```
