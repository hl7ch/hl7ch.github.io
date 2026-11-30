# SearchParameter-ch-elm-status - CH ELM (R4) v1.16.0

## SearchParameter: SearchParameter-ch-elm-status 



## Resource Content

```json
{
  "resourceType" : "SearchParameter",
  "id" : "SearchParameter-ch-elm-status",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-SearchParameter.copyright",
    "valueMarkdown" : "CC0-1.0"
  }],
  "url" : "http://fhir.ch/ig/ch-elm/SearchParameter/SearchParameter-ch-elm-status",
  "version" : "1.16.0",
  "name" : "elmstatus",
  "status" : "active",
  "date" : "2026-11-30T10:14:23+00:00",
  "publisher" : "Federal Office of Public Health FOPH",
  "contact" : [{
    "name" : "Federal Office of Public Health FOPH",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.bag.admin.ch/bag/en/home/das-bag/kontakt-standort.html"
    }]
  }],
  "description" : "Status of the processing of the document referenced by the DocumentReference",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "code" : "elm-status",
  "base" : ["DocumentReference"],
  "type" : "token",
  "expression" : "DocumentReference.extension.where(url='http://fhir.ch/ig/ch-elm/StructureDefinition/ch-ext-elm-status').value",
  "xpathUsage" : "normal",
  "multipleAnd" : true
}

```
