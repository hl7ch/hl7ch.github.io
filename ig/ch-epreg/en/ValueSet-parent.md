# CH EPREG VS: Parent - CH EPREG (R4) v1.0.1

## ValueSet: CH EPREG VS: Parent 

 **References** 

* [CH EPREG RelatedPerson: Parent](StructureDefinition-ch-epreg-relatedperson-parent.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "parent",
  "url" : "http://fhir.ch/ig/ch-epreg/ValueSet/parent",
  "version" : "1.0.1",
  "name" : "Parent",
  "title" : "CH EPREG VS: Parent",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T07:06:39+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "This value set includes SNOMED CT codes for the type of parent.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "9947008",
        "display" : "Natural father (person)"
      }]
    }]
  }
}

```
