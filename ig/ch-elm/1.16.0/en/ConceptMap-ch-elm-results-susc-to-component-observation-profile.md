# CH ELM Results Susceptibility To Component Observation Profile - CH ELM (R4) v1.16.0

## ConceptMap: CH ELM Results Susceptibility To Component Observation Profile 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "ch-elm-results-susc-to-component-observation-profile",
  "url" : "http://fhir.ch/ig/ch-elm/ConceptMap/ch-elm-results-susc-to-component-observation-profile",
  "version" : "1.16.0",
  "name" : "ChElmResultsSuscToComponentObservationProfile",
  "title" : "CH ELM Results Susceptibility To Component Observation Profile",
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
  "description" : "This CH ELM concept map specifies the ValuesSet for component.code for each leading code.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "sourceCanonical" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-laboratory-observation-susc",
  "targetCanonical" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-observation-profile-vs",
  "group" : [{
    "source" : "http://loinc.org",
    "target" : "http://fhir.ch/ig/ch-elm/CodeSystem/ch-elm-observation-profile-vs",
    "element" : [{
      "code" : "29579-0",
      "display" : "Mycobacterial susceptibility panel by Method for Slow-growing mycobacteria",
      "target" : [{
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-component-conc",
        "equivalence" : "relatedto"
      }]
    }]
  }]
}

```
