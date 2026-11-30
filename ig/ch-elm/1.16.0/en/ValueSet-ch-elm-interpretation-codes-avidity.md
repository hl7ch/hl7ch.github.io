# CH ELM Interpretation Codes AVIDITY - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Interpretation Codes AVIDITY 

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
  "id" : "ch-elm-interpretation-codes-avidity",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-interpretation-codes-avidity",
  "version" : "1.16.0",
  "name" : "ChElmInterpretationCodesAvidity",
  "title" : "CH ELM Interpretation Codes AVIDITY",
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
  "description" : "This CH ELM value set includes the code for avidity interpretation code(s).",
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
        "code" : "255508009",
        "display" : "Medium (qualifier value)"
      },
      {
        "code" : "62482003",
        "display" : "Low (qualifier value)"
      },
      {
        "code" : "75540009",
        "display" : "High (qualifier value)"
      }]
    }]
  }
}

```
