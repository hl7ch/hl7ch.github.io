# CH ELM Observation Profile Vs - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Observation Profile Vs 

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
  "id" : "ch-elm-observation-profile-vs",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-observation-profile-vs",
  "version" : "1.16.0",
  "name" : "ChElmObservationProfileVs",
  "title" : "CH ELM Observation Profile Vs",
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
  "description" : "This CH ELM value set includes the profile URLs as codes to map in the concept maps the leading codes, which specify how the observation value must be provided.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-elm/CodeSystem/ch-elm-observation-profile-vs",
      "concept" : [{
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-txt"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-rto"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-geno"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-hiv-rec"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-component-cpe-txt"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-component-conc"
      },
      {
        "code" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-pq-ab"
      }]
    }]
  }
}

```
