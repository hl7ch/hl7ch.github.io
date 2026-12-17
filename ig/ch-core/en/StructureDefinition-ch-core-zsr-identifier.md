# ZSR Identifier - CH Core (R4) v7.0.0

## Data Type Profile: ZSR Identifier 

**Usages:**

* Use this DataType Profile: [CH Core Organization](StructureDefinition-ch-core-organization.md) and [CH Core Practitioner](StructureDefinition-ch-core-practitioner.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-core|current/StructureDefinition/StructureDefinition-ch-core-zsr-identifier.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-core-zsr-identifier.csv), [Excel](../StructureDefinition-ch-core-zsr-identifier.xlsx), [Schematron](../StructureDefinition-ch-core-zsr-identifier.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-core-zsr-identifier",
  "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-zsr-identifier",
  "version" : "7.0.0",
  "name" : "ZSRIdentifier",
  "title" : "ZSR Identifier",
  "status" : "active",
  "date" : "2026-12-17T20:20:02+00:00",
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
  "description" : "Identifier holding a number for ZSR (Zahlstellenregister), RCC (Registre des codes-créanciers), RCC (Registro dei codici creditori)",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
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
    "identity" : "servd",
    "uri" : "http://www.omg.org/spec/ServD/1.0/",
    "name" : "ServD"
  }],
  "kind" : "complex-type",
  "abstract" : false,
  "type" : "Identifier",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Identifier",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Identifier.system",
      "path" : "Identifier.system",
      "short" : "OID of the ZSR/RCC",
      "min" : 1,
      "fixedUri" : "urn:oid:2.16.756.5.30.1.123.100.2.1.1"
    },
    {
      "id" : "Identifier.value",
      "path" : "Identifier.value",
      "short" : "ZSR/RCC number",
      "min" : 1,
      "constraint" : [{
        "key" : "zsr-length",
        "severity" : "warning",
        "human" : "ZSR must be exactly one letter and 6 digits long",
        "expression" : "matches('^[A-Z][0-9]{6}$')",
        "source" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-zsr-identifier"
      },
      {
        "key" : "zsr-check-digit",
        "severity" : "warning",
        "human" : "ZSR must pass the modulus 26 check, as described in https://confluence.sasis.ch/spaces/PublicZSR/pages/139460630/ZSR+Webservice+FAQ#ZSRWebserviceFAQ-Howisavalidnumberconstructed",
        "expression" : "((substring(1,1).toInteger()*6)+(substring(2,1).toInteger()*5)+(substring(3,1).toInteger()*4)+(substring(4,1).toInteger()*3)+(substring(5,1).toInteger()*2)+(substring(6,1).toInteger())) mod 26 = 'ZABCDEFGHIJKLMNOPQRSTUVWXY'.indexOf(substring(0,1))",
        "source" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-zsr-identifier"
      }]
    }]
  }
}

```
