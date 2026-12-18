# CH EPREG Document - CH EPREG (R4) v1.0.1

## Resource Profile: CH EPREG Document 

**Usages:**

* This Profile is not used by any profiles in this Specification

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-epreg|current/StructureDefinition/StructureDefinition-ch-epreg-document.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-epreg-document.csv), [Excel](../StructureDefinition-ch-epreg-document.xlsx), [Schematron](../StructureDefinition-ch-epreg-document.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-epreg-document",
  "url" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-document",
  "version" : "1.0.1",
  "name" : "ChEpregDocument",
  "title" : "CH EPREG Document",
  "status" : "active",
  "date" : "2026-12-18T07:06:39+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "This profile constrains the Bundle resource to represent the pregnancy passport.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "v2",
    "uri" : "http://hl7.org/v2",
    "name" : "HL7 v2 Mapping"
  },
  {
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  },
  {
    "identity" : "cda",
    "uri" : "http://hl7.org/v3/cda",
    "name" : "CDA (R2)"
  },
  {
    "identity" : "w5",
    "uri" : "http://hl7.org/fhir/fivews",
    "name" : "FiveWs Pattern Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "Bundle",
  "baseDefinition" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-document-epr|7.0.0",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Bundle",
      "path" : "Bundle",
      "short" : "CH EPREG Document"
    },
    {
      "id" : "Bundle.entry",
      "path" : "Bundle.entry",
      "min" : 2
    },
    {
      "id" : "Bundle.entry:Composition",
      "path" : "Bundle.entry",
      "sliceName" : "Composition"
    },
    {
      "id" : "Bundle.entry:Composition.resource",
      "path" : "Bundle.entry.resource",
      "type" : [{
        "code" : "Composition",
        "profile" : ["http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-composition"],
        "_profile" : [{
          "extension" : [{
            "url" : "http://hl7.org/fhir/tools/StructureDefinition/type-profile-constraints",
            "valueCode" : "partial"
          }]
        }]
      }]
    },
    {
      "id" : "Bundle.entry:Patient",
      "path" : "Bundle.entry",
      "sliceName" : "Patient",
      "min" : 1
    },
    {
      "id" : "Bundle.entry:Observation",
      "path" : "Bundle.entry",
      "sliceName" : "Observation",
      "min" : 0,
      "max" : "*"
    },
    {
      "id" : "Bundle.entry:Observation.resource",
      "path" : "Bundle.entry.resource",
      "min" : 1,
      "type" : [{
        "code" : "Resource",
        "profile" : ["http://hl7.org/fhir/StructureDefinition/Observation"]
      }]
    }]
  }
}

```
