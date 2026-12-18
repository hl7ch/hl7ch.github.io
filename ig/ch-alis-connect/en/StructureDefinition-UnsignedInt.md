# CH ALIS Data Type UnsignedInt - CH ALIS Connect (R4) v1.0.0

## Logical Model: CH ALIS Data Type UnsignedInt 

**Usages:**

* Use this Logical Model: [CH ALIS Leistungsschnittstelle - Header](StructureDefinition-Header.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-alis-connect|current/StructureDefinition/StructureDefinition-UnsignedInt.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-UnsignedInt.csv), [Excel](../StructureDefinition-UnsignedInt.xlsx) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "UnsignedInt",
  "extension" : [{
    "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-namespace",
    "valueUri" : "noNamespace"
  }],
  "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/UnsignedInt",
  "version" : "1.0.0",
  "name" : "ChAlisDataTypeUnsignedInt",
  "title" : "CH ALIS Data Type UnsignedInt",
  "status" : "active",
  "date" : "2026-12-18T06:47:43+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "Data Type UnsignedInt",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "kind" : "logical",
  "abstract" : false,
  "type" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/UnsignedInt",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Base",
  "derivation" : "specialization",
  "differential" : {
    "element" : [{
      "id" : "UnsignedInt",
      "path" : "UnsignedInt",
      "short" : "CH ALIS Data Type UnsignedInt",
      "definition" : "UnsignedInt"
    },
    {
      "id" : "UnsignedInt.data",
      "path" : "UnsignedInt.data",
      "representation" : ["xmlText"],
      "short" : "UnsignedInt",
      "definition" : "UnsignedInt",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "unsignedInt"
      }]
    }]
  }
}

```
