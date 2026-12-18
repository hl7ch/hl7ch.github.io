# CH ALIS Data Type Date - CH ALIS Connect (R4) v1.0.0

## Logical Model: CH ALIS Data Type Date 

**Usages:**

* Use this Logical Model: [CH ALIS Leistungsschnittstelle - Visit](StructureDefinition-Visit.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-alis-connect|current/StructureDefinition/StructureDefinition-Date.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-Date.csv), [Excel](../StructureDefinition-Date.xlsx) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "Date",
  "extension" : [{
    "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-namespace",
    "valueUri" : "noNamespace"
  }],
  "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Date",
  "version" : "1.0.0",
  "name" : "ChAlisDataTypeDate",
  "title" : "CH ALIS Data Type Date",
  "status" : "active",
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "Data Type Date",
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
  "type" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Date",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Base",
  "derivation" : "specialization",
  "differential" : {
    "element" : [{
      "id" : "Date",
      "path" : "Date",
      "short" : "CH ALIS Data Type Date",
      "definition" : "Date"
    },
    {
      "id" : "Date.data",
      "path" : "Date.data",
      "representation" : ["xmlText"],
      "short" : "Date",
      "definition" : "Date",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "date"
      }]
    }]
  }
}

```
