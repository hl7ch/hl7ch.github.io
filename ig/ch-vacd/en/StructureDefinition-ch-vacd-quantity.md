# CH VACD Quantity - CH VACD (R4) v7.0.0

## Data Type Profile: CH VACD Quantity 

**Usages:**

* Use this DataType Profile: [CH VACD Laboratory And Serology](StructureDefinition-ch-vacd-laboratory-serology.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-vacd|current/StructureDefinition/StructureDefinition-ch-vacd-quantity.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-vacd-quantity.csv), [Excel](../StructureDefinition-ch-vacd-quantity.xlsx), [Schematron](../StructureDefinition-ch-vacd-quantity.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-vacd-quantity",
  "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-quantity",
  "version" : "7.0.0",
  "name" : "CHVACDQuantity",
  "title" : "CH VACD Quantity",
  "status" : "active",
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
  "description" : "This profile constrains the Quantity data type to use UCUM for units.",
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
  }],
  "kind" : "complex-type",
  "abstract" : false,
  "type" : "Quantity",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Quantity",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Quantity.system",
      "path" : "Quantity.system",
      "patternUri" : "http://unitsofmeasure.org"
    }]
  }
}

```
