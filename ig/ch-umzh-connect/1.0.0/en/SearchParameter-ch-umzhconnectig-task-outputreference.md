# ch-umzhconnectig-task-outputreference - CH UMZH Connect IG (R4) v1.0.0

## SearchParameter: ch-umzhconnectig-task-outputreference 



## Resource Content

```json
{
  "resourceType" : "SearchParameter",
  "id" : "ch-umzhconnectig-task-outputreference",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-SearchParameter.copyright",
    "valueMarkdown" : "CC0-1.0"
  }],
  "url" : "http://fhir.ch/ig/ch-umzh-connect/SearchParameter/ch-umzhconnectig-task-outputreference",
  "version" : "1.0.0",
  "name" : "ch-umzhconnectig-task-outputreference",
  "status" : "active",
  "date" : "2026-12-18T09:31:12+00:00",
  "publisher" : "UMZH Connect Team",
  "contact" : [{
    "name" : "UMZH Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://umzhconnect.ch/"
    }]
  }],
  "description" : "Custom search parameter for Task.output.valueReference",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "code" : "output-value-reference",
  "base" : ["Task"],
  "type" : "reference",
  "expression" : "Task.output.value.ofType(Reference)",
  "multipleAnd" : true
}

```
