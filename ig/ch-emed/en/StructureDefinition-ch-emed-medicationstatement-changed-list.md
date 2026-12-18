# CH EMED MedicationStatement Changed (LIST) - CH EMED (R4) v6.0.1

## Resource Profile: CH EMED MedicationStatement Changed (LIST) 

**Usages:**

* Refer to this Profile: [CH EMED Medication List Composition](StructureDefinition-ch-emed-composition-medicationlist.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-emed|current/StructureDefinition/StructureDefinition-ch-emed-medicationstatement-changed-list.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-emed-medicationstatement-changed-list.csv), [Excel](../StructureDefinition-ch-emed-medicationstatement-changed-list.xlsx), [Schematron](../StructureDefinition-ch-emed-medicationstatement-changed-list.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-emed-medicationstatement-changed-list",
  "url" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-changed-list",
  "version" : "6.0.1",
  "name" : "CHEMEDMedicationStatementChangedList",
  "title" : "CH EMED MedicationStatement Changed (LIST)",
  "status" : "active",
  "date" : "2026-12-18T06:12:17+00:00",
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
    }]
  }],
  "description" : "Definition of the changed medication statement for the medication list document",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "workflow",
    "uri" : "http://hl7.org/fhir/workflow",
    "name" : "Workflow Pattern"
  },
  {
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  },
  {
    "identity" : "w5",
    "uri" : "http://hl7.org/fhir/fivews",
    "name" : "FiveWs Pattern Mapping"
  },
  {
    "identity" : "v2",
    "uri" : "http://hl7.org/v2",
    "name" : "HL7 v2 Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "MedicationStatement",
  "baseDefinition" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-changed",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "MedicationStatement",
      "path" : "MedicationStatement",
      "short" : "CH EMED MedicationStatement Changed (LIST)"
    },
    {
      "id" : "MedicationStatement.extension:parentDocument",
      "path" : "MedicationStatement.extension",
      "sliceName" : "parentDocument",
      "short" : "Reference to the parent document",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Extension",
        "profile" : ["http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-ext-pharmaceuticaladvice"]
      }]
    },
    {
      "id" : "MedicationStatement.extension:authorDocument",
      "path" : "MedicationStatement.extension",
      "sliceName" : "authorDocument",
      "short" : "Author of the original document if different from the author of the medical decision, see also 'Guidance - Authorship'",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Extension",
        "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-author"]
      }]
    }]
  }
}

```
