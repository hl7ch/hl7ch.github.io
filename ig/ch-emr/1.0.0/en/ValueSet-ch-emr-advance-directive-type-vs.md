# Advance Directive Type - CH EMR (R4) v1.0.0

## ValueSet: Advance Directive Type 

 **References** 

* [CH Emergency Record Advance Directive DocumentReference](StructureDefinition-ch-emr-documentreference-advance-directive.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-advance-directive-type-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-advance-directive-type-vs",
  "version" : "1.0.0",
  "name" : "ChEmrAdvanceDirectiveTypeVS",
  "title" : "Advance Directive Type",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-05-26",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Types of advance directives and emergency medical orders.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "75320-2"
      },
      {
        "code" : "42348-3"
      },
      {
        "code" : "93037-0"
      }]
    }]
  }
}

```
