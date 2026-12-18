# CH Emergency Record Device Use Statement - CH EMR (R4) v1.0.0

## Resource Profile: CH Emergency Record Device Use Statement 

**Usages:**

* Refer to this Profile: [CH Emergency Record Composition](StructureDefinition-ch-emr-composition.md)
* Examples for this Profile: [DeviceUseStatement/EX-DeviceUseStatement](DeviceUseStatement-EX-DeviceUseStatement.md), [DeviceUseStatement/UC1-DeviceUseStatement-Pacemaker](DeviceUseStatement-UC1-DeviceUseStatement-Pacemaker.md) and [DeviceUseStatement/UC3-DeviceUseStatement-AorticValve](DeviceUseStatement-UC3-DeviceUseStatement-AorticValve.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-emr|current/StructureDefinition/StructureDefinition-ch-emr-deviceusestatement.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-emr-deviceusestatement.csv), [Excel](../StructureDefinition-ch-emr-deviceusestatement.xlsx), [Schematron](../StructureDefinition-ch-emr-deviceusestatement.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-emr-deviceusestatement",
  "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-deviceusestatement",
  "version" : "1.0.0",
  "name" : "ChEmrDeviceUseStatement",
  "title" : "CH Emergency Record Device Use Statement",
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
  "description" : "Use of an implanted device in the Emergency Record. The `bodySite` is a SNOMED CT body structure code. Laterality is conveyed with the lateralised SNOMED CT concept (e.g. `287679003 |Left hip region structure|`). The unlateralised parent concept (e.g. `29836001 |Hip region structure|`) should not be used where lateralised sub-concepts exist, unless the side of the implant is not known.\n\nEach implanted device should be documented as its own [Device](StructureDefinition-ch-emr-device.html) with its own DeviceUseStatement, so that the Unique Device Identifier (UDI) of every implant is recorded. This also applies to implants on both sides of the body: bilateral knee prostheses, for example, are documented as two Devices and two DeviceUseStatements, one with `82169009 |Structure of left knee region|` and one with `6757004 |Structure of right knee region|`, and not as a single DeviceUseStatement with a \"both\" concept such as `36701003 |Both knees|`.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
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
    "identity" : "quick",
    "uri" : "http://siframework.org/cqf",
    "name" : "Quality Improvement and Clinical Knowledge (QUICK)"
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
  },
  {
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "DeviceUseStatement",
  "baseDefinition" : "http://hl7.org/fhir/uv/ips/StructureDefinition/DeviceUseStatement-uv-ips",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "DeviceUseStatement",
      "path" : "DeviceUseStatement"
    },
    {
      "id" : "DeviceUseStatement.subject",
      "path" : "DeviceUseStatement.subject",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-patient"],
        "aggregation" : ["bundled"]
      }]
    },
    {
      "id" : "DeviceUseStatement.device",
      "path" : "DeviceUseStatement.device",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-device"],
        "aggregation" : ["bundled"]
      }]
    },
    {
      "id" : "DeviceUseStatement.bodySite",
      "extension" : [{
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:populate-if-known"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Creator"
        },
        {
          "url" : "documentation",
          "valueMarkdown" : "Where the body site is a SNOMED CT body structure that exists in a left and a right variant (e.g. hip, knee, shoulder, eye) and the side of the implant is known, the creator SHALL populate the lateralised concept (left or right) matching the side of the implant. The unlateralised parent concept SHOULD NOT be used; it is only appropriate where the side of the implant is not known. For implants on both sides of the body, the creator SHOULD record one DeviceUseStatement per implant, each with the lateralised concept, and SHOULD NOT use a \"both\" concept such as `36701003 |Both knees|`."
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:handle"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHOULD:display"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      }],
      "path" : "DeviceUseStatement.bodySite",
      "mustSupport" : true,
      "binding" : {
        "strength" : "extensible",
        "valueSet" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-body-site-lateralised-vs"
      }
    },
    {
      "id" : "DeviceUseStatement.bodySite.coding",
      "extension" : [{
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:populate-if-known"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Creator"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:handle"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHOULD:display"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      }],
      "path" : "DeviceUseStatement.bodySite.coding",
      "min" : 1,
      "max" : "1",
      "mustSupport" : true
    }]
  }
}

```
