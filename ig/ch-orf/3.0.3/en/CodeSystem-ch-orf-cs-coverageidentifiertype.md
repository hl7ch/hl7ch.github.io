# Coverage Identifier Type CodeSystem - CH ORF (R4) v3.0.3

## CodeSystem: Coverage Identifier Type CodeSystem 

This Code system is referenced in the definition of the following value sets:

* [Coverage Identifier Type](ValueSet-ch-orf-vs-coverageidentifiertype.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-orf-cs-coverageidentifiertype",
  "url" : "http://fhir.ch/ig/ch-orf/CodeSystem/ch-orf-cs-coverageidentifiertype",
  "version" : "3.0.3",
  "name" : "ChOrfCoverageIdentifierType",
  "title" : "Coverage Identifier Type CodeSystem",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:29:18+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Code System for CH ORF Coverage Identifier Type",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "count" : 5,
  "concept" : [{
    "code" : "VeKa",
    "display" : "Insurance Card Number"
  },
  {
    "code" : "Claim",
    "display" : "Claim Number"
  },
  {
    "code" : "Other",
    "display" : "Other Identifier"
  },
  {
    "code" : "IV",
    "display" : "IV-Verfügungsnummer"
  },
  {
    "code" : "MV",
    "display" : "MV-Versichertennummer"
  }]
}

```
