# Resource CH EMR (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-emr",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-emr/ImplementationGuide/ch.fhir.ig.ch-emr",
  "version" : "1.0.0",
  "name" : "CH_EMR",
  "title" : "CH EMR (R4)",
  "status" : "active",
  "date" : "2026-12-18",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "FHIR Implementation Guide for the Swiss Electronic Emergency Record",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-emr",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
    "id" : "hl7_terminology_r4",
    "uri" : "http://terminology.hl7.org/ImplementationGuide/hl7.terminology",
    "packageId" : "hl7.terminology.r4",
    "version" : "7.5.0"
  },
  {
    "id" : "ch_fhir_ig_ch_core",
    "uri" : "http://fhir.ch/ig/ch-core/ImplementationGuide/ch.fhir.ig.ch-core",
    "packageId" : "ch.fhir.ig.ch-core",
    "version" : "7.0.0"
  },
  {
    "id" : "ch_fhir_ig_ch_term",
    "uri" : "http://fhir.ch/ig/ch-term/ImplementationGuide/ch.fhir.ig.ch-term",
    "packageId" : "ch.fhir.ig.ch-term",
    "version" : "3.5.x"
  },
  {
    "id" : "ch_fhir_ig_ch_ips",
    "uri" : "http://fhir.ch/ig/ch-ips/ImplementationGuide/ch.fhir.ig.ch-ips",
    "packageId" : "ch.fhir.ig.ch-ips",
    "version" : "2.0.1"
  },
  {
    "id" : "ch_fhir_ig_ch_emed",
    "uri" : "http://fhir.ch/ig/ch-emed/ImplementationGuide/ch.fhir.ig.ch-emed",
    "packageId" : "ch.fhir.ig.ch-emed",
    "version" : "6.0.1"
  },
  {
    "id" : "hl7_fhir_uv_extensions_r4",
    "uri" : "http://hl7.org/fhir/extensions/ImplementationGuide/hl7.fhir.uv.extensions",
    "packageId" : "hl7.fhir.uv.extensions.r4",
    "version" : "5.4.1"
  },
  {
    "id" : "hl7_fhir_uv_ips",
    "uri" : "http://hl7.org/fhir/uv/ips/ImplementationGuide/hl7.fhir.uv.ips",
    "packageId" : "hl7.fhir.uv.ips",
    "version" : "2.0.1"
  }],
  "definition" : {
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/expansion-parameters",
      "valueReference" : {
        "reference" : "Parameters/expansion-parameters"
      }
    },
    {
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-internal-dependency",
      "valueCode" : "hl7.fhir.uv.tools.r4#1.3.1"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "copyrightyear"
      },
      {
        "url" : "value",
        "valueString" : "2026+"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "releaselabel"
      },
      {
        "url" : "value",
        "valueString" : "trial-use"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "excludettl"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "allow-extensible-warnings"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "display-warnings"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-expansion-params"
      },
      {
        "url" : "value",
        "valueString" : "../../expansion-params.json"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "pin-canonicals"
      },
      {
        "url" : "value",
        "valueString" : "pin-multiples"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "autoload-resources"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-liquid-template"
      },
      {
        "url" : "value",
        "valueString" : "template/liquid"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-liquid-template"
      },
      {
        "url" : "value",
        "valueString" : "input/liquid"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-image-source"
      },
      {
        "url" : "value",
        "valueString" : "input/images-source"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-image-source"
      },
      {
        "url" : "value",
        "valueString" : "template/images-source"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-qa"
      },
      {
        "url" : "value",
        "valueString" : "temp/qa"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-temp"
      },
      {
        "url" : "value",
        "valueString" : "temp/pages"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-output"
      },
      {
        "url" : "value",
        "valueString" : "output"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-suppressed-warnings"
      },
      {
        "url" : "value",
        "valueString" : "input/ignoreWarnings.txt"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-history"
      },
      {
        "url" : "value",
        "valueString" : "http://fhir.ch/ig/ch-emr/history.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "template-html"
      },
      {
        "url" : "value",
        "valueString" : "template-page.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "template-md"
      },
      {
        "url" : "value",
        "valueString" : "template-page-md.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-contact"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-context"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-copyright"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-jurisdiction"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-license"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-publisher"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-version"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-wg"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "active-tables"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "fmm-definition"
      },
      {
        "url" : "value",
        "valueString" : "http://hl7.org/fhir/versions.html#maturity"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "propagate-status"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "excludelogbinaryformat"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "tabbed-snapshots"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "i18n-default-lang"
      },
      {
        "url" : "value",
        "valueString" : "en"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "wantGen-ttl"
      },
      {
        "url" : "value",
        "valueString" : "false"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "wantGen-ttl-html"
      },
      {
        "url" : "value",
        "valueString" : "false"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    }],
    "resource" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-advance-directive-type-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-advance-directive-type-vs"
      },
      "name" : "Advance Directive Type",
      "description" : "Types of advance directives and emergency medical orders.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-body-site-lateralised-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-body-site-lateralised-vs"
      },
      "name" : "Body Site (lateralised)",
      "description" : "SNOMED CT body structures usable as body site of an implant, where laterality is expressed by the code itself.\n\nThe value set contains all body structures (`<< 123037004 |Body structure|`) except those that have left and right sub-concepts. A body structure is excluded if it is a direct parent of a concept with the defining attribute `272741003 |Laterality|` = `7771000 |Left|` or `24028007 |Right|` and is not lateralised itself.\n\nThe value set therefore contains:\n\n* lateralised body structures, e.g. `287679003 |Left hip region structure|` and `287579007 |Right hip region structure|`, and\n* body structures without left and right sub-concepts, e.g. `80891009 |Heart structure|`.\n\nIt excludes the unlateralised parent of left and right sub-concepts, e.g. `29836001 |Hip region structure|`. Whether a body structure is excluded depends only on whether SNOMED CT has left and right sub-concepts for it, not on whether the structure itself is paired. Structures that are not paired but have a left and a right half in SNOMED CT are therefore excluded as well, e.g. `12921003 |Pelvic region|` (with `1204373005 |Structure of left half of pelvis|` and `1204374004 |Structure of right half of pelvis|`) and `661005 |Jaw region structure|` (with `1285408007 |Left jaw region structure|` and `1285409004 |Right jaw region structure|`).\n\nAs the binding in the CH EMR DeviceUseStatement is extensible, an excluded concept can still be used where the implant is not on one side or the side of the implant is not known.\n\nECL of the excluded concepts: `(>! (<< 123037004 : 272741003 = (7771000 OR 24028007))) MINUS (<< 123037004 : 272741003 = (7771000 OR 24028007))`.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-documentreference-advance-directive.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-documentreference-advance-directive"
      },
      "name" : "CH Emergency Record Advance Directive DocumentReference",
      "description" : "Reference to advance directives and emergency medical orders. A Patientenverfügung records the patient's will (type e.g. LOINC 75320-2 Advance directive). An ärztliche Notfallanordnung (ÄNO, emergency medical order) records the decisions for an emergency, such as the resuscitation decision, that the accountable physician has taken together with the patient or their representative; it is recorded with type LOINC 93037-0 (Portable medical order form) and with the accountable physician (Practitioner or PractitionerRole) as author.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-bundle.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-bundle"
      },
      "name" : "CH Emergency Record Bundle",
      "description" : "Bundle profile for Emergency Record.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-composition"
      },
      "name" : "CH Emergency Record Composition",
      "description" : "Swiss Emergency Record based on International Patient Summary",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-device.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-device"
      },
      "name" : "CH Emergency Record Device",
      "description" : "Device profile for implants in the Emergency Record.\n\nEach implanted device should be represented by its own Device with its own Unique Device Identifier (UDI) in `udiCarrier`, and referenced by its own [DeviceUseStatement](StructureDefinition-ch-emr-deviceusestatement.html). This also applies to implants of the same type on both sides of the body: bilateral knee prostheses, for example, are documented as two Devices, each with its own UDI, and two DeviceUseStatements with the left and the right body site, even where SNOMED CT has a \"both\" concept such as `36701003 |Both knees|`.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-deviceusestatement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-deviceusestatement"
      },
      "name" : "CH Emergency Record Device Use Statement",
      "description" : "Use of an implanted device in the Emergency Record. The `bodySite` is a SNOMED CT body structure code. Laterality is conveyed with the lateralised SNOMED CT concept (e.g. `287679003 |Left hip region structure|`). The unlateralised parent concept (e.g. `29836001 |Hip region structure|`) should not be used where lateralised sub-concepts exist, unless the side of the implant is not known.\n\nEach implanted device should be documented as its own [Device](StructureDefinition-ch-emr-device.html) with its own DeviceUseStatement, so that the Unique Device Identifier (UDI) of every implant is recorded. This also applies to implants on both sides of the body: bilateral knee prostheses, for example, are documented as two Devices and two DeviceUseStatements, one with `82169009 |Structure of left knee region|` and one with `6757004 |Structure of right knee region|`, and not as a single DeviceUseStatement with a \"both\" concept such as `36701003 |Both knees|`.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-documentreference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-documentreference"
      },
      "name" : "CH Emergency Record DocumentReference",
      "description" : "DocumentReference profile for information on documents in the Emergency Record.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-flag-resuscitation-decision.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-flag-resuscitation-decision"
      },
      "name" : "CH Emergency Record Flag Resuscitation Decision",
      "description" : "Flag profile for the patient's resuscitation decision (Reanimationsentscheid, REA-Status), e.g. for or not for attempted cardiopulmonary resuscitation. The resuscitation decision is a medical decision that the accountable physician takes, taking into account the patient's will and the medical assessment; it is typically documented in an ärztliche Notfallanordnung. The author of the Flag is therefore the accountable physician (Practitioner or PractitionerRole). The Flag references the advance directive(s) the decision is based on: the DocumentReference(s) (the ärztliche Notfallanordnung, if one exists, and e.g. the Patientenverfügung) and, if present, the corresponding Consent(s). The Flag is the at-a-glance alert that Creators and Consumers must support, also when the decision is additionally carried as a Consent.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-medicationstatement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-medicationstatement"
      },
      "name" : "CH Emergency Record Medication Statement",
      "description" : "Medication Statement for the Swiss Emergency Record. Captures a medication the patient is taking with a treatment reason, a dose quantity, and a dosing schedule expressed using the CH EMED dosage pattern.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-relatedperson.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-relatedperson"
      },
      "name" : "CH Emergency Record RelatedPerson",
      "description" : "RelatedPerson profile for emergency contacts and family members in the Emergency Record.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-flag-risk-to-healthcare-personnel.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-flag-risk-to-healthcare-personnel"
      },
      "name" : "CH Emergency Record Risk to Healthcare Personnel",
      "description" : "Risk to healthcare personnel emanating from the patient — typically a communicable / infectious-disease condition or another patient-side circumstance that healthcare personnel need to be aware of for their own safety when treating the patient in an emergency context.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emr-advance-directive-reference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emr-advance-directive-reference"
      },
      "name" : "CH EMR Advance Directive Reference",
      "description" : "Links a Flag to the advance directive(s) the flagged information is based on, either as DocumentReference (the directive document) or as Consent (a structured representation of the directive). FHIR R4 Flag has no element for referencing supporting information, so this extension is used.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-mri-safety-status-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-mri-safety-status-vs"
      },
      "name" : "CH EMR MRI Safety Status",
      "description" : "Permitted values for the MRI safety status of a device: the children of NCIt `C106044 |Magnetic Resonance Imaging Safety Labeling Information|`, i.e. the ASTM F2503 terms MR Safe, MR Conditional and MR Unsafe, and `C223361 |Safety in MRI Not Evaluated|` (FDA) for devices that have not been evaluated for safety in the MR environment. Codes from NCI Thesaurus (NCIt).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-clinical-document-types-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-clinical-document-types-vs"
      },
      "name" : "Clinical Document Types",
      "description" : "Value Set for clinical document types",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-cognitive-disability-types-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-cognitive-disability-types-vs"
      },
      "name" : "Cognitive disability types",
      "description" : "Value set of SNOMED CT codes for cognitive disabilities, based on the eNotfallpass concept (eHealth Suisse, Konzept eNotfallpass, section 3.4.9 'Kognitive Beeinträchtigung'). It lists explicit codes, without descendants, for impaired cognition, intellectual functioning disability, intellectual disability, dementia, autism spectrum disorder, schizophrenia, anxiety disorder and senility. It is not bound to any profile element. It is provided as implementer help: when a Condition in the Functional Status section of the Emergency Record has a code in this value set, the disability can be classified as cognitive and rendered accordingly for users.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "NamingSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "NamingSystem-eu-ec-udi.html"
      }],
      "reference" : {
        "reference" : "NamingSystem/eu-ec-udi"
      },
      "name" : "European Commission UDI Jurisdiction",
      "description" : "UDI jurisdiction for the European Commission.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-EX-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/EX-Practitioner"
      },
      "name" : "EX - Practitioner Dr. Sarah Huber",
      "description" : "General example of a practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-EX-AdvanceDirective.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/EX-AdvanceDirective"
      },
      "name" : "EX-AdvanceDirective",
      "description" : "General example of a advance directive",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference-advance-directive"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-EX-AllergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/EX-AllergyIntolerance"
      },
      "name" : "EX-AllergyIntolerance (Allergy to contrast media)",
      "description" : "General example of an allergy",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-EX-Bundle.html"
      }],
      "reference" : {
        "reference" : "Bundle/EX-Bundle"
      },
      "name" : "EX-Bundle",
      "description" : "Complete Emergency Record Bundle",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-EX-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/EX-Composition"
      },
      "name" : "EX-Composition",
      "description" : "General composition for the Emergency Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-EX-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/EX-Condition"
      },
      "name" : "EX-Condition (Type 2 diabetes mellitus)",
      "description" : "General example of a condition",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-EX-Condition-CognitiveDisability.html"
      }],
      "reference" : {
        "reference" : "Condition/EX-Condition-CognitiveDisability"
      },
      "name" : "EX-Condition-CognitiveDisability",
      "description" : "Example of a cognitive disability (dementia) recorded as a Condition in the functional status section. The code is contained in the cognitive disability types value set.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-EX-Condition-PhysicalDisability.html"
      }],
      "reference" : {
        "reference" : "Condition/EX-Condition-PhysicalDisability"
      },
      "name" : "EX-Condition-PhysicalDisability",
      "description" : "Example of a physical disability recorded as a Condition in the functional status section. The code is contained in the physical disability types value set.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-EX-Consent-Resuscitation.html"
      }],
      "reference" : {
        "reference" : "Consent/EX-Consent-Resuscitation"
      },
      "name" : "EX-Consent-Resuscitation",
      "description" : "General example of the resuscitation decision of a Patientenverfügung as Consent (for attempted CPR), carried in addition to the resuscitation Flag",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DeviceUseStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DeviceUseStatement-EX-DeviceUseStatement.html"
      }],
      "reference" : {
        "reference" : "DeviceUseStatement/EX-DeviceUseStatement"
      },
      "name" : "EX-DeviceUseStatement",
      "description" : "General example for a device",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-deviceusestatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-EX-DocumentReferences.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/EX-DocumentReferences"
      },
      "name" : "EX-DocumentReferences (organ donation)",
      "description" : "General example of a Document References",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-EX-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/EX-Immunization"
      },
      "name" : "EX-Immunization",
      "description" : "General example of a vaccination",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-EX-MedicalDevice.html"
      }],
      "reference" : {
        "reference" : "Device/EX-MedicalDevice"
      },
      "name" : "EX-MedicalDevice",
      "description" : "General example of a medical device",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-device"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-EX-MedicationStatement.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/EX-MedicationStatement"
      },
      "name" : "EX-MedicationStatement (Metformin)",
      "description" : "General example of a medication statement",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-EX-Metformin.html"
      }],
      "reference" : {
        "reference" : "Medication/EX-Metformin"
      },
      "name" : "EX-Metformin",
      "description" : "Example of Metformin 500 mg tablet medication",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-EX-Organization-GynPraxis.html"
      }],
      "reference" : {
        "reference" : "Organization/EX-Organization-GynPraxis"
      },
      "name" : "EX-Organization-GynPraxis",
      "description" : "Gynecology practice in Basel",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-EX-Patient.html"
      }],
      "reference" : {
        "reference" : "Patient/EX-Patient"
      },
      "name" : "EX-Patient",
      "description" : "General example of a Patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-EX-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/EX-PractitionerRole"
      },
      "name" : "EX-PractitionerRole",
      "description" : "General example of a practitioner role",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-EX-Pregnancy.html"
      }],
      "reference" : {
        "reference" : "Observation/EX-Pregnancy"
      },
      "name" : "EX-Pregnancy",
      "description" : "General example of a Pregnancy",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-EX-RelatedPerson.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/EX-RelatedPerson"
      },
      "name" : "EX-RelatedPerson",
      "description" : "General example of a related person",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Flag"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Flag-EX-Resuscitation.html"
      }],
      "reference" : {
        "reference" : "Flag/EX-Resuscitation"
      },
      "name" : "EX-Resuscitation",
      "description" : "General example of a resuscitation decision flag (for CPR), based on the advance directive",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-resuscitation-decision"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Flag"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Flag-EX-RiskToHealthcarePersonnel.html"
      }],
      "reference" : {
        "reference" : "Flag/EX-RiskToHealthcarePersonnel"
      },
      "name" : "EX-RiskToHealthcarePersonnel",
      "description" : "Risk to healthcare personnel emanating from the patient — viral hepatitis type B.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-risk-to-healthcare-personnel"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "NamingSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "NamingSystem-gs1-di.html"
      }],
      "reference" : {
        "reference" : "NamingSystem/gs1-di"
      },
      "name" : "GS1 Device Identifiers",
      "description" : "GS1 device identifier namespace recognised as a UDI issuer.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-implant-type-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-implant-type-vs"
      },
      "name" : "Implant Type",
      "description" : "Codes for implant types",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-physical-disability-types-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-physical-disability-types-vs"
      },
      "name" : "Physical disability types",
      "description" : "Value set of SNOMED CT codes for physical disabilities, as defined in the eNotfallpass concept (eHealth Suisse, Konzept eNotfallpass, section 3.4.14 'Physische Beeinträchtigung'): Sehbehinderung 397540003 |Visual impairment|, Hörbehinderung 15188001 |Hearing loss|, Gehbehinderung 228158008 |Walking disability|, Cerebralparese 128188000 |Cerebral palsy| and Neuromuskuläre Erkrankung 257277002 |Myoneural disorder|. The concept deliberately combines sensory impairments, a functional limitation and diagnoses; descendants are not included. It is not bound to any profile element. It is provided as implementer help: when a Condition in the Functional Status section of the Emergency Record has a code in this value set, the disability can be classified as physical and rendered accordingly for users.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-resuscitation-status-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-resuscitation-status-vs"
      },
      "name" : "Resuscitation status",
      "description" : "Coded resuscitation status values based on SNOMED CT, including all descendants of 365870005 (Finding of resuscitation status).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-emr-risk-to-healthcare-personnel-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-emr-risk-to-healthcare-personnel-vs"
      },
      "name" : "Risk to Healthcare Personnel",
      "description" : "SNOMED CT concepts that indicate a risk to healthcare personnel emanating from the patient.\nThe value set contains the risks to healthcare personnel defined in the eNotfallpass concept (eHealth Suisse, Konzept eNotfallpass, section 3.4.15 'Risikofaktoren für Gesundheitsfachpersonen'), each with its descendants: Hepatitis B, Hepatitis C, HIV and multi-resistant bacteria.\nThe binding to Flag.code is extensible: other codes may be used where these concepts do not fit, for example a carrier state such as 432415000 |Carrier of methicillin resistant Staphylococcus aureus|.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Flag"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Flag-UC1-Flag-Resuscitation.html"
      }],
      "reference" : {
        "reference" : "Flag/UC1-Flag-Resuscitation"
      },
      "name" : "UC1 Flag Resuscitation Decision",
      "description" : "Resuscitation decision of Max Muster, based on the ärztliche Notanordnung 2024 and the Patientenverfügung 2022",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-resuscitation-decision"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC1-Bundle-emr-MusterMax.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC1-Bundle-emr-MusterMax"
      },
      "name" : "UC1-Bundle-emr-MusterMax",
      "description" : "Vollständiger eNotfallpass für Muster Max (Anwendungsfall 1).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC1-Composition-emr-MusterMax.html"
      }],
      "reference" : {
        "reference" : "Composition/UC1-Composition-emr-MusterMax"
      },
      "name" : "UC1-Composition-emr-MusterMax",
      "description" : "Elektronischer Notfallpass für Muster Max — Anwendungsfall 1.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC1-Condition-Hypertonie.html"
      }],
      "reference" : {
        "reference" : "Condition/UC1-Condition-Hypertonie"
      },
      "name" : "UC1-Condition-Hypertonie",
      "description" : "Diagnose arterielle Hypertonie (Muster Max, 2016).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC1-Condition-KoronareHerzkrankheit.html"
      }],
      "reference" : {
        "reference" : "Condition/UC1-Condition-KoronareHerzkrankheit"
      },
      "name" : "UC1-Condition-KoronareHerzkrankheit",
      "description" : "Diagnose koronare Herzkrankheit (Muster Max, 2015).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-UC1-Device-Pacemaker.html"
      }],
      "reference" : {
        "reference" : "Device/UC1-Device-Pacemaker"
      },
      "name" : "UC1-Device-Pacemaker",
      "description" : "Herzschrittmacher implantiert bei Muster Max (2015).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-device"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DeviceUseStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DeviceUseStatement-UC1-DeviceUseStatement-Pacemaker.html"
      }],
      "reference" : {
        "reference" : "DeviceUseStatement/UC1-DeviceUseStatement-Pacemaker"
      },
      "name" : "UC1-DeviceUseStatement-Pacemaker",
      "description" : "Muster Max trägt einen Herzschrittmacher (implantiert 2015).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-deviceusestatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-UC1-DocumentReference-Notanordnung.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/UC1-DocumentReference-Notanordnung"
      },
      "name" : "UC1-DocumentReference-Notanordnung",
      "description" : "Ärztliche Notanordnung von Muster Max (2024, im EPD hinterlegt).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference-advance-directive"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-UC1-DocumentReference-Patientenverfuegung.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/UC1-DocumentReference-Patientenverfuegung"
      },
      "name" : "UC1-DocumentReference-Patientenverfuegung",
      "description" : "Patientenverfügung von Muster Max (2022, beim Hausarzt hinterlegt).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference-advance-directive"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-UC1-DocumentReference-Schrittmacherausweis.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/UC1-DocumentReference-Schrittmacherausweis"
      },
      "name" : "UC1-DocumentReference-Schrittmacherausweis",
      "description" : "Schrittmacherausweis (2015, im EPD hinterlegt).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC1-Medication-BelocZok.html"
      }],
      "reference" : {
        "reference" : "Medication/UC1-Medication-BelocZok"
      },
      "name" : "UC1-Medication-BelocZok",
      "description" : "BELOC ZOK Retardtabletten 50 mg (Metoprolol), Packung à 100 Stk (Swissmedic 52110).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC1-Medication-Plavix.html"
      }],
      "reference" : {
        "reference" : "Medication/UC1-Medication-Plavix"
      },
      "name" : "UC1-Medication-Plavix",
      "description" : "PLAVIX Filmtabletten 75 mg (Clopidogrel), Packung à 28 Stk (Swissmedic 54509).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC1-MedicationStatement-BelocZok.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC1-MedicationStatement-BelocZok"
      },
      "name" : "UC1-MedicationStatement-BelocZok",
      "description" : "Beloc Zok 50 mg (Metoprolol) für Bluthochdruck — Dosierung 1-0-0.5-0.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC1-MedicationStatement-Plavix.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC1-MedicationStatement-Plavix"
      },
      "name" : "UC1-MedicationStatement-Plavix",
      "description" : "Plavix 75 mg (Clopidogrel) zur Prophylaxe nach Schlaganfall — Dosierung 1-0-0-0.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC1-Organization-Hausarztpraxis.html"
      }],
      "reference" : {
        "reference" : "Organization/UC1-Organization-Hausarztpraxis"
      },
      "name" : "UC1-Organization-Hausarztpraxis",
      "description" : "Generic Hausarztpraxis for UC1 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC1-Patient-MusterMax.html"
      }],
      "reference" : {
        "reference" : "Patient/UC1-Patient-MusterMax"
      },
      "name" : "UC1-Patient-MusterMax",
      "description" : "Patient Muster Max — Anwendungsfall 1: Bewusstlose Person im Spitalnotfall.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC1-Practitioner-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC1-Practitioner-Hausarzt"
      },
      "name" : "UC1-Practitioner-Hausarzt",
      "description" : "Generic Hausarzt for UC1 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC1-PractitionerRole-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC1-PractitionerRole-Hausarzt"
      },
      "name" : "UC1-PractitionerRole-Hausarzt",
      "description" : "PractitionerRole linking UC1 Hausarzt to UC1 Hausarztpraxis.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC1-RelatedPerson-VreniMuster.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC1-RelatedPerson-VreniMuster"
      },
      "name" : "UC1-RelatedPerson-VreniMuster",
      "description" : "Notfallkontakt: Vreni Muster (Ehefrau von Max Muster).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-UC2-AllergyIntolerance-Penicillin.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/UC2-AllergyIntolerance-Penicillin"
      },
      "name" : "UC2-AllergyIntolerance-Penicillin",
      "description" : "Penicillin-Allergie mit Reaktion Atemnot (Walter Schmid).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC2-Bundle-emr-WalterSchmid.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC2-Bundle-emr-WalterSchmid"
      },
      "name" : "UC2-Bundle-emr-WalterSchmid",
      "description" : "Vollständiger eNotfallpass für Walter Schmid (Anwendungsfall 2).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC2-Composition-emr-WalterSchmid.html"
      }],
      "reference" : {
        "reference" : "Composition/UC2-Composition-emr-WalterSchmid"
      },
      "name" : "UC2-Composition-emr-WalterSchmid",
      "description" : "Elektronischer Notfallpass für Walter Schmid — Anwendungsfall 2.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC2-Condition-Aphasie.html"
      }],
      "reference" : {
        "reference" : "Condition/UC2-Condition-Aphasie"
      },
      "name" : "UC2-Condition-Aphasie",
      "description" : "Aphasie als Kommunikationsbeeinträchtigung nach Schlaganfall, erfasst als Condition im Funktionsstatus.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC2-Condition-Gehbehinderung.html"
      }],
      "reference" : {
        "reference" : "Condition/UC2-Condition-Gehbehinderung"
      },
      "name" : "UC2-Condition-Gehbehinderung",
      "description" : "Gehbehinderung infolge Hemisyndrom nach Schlaganfall, erfasst als physische Beeinträchtigung im Funktionsstatus.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC2-Condition-Schlaganfall.html"
      }],
      "reference" : {
        "reference" : "Condition/UC2-Condition-Schlaganfall"
      },
      "name" : "UC2-Condition-Schlaganfall",
      "description" : "Diagnose Schlaganfall (Walter Schmid, 2023).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC2-Condition-Splenektomie.html"
      }],
      "reference" : {
        "reference" : "Condition/UC2-Condition-Splenektomie"
      },
      "name" : "UC2-Condition-Splenektomie",
      "description" : "Status nach Splenektomie (Walter Schmid, 1969 nach Motorradunfall).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-UC2-DocumentReference-Patientenverfuegung.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/UC2-DocumentReference-Patientenverfuegung"
      },
      "name" : "UC2-DocumentReference-Patientenverfuegung",
      "description" : "Patientenverfügung von Walter Schmid (2022, beim Hausarzt hinterlegt).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference-advance-directive"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC2-Medication-AspirinCardio.html"
      }],
      "reference" : {
        "reference" : "Medication/UC2-Medication-AspirinCardio"
      },
      "name" : "UC2-Medication-AspirinCardio",
      "description" : "ASPIRIN CARDIO Filmtabletten 100 mg (Acetylsalicylsäure), Packung à 28 Stk (Swissmedic 51795).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC2-Medication-Atorvastatin.html"
      }],
      "reference" : {
        "reference" : "Medication/UC2-Medication-Atorvastatin"
      },
      "name" : "UC2-Medication-Atorvastatin",
      "description" : "SORTIS Filmtabletten 40 mg (Atorvastatin), Packung à 30 Stk (Swissmedic 54085).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC2-Medication-Epril.html"
      }],
      "reference" : {
        "reference" : "Medication/UC2-Medication-Epril"
      },
      "name" : "UC2-Medication-Epril",
      "description" : "EPRIL Tabletten 20 mg (Enalapril), Packung à 30 Stk (Swissmedic 55229).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC2-Medication-XigduoXR.html"
      }],
      "reference" : {
        "reference" : "Medication/UC2-Medication-XigduoXR"
      },
      "name" : "UC2-Medication-XigduoXR",
      "description" : "XIGDUO XR Filmtabletten 5 mg Dapagliflozin / 1000 mg Metformin (Fixkombination), Packung à 28 Stk (Swissmedic 65377).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC2-MedicationStatement-AspirinCardio.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC2-MedicationStatement-AspirinCardio"
      },
      "name" : "UC2-MedicationStatement-AspirinCardio",
      "description" : "Aspirin cardio 100 mg, 1-0-0-0 — Status nach Schlaganfall.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC2-MedicationStatement-Atorvastatin.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC2-MedicationStatement-Atorvastatin"
      },
      "name" : "UC2-MedicationStatement-Atorvastatin",
      "description" : "Atorvastatin 40 mg, 0-0-1-0 — Status nach Schlaganfall (vaskulär bedingt).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC2-MedicationStatement-Epril.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC2-MedicationStatement-Epril"
      },
      "name" : "UC2-MedicationStatement-Epril",
      "description" : "Epril 20 mg (Enalapril), 1-0-0-0 — Bluthochdruck.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC2-MedicationStatement-XigduoXR.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC2-MedicationStatement-XigduoXR"
      },
      "name" : "UC2-MedicationStatement-XigduoXR",
      "description" : "Xigduo XR 1000/5 mg, 0-0-2-0 — Diabetes.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC2-Organization-Hausarztpraxis.html"
      }],
      "reference" : {
        "reference" : "Organization/UC2-Organization-Hausarztpraxis"
      },
      "name" : "UC2-Organization-Hausarztpraxis",
      "description" : "Generic Hausarztpraxis for UC2 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC2-Patient-WalterSchmid.html"
      }],
      "reference" : {
        "reference" : "Patient/UC2-Patient-WalterSchmid"
      },
      "name" : "UC2-Patient-WalterSchmid",
      "description" : "Patient (78 J., alleinlebend, Spitex 2x/Tag) — Anwendungsfall 2: Allgemeiner Notfalldienst am Wochenende.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC2-Practitioner-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC2-Practitioner-Hausarzt"
      },
      "name" : "UC2-Practitioner-Hausarzt",
      "description" : "Generic Hausarzt for UC2 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC2-PractitionerRole-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC2-PractitionerRole-Hausarzt"
      },
      "name" : "UC2-PractitionerRole-Hausarzt",
      "description" : "PractitionerRole linking UC2 Hausarzt to UC2 Hausarztpraxis.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC2-RelatedPerson-Spitex.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC2-RelatedPerson-Spitex"
      },
      "name" : "UC2-RelatedPerson-Spitex",
      "description" : "Spitex (Hausbesuch 2x täglich) als Notfallkontakt für UC2.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC3-Bundle-emr-LaraKeller.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC3-Bundle-emr-LaraKeller"
      },
      "name" : "UC3-Bundle-emr-LaraKeller",
      "description" : "Vollständiger eNotfallpass für Lara Keller (Anwendungsfall 3).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC3-Composition-emr-LaraKeller.html"
      }],
      "reference" : {
        "reference" : "Composition/UC3-Composition-emr-LaraKeller"
      },
      "name" : "UC3-Composition-emr-LaraKeller",
      "description" : "Elektronischer Notfallpass für Lara Keller — Anwendungsfall 3.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC3-Condition-AngeborenerHerzfehler.html"
      }],
      "reference" : {
        "reference" : "Condition/UC3-Condition-AngeborenerHerzfehler"
      },
      "name" : "UC3-Condition-AngeborenerHerzfehler",
      "description" : "Angeborener Herzfehler (Lara Keller, 2008).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC3-Condition-Eisenmangelanaemie.html"
      }],
      "reference" : {
        "reference" : "Condition/UC3-Condition-Eisenmangelanaemie"
      },
      "name" : "UC3-Condition-Eisenmangelanaemie",
      "description" : "Eisenmangelanämie (Lara Keller, 2024).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-UC3-Device-AorticValve.html"
      }],
      "reference" : {
        "reference" : "Device/UC3-Device-AorticValve"
      },
      "name" : "UC3-Device-AorticValve",
      "description" : "Mechanische Aortenklappenprothese (implantiert 2010).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-device"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DeviceUseStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DeviceUseStatement-UC3-DeviceUseStatement-AorticValve.html"
      }],
      "reference" : {
        "reference" : "DeviceUseStatement/UC3-DeviceUseStatement-AorticValve"
      },
      "name" : "UC3-DeviceUseStatement-AorticValve",
      "description" : "Lara Keller trägt eine mechanische Aortenklappenprothese (implantiert 2010).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-deviceusestatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC3-Medication-Ferinject.html"
      }],
      "reference" : {
        "reference" : "Medication/UC3-Medication-Ferinject"
      },
      "name" : "UC3-Medication-Ferinject",
      "description" : "FERINJECT Dispersion zur Injektion/Infusion 500 mg/10 ml (Eisencarboxymaltose), Durchstechflasche à 1 Stk (Swissmedic 57851).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC3-Medication-Marcoumar.html"
      }],
      "reference" : {
        "reference" : "Medication/UC3-Medication-Marcoumar"
      },
      "name" : "UC3-Medication-Marcoumar",
      "description" : "MARCOUMAR Tabletten 3 mg (Phenprocoumon), Plastflasche à 25 Stk (Swissmedic 19395).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC3-MedicationStatement-Ferinject.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC3-MedicationStatement-Ferinject"
      },
      "name" : "UC3-MedicationStatement-Ferinject",
      "description" : "Ferinject 500 mg (Eisencarboxymaltose) — einmalige Eiseninfusion bei der Hausärztin wegen Eisenmangelanämie.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC3-MedicationStatement-Marcoumar.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC3-MedicationStatement-Marcoumar"
      },
      "name" : "UC3-MedicationStatement-Marcoumar",
      "description" : "Marcoumar 3 mg (Phenprocoumon) — Thromboembolieprophylaxe nach mechanischem Klappenersatz. Dosierung nach separater Verordnung (INR-gesteuert).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-Observation-Haemoglobin.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-Observation-Haemoglobin"
      },
      "name" : "UC3-Observation-Haemoglobin",
      "description" : "Hämoglobin 90 g/L vor der Eiseninfusion (Lara Keller).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC3-Organization-Hausarztpraxis.html"
      }],
      "reference" : {
        "reference" : "Organization/UC3-Organization-Hausarztpraxis"
      },
      "name" : "UC3-Organization-Hausarztpraxis",
      "description" : "Generic Hausarztpraxis for UC3 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC3-Patient-LaraKeller.html"
      }],
      "reference" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "name" : "UC3-Patient-LaraKeller",
      "description" : "Patientin (32 J.) bei der Dermatologin — Anwendungsfall 3: Patientin in Arztpraxis.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC3-Practitioner-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC3-Practitioner-Hausarzt"
      },
      "name" : "UC3-Practitioner-Hausarzt",
      "description" : "Generic Hausarzt for UC3 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC3-PractitionerRole-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC3-PractitionerRole-Hausarzt"
      },
      "name" : "UC3-PractitionerRole-Hausarzt",
      "description" : "PractitionerRole linking UC3 Hausarzt to UC3 Hausarztpraxis.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC3-RelatedPerson-Mutter.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC3-RelatedPerson-Mutter"
      },
      "name" : "UC3-RelatedPerson-Mutter",
      "description" : "Mutter als Notfallkontakt von Lara Keller (Care-Team filler).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC4-Bundle-emr-BeatFrei.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC4-Bundle-emr-BeatFrei"
      },
      "name" : "UC4-Bundle-emr-BeatFrei",
      "description" : "Vollständiger eNotfallpass für Beat Frei (Anwendungsfall 4).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC4-Composition-emr-BeatFrei.html"
      }],
      "reference" : {
        "reference" : "Composition/UC4-Composition-emr-BeatFrei"
      },
      "name" : "UC4-Composition-emr-BeatFrei",
      "description" : "Elektronischer Notfallpass für Beat Frei — Anwendungsfall 4.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC4-Condition-Aortenaneurysma.html"
      }],
      "reference" : {
        "reference" : "Condition/UC4-Condition-Aortenaneurysma"
      },
      "name" : "UC4-Condition-Aortenaneurysma",
      "description" : "Aortenaneurysma (Beat Frei, 2024).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC4-Medication-Bilol.html"
      }],
      "reference" : {
        "reference" : "Medication/UC4-Medication-Bilol"
      },
      "name" : "UC4-Medication-Bilol",
      "description" : "BILOL Filmtabletten 5 mg (Bisoprolol), Packung à 30 Stk (Swissmedic 54030).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC4-MedicationStatement-Bilol.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC4-MedicationStatement-Bilol"
      },
      "name" : "UC4-MedicationStatement-Bilol",
      "description" : "Bilol 5 mg (Bisoprolol) — Blutdrucksenkung bei Aortenaneurysma. Dosierung 1-0-0-0.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC4-Organization-Hausarztpraxis.html"
      }],
      "reference" : {
        "reference" : "Organization/UC4-Organization-Hausarztpraxis"
      },
      "name" : "UC4-Organization-Hausarztpraxis",
      "description" : "Generic Hausarztpraxis for UC4 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC4-Patient-BeatFrei.html"
      }],
      "reference" : {
        "reference" : "Patient/UC4-Patient-BeatFrei"
      },
      "name" : "UC4-Patient-BeatFrei",
      "description" : "Patient in Physiotherapie wegen rezidivierender Lumbalgien — Anwendungsfall 4: Patient in Physiotherapie.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC4-Practitioner-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC4-Practitioner-Hausarzt"
      },
      "name" : "UC4-Practitioner-Hausarzt",
      "description" : "Generic Hausarzt for UC4 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC4-PractitionerRole-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC4-PractitionerRole-Hausarzt"
      },
      "name" : "UC4-PractitionerRole-Hausarzt",
      "description" : "PractitionerRole linking UC4 Hausarzt to UC4 Hausarztpraxis.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC4-RelatedPerson-Ehefrau.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC4-RelatedPerson-Ehefrau"
      },
      "name" : "UC4-RelatedPerson-Ehefrau",
      "description" : "Ehefrau als Notfallkontakt von Beat Frei (Care-Team filler).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC5-Bundle-emr-AnnaMeier.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC5-Bundle-emr-AnnaMeier"
      },
      "name" : "UC5-Bundle-emr-AnnaMeier",
      "description" : "Vollständiger eNotfallpass für Anna Meier (Anwendungsfall 5).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC5-Composition-emr-AnnaMeier.html"
      }],
      "reference" : {
        "reference" : "Composition/UC5-Composition-emr-AnnaMeier"
      },
      "name" : "UC5-Composition-emr-AnnaMeier",
      "description" : "Elektronischer Notfallpass für Anna Meier — Anwendungsfall 5.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-UC5-Condition-KoronareHerzkrankheit.html"
      }],
      "reference" : {
        "reference" : "Condition/UC5-Condition-KoronareHerzkrankheit"
      },
      "name" : "UC5-Condition-KoronareHerzkrankheit",
      "description" : "Chronische koronare Herzkrankheit (Anna Meier, 2018).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC5-Medication-AspirinCardio.html"
      }],
      "reference" : {
        "reference" : "Medication/UC5-Medication-AspirinCardio"
      },
      "name" : "UC5-Medication-AspirinCardio",
      "description" : "ASPIRIN CARDIO Filmtabletten 100 mg (Acetylsalicylsäure), Packung à 28 Stk (Swissmedic 51795).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC5-Medication-Atorvastatin.html"
      }],
      "reference" : {
        "reference" : "Medication/UC5-Medication-Atorvastatin"
      },
      "name" : "UC5-Medication-Atorvastatin",
      "description" : "SORTIS Filmtabletten 40 mg (Atorvastatin), Packung à 30 Stk (Swissmedic 54085).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC5-Medication-Bilol.html"
      }],
      "reference" : {
        "reference" : "Medication/UC5-Medication-Bilol"
      },
      "name" : "UC5-Medication-Bilol",
      "description" : "BILOL Filmtabletten 5 mg (Bisoprolol), Packung à 30 Stk (Swissmedic 54030).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-UC5-Medication-Pemzek.html"
      }],
      "reference" : {
        "reference" : "Medication/UC5-Medication-Pemzek"
      },
      "name" : "UC5-Medication-Pemzek",
      "description" : "PEMZEK Tabletten 16 mg (Candesartan), Packung à 28 Stk (Swissmedic 62498).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC5-MedicationStatement-AspirinCardio.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC5-MedicationStatement-AspirinCardio"
      },
      "name" : "UC5-MedicationStatement-AspirinCardio",
      "description" : "Aspirin cardio 100 mg, 1-0-0-0 — Koronare Herzkrankheit.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC5-MedicationStatement-Atorvastatin.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC5-MedicationStatement-Atorvastatin"
      },
      "name" : "UC5-MedicationStatement-Atorvastatin",
      "description" : "Atorvastatin 40 mg, 1-0-0-0 — Koronare Herzkrankheit.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC5-MedicationStatement-Bilol.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC5-MedicationStatement-Bilol"
      },
      "name" : "UC5-MedicationStatement-Bilol",
      "description" : "Bilol 5 mg (Bisoprolol), 1-0-0-0 — Koronare Herzkrankheit.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-UC5-MedicationStatement-Pemzek.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/UC5-MedicationStatement-Pemzek"
      },
      "name" : "UC5-MedicationStatement-Pemzek",
      "description" : "Pemzek 16 mg (Candesartan), 1-0-0-0 — Koronare Herzkrankheit.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC5-Organization-Hausarztpraxis.html"
      }],
      "reference" : {
        "reference" : "Organization/UC5-Organization-Hausarztpraxis"
      },
      "name" : "UC5-Organization-Hausarztpraxis",
      "description" : "Generic Hausarztpraxis for UC5 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC5-Patient-AnnaMeier.html"
      }],
      "reference" : {
        "reference" : "Patient/UC5-Patient-AnnaMeier"
      },
      "name" : "UC5-Patient-AnnaMeier",
      "description" : "Patientin Anna Meier — Anwendungsfall 5: Präklinik (Rettungsdienst) vor Ankunft im Spital.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC5-Practitioner-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC5-Practitioner-Hausarzt"
      },
      "name" : "UC5-Practitioner-Hausarzt",
      "description" : "Generic Hausarzt for UC5 (Care-Team filler).",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC5-PractitionerRole-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC5-PractitionerRole-Hausarzt"
      },
      "name" : "UC5-PractitionerRole-Hausarzt",
      "description" : "PractitionerRole linking UC5 Hausarzt to UC5 Hausarztpraxis.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC5-RelatedPerson-Ehemann.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC5-RelatedPerson-Ehemann"
      },
      "name" : "UC5-RelatedPerson-Ehemann",
      "description" : "Ehemann als Notfallkontakt von Anna Meier (Care-Team filler).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"
    }],
    "page" : {
      "nameUrl" : "toc.html",
      "title" : "Table of Contents",
      "generation" : "html",
      "page" : [{
        "nameUrl" : "index.html",
        "title" : "Home",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "document.html",
        "title" : "Document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-german.html",
        "title" : "Anwendungsfälle",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-french.html",
        "title" : "Cas d'application",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "extensions.html",
        "title" : "Extensions",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "terminology.html",
        "title" : "Terminology",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "changelog.html",
        "title" : "Changelog",
        "generation" : "markdown"
      }]
    },
    "parameter" : [{
      "code" : "path-resource",
      "value" : "input/resources"
    },
    {
      "code" : "path-resource",
      "value" : "input/capabilities"
    },
    {
      "code" : "path-resource",
      "value" : "input/examples"
    },
    {
      "code" : "path-resource",
      "value" : "input/extensions"
    },
    {
      "code" : "path-resource",
      "value" : "input/models"
    },
    {
      "code" : "path-resource",
      "value" : "input/operations"
    },
    {
      "code" : "path-resource",
      "value" : "input/profiles"
    },
    {
      "code" : "path-resource",
      "value" : "input/vocabulary"
    },
    {
      "code" : "path-resource",
      "value" : "input/testing"
    },
    {
      "code" : "path-resource",
      "value" : "input/history"
    },
    {
      "code" : "path-resource",
      "value" : "fsh-generated/resources"
    },
    {
      "code" : "path-pages",
      "value" : "input/assets"
    },
    {
      "code" : "path-pages",
      "value" : "input/images"
    },
    {
      "code" : "path-tx-cache",
      "value" : "input-cache/txcache"
    }]
  }
}

```
