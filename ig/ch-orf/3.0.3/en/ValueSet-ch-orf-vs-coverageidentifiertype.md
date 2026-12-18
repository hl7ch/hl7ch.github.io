# Coverage Identifier Type - CH ORF (R4) v3.0.3

## ValueSet: Coverage Identifier Type 

 **References** 

* [CH ORF Coverage](StructureDefinition-ch-orf-coverage.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-orf-vs-coverageidentifiertype",
  "url" : "http://fhir.ch/ig/ch-orf/ValueSet/ch-orf-vs-coverageidentifiertype",
  "version" : "3.0.3",
  "name" : "ChOrfCoverageIdentifierType",
  "title" : "Coverage Identifier Type",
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
  "description" : "Value Set for CH ORF Coverage Identifier Type",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-orf/CodeSystem/ch-orf-cs-coverageidentifiertype"
    }]
  }
}

```
