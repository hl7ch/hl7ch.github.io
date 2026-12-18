# Resuscitation status - CH EMR (R4) v1.0.0

## ValueSet: Resuscitation status 

 **References** 

* [CH Emergency Record Flag Resuscitation Decision](StructureDefinition-ch-emr-flag-resuscitation-decision.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-resuscitation-status-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-resuscitation-status-vs",
  "version" : "1.0.0",
  "name" : "ChEmrResuscitationStatusVS",
  "title" : "Resuscitation status",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-04-18",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Coded resuscitation status values based on SNOMED CT, including all descendants of 365870005 (Finding of resuscitation status).",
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
      "filter" : [{
        "property" : "concept",
        "op" : "is-a",
        "value" : "365870005"
      }]
    }]
  }
}

```
