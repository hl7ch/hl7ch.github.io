# CH EMR Advance Directive Reference - CH EMR (R4) v1.0.0

## Extension: CH EMR Advance Directive Reference 

**Context of Use**

**Usage info**

**Usages:**

* Use this Extension: [CH Emergency Record Flag Resuscitation Decision](StructureDefinition-ch-emr-flag-resuscitation-decision.md)
* Examples for this Extension: [Bundle/EX-Bundle](Bundle-EX-Bundle.md), [Bundle/UC1-Bundle-emr-MusterMax](Bundle-UC1-Bundle-emr-MusterMax.md), [Flag/EX-Resuscitation](Flag-EX-Resuscitation.md) and [Flag/UC1-Flag-Resuscitation](Flag-UC1-Flag-Resuscitation.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-emr|current/StructureDefinition/StructureDefinition-ch-emr-advance-directive-reference.json)

### Formal Views of Extension Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-emr-advance-directive-reference.csv), [Excel](../StructureDefinition-ch-emr-advance-directive-reference.xlsx), [Schematron](../StructureDefinition-ch-emr-advance-directive-reference.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-emr-advance-directive-reference",
  "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
  "version" : "1.0.0",
  "name" : "ChEmrAdvanceDirectiveReference",
  "title" : "CH EMR Advance Directive Reference",
  "status" : "active",
  "date" : "2026-12-18T11:13:24+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Links a Flag to the advance directive(s) the flagged information is based on, either as DocumentReference (the directive document) or as Consent (a structured representation of the directive). FHIR R4 Flag has no element for referencing supporting information, so this extension is used.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  }],
  "kind" : "complex-type",
  "abstract" : false,
  "context" : [{
    "type" : "element",
    "expression" : "Flag"
  }],
  "type" : "Extension",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Extension",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Extension",
      "path" : "Extension"
    },
    {
      "id" : "Extension.extension",
      "path" : "Extension.extension",
      "max" : "0"
    },
    {
      "id" : "Extension.url",
      "path" : "Extension.url",
      "fixedUri" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference"
    },
    {
      "id" : "Extension.value[x]",
      "path" : "Extension.value[x]",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference-advance-directive",
        "http://hl7.org/fhir/StructureDefinition/Consent"]
      }]
    }]
  }
}

```
