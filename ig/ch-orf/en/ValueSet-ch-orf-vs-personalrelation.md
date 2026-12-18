# Personal Relation - CH ORF (R4) v3.0.3

## ValueSet: Personal Relation 

 **References** 

* [CH ORF Initiator](StructureDefinition-ch-orf-initiator.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-orf-vs-personalrelation",
  "url" : "http://fhir.ch/ig/ch-orf/ValueSet/ch-orf-vs-personalrelation",
  "version" : "3.0.3",
  "name" : "ChOrfVsPersonalRelation",
  "title" : "Personal Relation",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:31:02+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Value Set for Personal Relation",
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
        "code" : "66089001",
        "display" : "Daughter (person)"
      },
      {
        "code" : "65616008",
        "display" : "Son (person)"
      },
      {
        "code" : "127849001",
        "display" : "Husband (person)"
      },
      {
        "code" : "127850001",
        "display" : "Wife (person)"
      },
      {
        "code" : "394921008",
        "display" : "Cohabitee (person)"
      },
      {
        "code" : "70924004",
        "display" : "Brother (person)"
      },
      {
        "code" : "27733009",
        "display" : "Sister (person)"
      },
      {
        "code" : "72705000",
        "display" : "Mother (person)"
      },
      {
        "code" : "66839005",
        "display" : "Father (person)"
      },
      {
        "code" : "48385004",
        "display" : "Acquaintance (person)"
      }]
    }]
  }
}

```
