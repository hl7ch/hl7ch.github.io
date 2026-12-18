# Entry Conflict Codes - CH VACD (R4) v7.0.0

## ValueSet: Entry Conflict Codes 

 **References** 

* [CH VACD Extension Merging Conflict Entry Reference](StructureDefinition-ch-vacd-ext-merging-conflict-entry-reference.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-entry-conflict-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-entry-conflict-vs",
  "version" : "7.0.0",
  "name" : "CHVACDEntryConflictCode",
  "title" : "Entry Conflict Codes",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T10:51:05+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    },
    {
      "system" : "email",
      "value" : "tc@hl7.ch",
      "use" : "work"
    }]
  }],
  "description" : "The codes for declaring document entry conflicts",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-entry-conflict-cs",
      "concept" : [{
        "code" : "duplicate",
        "display" : "duplicate",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Duplikat"
        },
        {
          "language" : "fr-CH",
          "value" : "doublon"
        },
        {
          "language" : "it-CH",
          "value" : "duplicato"
        },
        {
          "language" : "rm-CH",
          "value" : "duplicat"
        },
        {
          "language" : "en-US",
          "value" : "duplicate"
        }]
      }]
    }]
  }
}

```
