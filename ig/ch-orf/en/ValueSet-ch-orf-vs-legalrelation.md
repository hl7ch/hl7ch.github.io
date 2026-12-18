# Legal Relation - CH ORF (R4) v3.0.3

## ValueSet: Legal Relation 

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
  "id" : "ch-orf-vs-legalrelation",
  "url" : "http://fhir.ch/ig/ch-orf/ValueSet/ch-orf-vs-legalrelation",
  "version" : "3.0.3",
  "name" : "ChOrfVSLegalRelation",
  "title" : "Legal Relation",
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
  "description" : "Value Set for Legal Relation",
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
        "code" : "373068000",
        "display" : "Undetermined (qualifier value)"
      },
      {
        "code" : "58626002",
        "display" : "Legal guardian (person)"
      }]
    }]
  }
}

```
