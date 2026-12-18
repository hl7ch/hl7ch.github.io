# CH EPREG VS: Fetal Position - CH EPREG (R4) v1.0.1

## ValueSet: CH EPREG VS: Fetal Position 

 **References** 

* [CH EPREG Observation (Child): Fetal Position](StructureDefinition-ch-epreg-observation-fetal-position.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "fetal-position",
  "url" : "http://fhir.ch/ig/ch-epreg/ValueSet/fetal-position",
  "version" : "1.0.1",
  "name" : "FetalPosition",
  "title" : "CH EPREG VS: Fetal Position",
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
  "description" : "This value set includes SNOMED CT codes for fetal positions.",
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
        "code" : "70028003",
        "display" : "Vertex presentation (finding)"
      },
      {
        "code" : "6096002",
        "display" : "Breech presentation (finding)"
      },
      {
        "code" : "73161006",
        "display" : "Transverse lie (disorder)"
      }]
    }]
  }
}

```
