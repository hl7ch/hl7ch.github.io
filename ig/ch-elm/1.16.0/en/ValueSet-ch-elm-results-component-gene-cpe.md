# CH ELM Results Gene Cpe - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Gene Cpe 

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
  "id" : "ch-elm-results-component-gene-cpe",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-component-gene-cpe",
  "version" : "1.16.0",
  "name" : "ChElmResultsComponentGeneCpe",
  "title" : "CH ELM Results Gene Cpe",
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
  "description" : "The \"CH ELM Results Gene Cpe\" group provides a curated set of codes representing specific genotypes. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Gene Cpe\" group should refer to the provided codes to ensure they capture and report antibiotic information correctly and consistently",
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
        "code" : "85829-0",
        "display" : "Carbapenem resistance blaSPM gene [Presence] by Molecular method"
      },
      {
        "code" : "85823-3",
        "display" : "Carbapenem resistance blaGES gene [Presence] by Molecular method"
      },
      {
        "code" : "85826-6",
        "display" : "Carbapenem resistance blaOXA-24-like gene [Presence] by Molecular method"
      },
      {
        "code" : "73982-1",
        "display" : "Carbapenem resistance blaNDM gene [Presence] by Molecular method"
      },
      {
        "code" : "LP113695-3",
        "display" : "Carbapenem resistance genes"
      },
      {
        "code" : "105029-3",
        "display" : "Bacterial Carbapenem resistance blaOXA24/40 gene [Presence] by Molecular method"
      },
      {
        "code" : "85827-4",
        "display" : "Carbapenem resistance bla OXA-48-like gene [Presence] by Molecular method"
      },
      {
        "code" : "101123-8",
        "display" : "Bacterial carbapenem resistance blaIMI gene [Presence] by Molecular method"
      },
      {
        "code" : "85825-8",
        "display" : "Carbapenem resistance blaOXA-23-like gene [Presence] by Molecular method"
      },
      {
        "code" : "85501-5",
        "display" : "Carbapenem resistance blaVIM gene [Presence] by Molecular method"
      },
      {
        "code" : "85498-4",
        "display" : "Carbapenem resistance blaIMP gene [Presence] by Molecular method"
      },
      {
        "code" : "85828-2",
        "display" : "Carbapenem resistance blaOXA-58-like gene [Presence] by Molecular method"
      },
      {
        "code" : "49617-4",
        "display" : "Carbapenem resistance blaKPC gene [Presence] by Molecular method"
      },
      {
        "code" : "85833-2",
        "display" : "Carbapenem resistance blaGIM gene [Presence] by Molecular method"
      }]
    }]
  }
}

```
