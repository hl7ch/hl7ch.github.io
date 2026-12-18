# Resource CH EPREG (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-epreg",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-epreg/ImplementationGuide/ch.fhir.ig.ch-epreg",
  "version" : "1.0.2",
  "name" : "CH_EPREG",
  "title" : "CH EPREG (R4)",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "FHIR implementation guide for the pregnancy passport in Switzerland.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-epreg",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
    "id" : "hl7ext",
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-dependency-comment",
      "valueMarkdown" : "Automatically added as a dependency - all IGs depend on the HL7 Extension Pack"
    }],
    "uri" : "http://hl7.org/fhir/extensions/ImplementationGuide/hl7.fhir.uv.extensions",
    "packageId" : "hl7.fhir.uv.extensions.r4",
    "version" : "5.4.1"
  },
  {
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
    "id" : "ch_fhir_ig_ch_lab_report",
    "uri" : "http://fhir.ch/ig/ch-lab-report/ImplementationGuide/ch.fhir.ig.ch-lab-report",
    "packageId" : "ch.fhir.ig.ch-lab-report",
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
        "valueString" : "2025+"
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
        "valueString" : "http://fhir.ch/ig/ch-epreg/history.html"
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
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-appointment-next-examination.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-appointment-next-examination"
      },
      "name" : "CH EPREG Appointment: Next Examination",
      "description" : "This profile constrains the Appointment resource to represent the date of the planned next pregnancy examination.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-composition"
      },
      "name" : "CH EPREG Composition",
      "description" : "This profile constrains the Composition resource to represent the first entry in the CH EPREG Document.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-coverage.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-coverage"
      },
      "name" : "CH EPREG Coverage",
      "description" : "This profile constrains the Coverage resource to represent the insurance data.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-document"
      },
      "name" : "CH EPREG Document",
      "description" : "This profile constrains the Bundle resource to represent the pregnancy passport.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-encounter-child.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-encounter-child"
      },
      "name" : "CH EPREG Encounter: Child",
      "description" : "This profile constrains the Encounter resource to represent a pregnancy examination from the child's perspective.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-encounter-mother.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-encounter-mother"
      },
      "name" : "CH EPREG Encounter: Mother",
      "description" : "This profile constrains the Encounter resource to represent a pregnancy examination from the mother's perspective.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-ext-examination-sequence.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-ext-examination-sequence"
      },
      "name" : "CH EPREG Extension: Examination Sequence",
      "description" : "This extension represents the sequential number of a pregnancy-related examination (e.g., 1 = first examination, 2 = second examination, or second ultrasound). It indicates the order of occurrence within the pregnancy.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-preg-progress.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-preg-progress"
      },
      "name" : "CH EPREG Observation (Base): Pregnancy Progress",
      "description" : "This base profile constrains the Observation resource to represent the pregnancy progress.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-results-lab.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-results-lab"
      },
      "name" : "CH EPREG Observation (Base): Results Laboratory",
      "description" : "This base profile constrains the Observation resource to represent the laboratory results.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-fetal-heart-feature.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-fetal-heart-feature"
      },
      "name" : "CH EPREG Observation (Child): Fetal Heart Feature",
      "description" : "This profile constrains the Observation resource to represent the fetal heart feature (e.g. rate, sounds, rhythm).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-fetal-movement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-fetal-movement"
      },
      "name" : "CH EPREG Observation (Child): Fetal Movement",
      "description" : "This profile constrains the Observation resource to represent the movement of the fetus (e.g. activity, strength).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-fetal-position.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-fetal-position"
      },
      "name" : "CH EPREG Observation (Child): Fetal Position",
      "description" : "This profile constrains the Observation resource to represent the position of the fetus.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-blood-group.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-blood-group"
      },
      "name" : "CH EPREG Observation (Lab): Blood Group",
      "description" : "This profile constrains the Observation resource to represent the blood group.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-fetal-rhd.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-fetal-rhd"
      },
      "name" : "CH EPREG Observation (Lab): Fetal RhD",
      "description" : "This profile constrains the Observation resource to represent the fetal Rhesus D determination from the maternal blood.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-abdominal-circumference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-abdominal-circumference"
      },
      "name" : "CH EPREG Observation (Mother): Abdominal Circumference",
      "description" : "This profile constrains the Observation resource to represent the birth abdominal circumference.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-blood-pressure.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-blood-pressure"
      },
      "name" : "CH EPREG Observation (Mother): Blood Pressure",
      "description" : "This profile constrains the Observation resource to represent the blood pressure.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-body-weight.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-body-weight"
      },
      "name" : "CH EPREG Observation (Mother): Body Weight",
      "description" : "This profile constrains the Observation resource to represent the body weight.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-fundus-height.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-fundus-height"
      },
      "name" : "CH EPREG Observation (Mother): Fundus Height",
      "description" : "This profile constrains the Observation resource to represent the the height of the gravid uterus.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-gestational-age-in-days.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-gestational-age-in-days"
      },
      "name" : "CH EPREG Observation (Mother): Gestational Age in Days",
      "description" : "This profile constrains the Observation resource to represent the gestational age in days.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-urine-finding.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-urine-finding"
      },
      "name" : "CH EPREG Observation (Mother): Urine Finding",
      "description" : "This profile constrains the Observation resource to represent the findings of the urine dipstick test (e.g. protein, glucose, nitrite, bacteria).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-vagina-feature.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-vagina-feature"
      },
      "name" : "CH EPREG Observation (Mother): Vagina Feature",
      "description" : "This profile constrains the Observation resource to represent the vagina feature (e.g. cervix, cervical os).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-observation-weight-gain.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-observation-weight-gain"
      },
      "name" : "CH EPREG Observation (Mother): Weight Gain",
      "description" : "This profile constrains the Observation resource to represent the gestational weight gain.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-organization-thcp.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-organization-thcp"
      },
      "name" : "CH EPREG Organization: Treating Healthcare Provider",
      "description" : "This profile constrains the Organization resource to represent the treating healthcare provider.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-patient-child.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-patient-child"
      },
      "name" : "CH EPREG Patient: Child",
      "description" : "This profile constrains the Patient resource to represent the child (fetus/newborn). (See also the [IBCM Fetal Record Profile](https://hl7.org/fhir/uv/ibcm/2024Sep/StructureDefinition-ibcm-fetal-record.html).)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-patient-mother.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-patient-mother"
      },
      "name" : "CH EPREG Patient: Mother",
      "description" : "This profile constrains the Patient resource to represent the pregnant individual.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-practitioner-thcp.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-practitioner-thcp"
      },
      "name" : "CH EPREG Practitioner: Treating Healthcare Provider",
      "description" : "This profile constrains the PractitionerRole resource to represent the treating healthcare provider.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-practitionerrole-thcp.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-practitionerrole-thcp"
      },
      "name" : "CH EPREG PractitionerRole: Treating Healthcare Provider",
      "description" : "This profile constrains the PractitionerRole resource to represent the treating healthcare provider.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-relatedperson-mother.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-relatedperson-mother"
      },
      "name" : "CH EPREG RelatedPerson: Mother",
      "description" : "This profile constrains the RelatedPerson resource to represent the relationship between the mother and the child.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-epreg-relatedperson-parent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-epreg-relatedperson-parent"
      },
      "name" : "CH EPREG RelatedPerson: Parent",
      "description" : "This profile constrains the RelatedPerson resource to represent the relationship between the parent (besides the biological mother) and the child.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-blood-group.html"
      }],
      "reference" : {
        "reference" : "ValueSet/blood-group"
      },
      "name" : "CH EPREG VS: Blood Group",
      "description" : "This value set includes SNOMED CT codes for blood group findings.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-fetal-position.html"
      }],
      "reference" : {
        "reference" : "ValueSet/fetal-position"
      },
      "name" : "CH EPREG VS: Fetal Position",
      "description" : "This value set includes SNOMED CT codes for fetal positions.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-fetal-rhd-antigen.html"
      }],
      "reference" : {
        "reference" : "ValueSet/fetal-rhd-antigen"
      },
      "name" : "CH EPREG VS: Fetal RhD Antigen",
      "description" : "This value set includes LOINC codes for the fetal Rhesus D determination.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-parent.html"
      }],
      "reference" : {
        "reference" : "ValueSet/parent"
      },
      "name" : "CH EPREG VS: Parent",
      "description" : "This value set includes SNOMED CT codes for the type of parent.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-AbdominalCircumference-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-AbdominalCircumference-20250205"
      },
      "name" : "UC 1: 101 cm (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Abdominal Circumference",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-abdominal-circumference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-WeightGain-20250123.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-WeightGain-20250123"
      },
      "name" : "UC 1: 11.1 kg (23.01.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Weight Gain",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-weight-gain"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-WeightGain-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-WeightGain-20250205"
      },
      "name" : "UC 1: 12.5 kg (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Weight Gain",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-weight-gain"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-BloodPressure-20250123.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-BloodPressure-20250123"
      },
      "name" : "UC 1: 120/80 mmHg (23.01.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Blood Pressure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-blood-pressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-BloodPressure-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-BloodPressure-20250205"
      },
      "name" : "UC 1: 160/100 mmHg (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Blood Pressure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-blood-pressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-FetalHeartFeature-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-FetalHeartFeature-20250205"
      },
      "name" : "UC 1: 162 /min (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Heart Feature",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-heart-feature"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-GestationalAgeInDays-20250123.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-GestationalAgeInDays-20250123"
      },
      "name" : "UC 1: 35 Weeks (23.01.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Gestational Age",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-gestational-age-in-days"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-GestationalAgeInDays-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-GestationalAgeInDays-20250205"
      },
      "name" : "UC 1: 37 Weeks (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Gestational Age",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-gestational-age-in-days"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-BodyWeight-20250123.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-BodyWeight-20250123"
      },
      "name" : "UC 1: 80.6 kg (23.01.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Body Weight",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-body-weight"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-BodyWeight-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-BodyWeight-20250205"
      },
      "name" : "UC 1: 82.0 kg (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Body Weight",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-body-weight"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-ALAT-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-ALAT-20250205"
      },
      "name" : "UC 1: ALAT 98 U/L (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-AP-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-AP-20250205"
      },
      "name" : "UC 1: AP 109 U/L (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-AST-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-AST-20250205"
      },
      "name" : "UC 1: AST 43 U/L (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-UC1-BasicInsurance.html"
      }],
      "reference" : {
        "reference" : "Coverage/UC1-BasicInsurance"
      },
      "name" : "UC 1: Basic Insurance",
      "description" : "Example for CH EPREG Coverage",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-VaginaFeature-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-VaginaFeature-20250205"
      },
      "name" : "UC 1: Bland (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Vagina Feature",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-vagina-feature"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-BloodGroup-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-BloodGroup-20250205"
      },
      "name" : "UC 1: Blood Group AB Rh+ (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab): Blood Group",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC1-Child.html"
      }],
      "reference" : {
        "reference" : "Patient/UC1-Child"
      },
      "name" : "UC 1: Child",
      "description" : "Example for CH EPREG Patient: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/UC1-Composition"
      },
      "name" : "UC 1: Composition",
      "description" : "Example for CH EPREG Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-Creatinine-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-Creatinine-20250205"
      },
      "name" : "UC 1: Creatinine 1.2 mg/dL (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC1-EncounterChild20250205.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC1-EncounterChild20250205"
      },
      "name" : "UC 1: Examination 05.02.2025 (Child)",
      "description" : "Example for CH EPREG Encounter: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC1-EncounterMother20250205.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC1-EncounterMother20250205"
      },
      "name" : "UC 1: Examination 05.02.2025 (Mother)",
      "description" : "Example for CH EPREG Encounter: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC1-EncounterChild20250123.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC1-EncounterChild20250123"
      },
      "name" : "UC 1: Examination 23.01.2025 (Child)",
      "description" : "Example for CH EPREG Encounter: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC1-EncounterMother20250123.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC1-EncounterMother20250123"
      },
      "name" : "UC 1: Examination 23.01.2025 (Mother)",
      "description" : "Example for CH EPREG Encounter: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-FetalRhD-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-FetalRhD-20250205"
      },
      "name" : "UC 1: Fetal RhD Rh+ (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab): Fetal RhD",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-rhd"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC1-Frauenzimmer.html"
      }],
      "reference" : {
        "reference" : "Organization/UC1-Frauenzimmer"
      },
      "name" : "UC 1: Frauenzimmer",
      "description" : "Example for CH EPREG Organization: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-organization-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-GFR-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-GFR-20250205"
      },
      "name" : "UC 1: GFR 54 mL/min (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-GGT-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-GGT-20250205"
      },
      "name" : "UC 1: GGT 43 U/L (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-GlucoseLab-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-GlucoseLab-20250205"
      },
      "name" : "UC 1: Glucose 8.1 mmol/L (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-UrineFinding-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-UrineFinding-20250205"
      },
      "name" : "UC 1: Glucose positive, Nitrite positive (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Urine Finding",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-urine-finding"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-Hematocrit-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-Hematocrit-20250205"
      },
      "name" : "UC 1: Hematocrit 46 % (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC1-KatrinKinderlieb.html"
      }],
      "reference" : {
        "reference" : "Patient/UC1-KatrinKinderlieb"
      },
      "name" : "UC 1: Katrin Kinderlieb",
      "description" : "Example for CH EPREG Patient: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC1-LaborPipette.html"
      }],
      "reference" : {
        "reference" : "Organization/UC1-LaborPipette"
      },
      "name" : "UC 1: Labor Pipette",
      "description" : "Example for CH Core Organization",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-FetalMovement-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-FetalMovement-20250205"
      },
      "name" : "UC 1: Normal (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Movement",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-movement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC1-PetraSectionata.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC1-PetraSectionata"
      },
      "name" : "UC 1: Petra Sectionata",
      "description" : "Example for CH EPREG Practitioner: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitioner-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC1-PetraSectionataAtFrauenzimmer.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC1-PetraSectionataAtFrauenzimmer"
      },
      "name" : "UC 1: Petra Sectionata @ Frauenzimmer",
      "description" : "Example for CH EPREG PractitionerRole",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitionerrole-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-Platelets-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-Platelets-20250205"
      },
      "name" : "UC 1: Platelets 130 (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC1-Document.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC1-Document"
      },
      "name" : "UC 1: Pregnancy Passport",
      "description" : "Example for CH EPREG Document - using absolute URLs for fullUrls/references",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-FundusHeight-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-FundusHeight-20250205"
      },
      "name" : "UC 1: Rb/0 (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Fundus Height",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fundus-height"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC1-RelatedPerson-BiologicalFather.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC1-RelatedPerson-BiologicalFather"
      },
      "name" : "UC 1: RelatedPerson Biological Father",
      "description" : "Example for CH EPREG RelatedPerson: Parent",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-relatedperson-parent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC1-RelatedPerson-Mother.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC1-RelatedPerson-Mother"
      },
      "name" : "UC 1: RelatedPerson Mother",
      "description" : "Example for CH EPREG RelatedPerson: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-relatedperson-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-UC1-SupplementaryInsurance.html"
      }],
      "reference" : {
        "reference" : "Coverage/UC1-SupplementaryInsurance"
      },
      "name" : "UC 1: Supplementary Insurance",
      "description" : "Example for CH EPREG Coverage",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-Urate-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-Urate-20250205"
      },
      "name" : "UC 1: Urate 6.3 mg/dL (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC1-FetalPosition-20250205.html"
      }],
      "reference" : {
        "reference" : "Observation/UC1-FetalPosition-20250205"
      },
      "name" : "UC 1: Vertex Presentation (05.02.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Position",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-position"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-d0b53779-fde0-4780-9ff4-9ba2a4cf9393.html"
      }],
      "reference" : {
        "reference" : "Observation/d0b53779-fde0-4780-9ff4-9ba2a4cf9393"
      },
      "name" : "UC 2: 110 /min (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Movement",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-heart-feature"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-e949f912-fc27-4849-8632-09caad9fe897.html"
      }],
      "reference" : {
        "reference" : "Observation/e949f912-fc27-4849-8632-09caad9fe897"
      },
      "name" : "UC 2: 122/83 mmHg (26.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Blood Pressure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-blood-pressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-4268bd90-eff8-41f4-a7b4-2178dac0e470.html"
      }],
      "reference" : {
        "reference" : "Observation/4268bd90-eff8-41f4-a7b4-2178dac0e470"
      },
      "name" : "UC 2: 160/60 mmHg (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Blood Pressure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-blood-pressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2f167f2f-44f7-49e3-a970-d7f7a6573cd3.html"
      }],
      "reference" : {
        "reference" : "Observation/2f167f2f-44f7-49e3-a970-d7f7a6573cd3"
      },
      "name" : "UC 2: 32 Weeks (26.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Gestational Age",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-gestational-age-in-days"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-84869994-4348-4ad3-95ee-d9b0faf75dba.html"
      }],
      "reference" : {
        "reference" : "Observation/84869994-4348-4ad3-95ee-d9b0faf75dba"
      },
      "name" : "UC 2: 32 Weeks (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Gestational Age",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-gestational-age-in-days"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-e1c73669-f935-47d1-9dcd-fab76a38bdb7.html"
      }],
      "reference" : {
        "reference" : "Observation/e1c73669-f935-47d1-9dcd-fab76a38bdb7"
      },
      "name" : "UC 2: 65 kg (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Body Weight",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-body-weight"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-f339e056-53d6-4247-9226-5339123fbd14.html"
      }],
      "reference" : {
        "reference" : "Observation/f339e056-53d6-4247-9226-5339123fbd14"
      },
      "name" : "UC 2: 65.1 kg (26.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Body Weight",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-body-weight"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2db81543-7bf1-4965-a75e-00400c62e78b.html"
      }],
      "reference" : {
        "reference" : "Observation/2db81543-7bf1-4965-a75e-00400c62e78b"
      },
      "name" : "UC 2: Bland (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Urine Finding",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-urine-finding"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-4a907770-6665-4fb4-b186-afd0ddf48742.html"
      }],
      "reference" : {
        "reference" : "Observation/4a907770-6665-4fb4-b186-afd0ddf48742"
      },
      "name" : "UC 2: Breech Presentation (26.03.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Position",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-position"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-a5c14df0-3dca-4530-a22a-072af14178b1.html"
      }],
      "reference" : {
        "reference" : "Observation/a5c14df0-3dca-4530-a22a-072af14178b1"
      },
      "name" : "UC 2: Breech Presentation (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Position",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-position"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-111d5e66-f17e-4369-90c6-9382e566040e.html"
      }],
      "reference" : {
        "reference" : "Patient/111d5e66-f17e-4369-90c6-9382e566040e"
      },
      "name" : "UC 2: Child",
      "description" : "Example for CH EPREG Patient: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-22aeb067-85f9-4b3b-9301-161604005206.html"
      }],
      "reference" : {
        "reference" : "Encounter/22aeb067-85f9-4b3b-9301-161604005206"
      },
      "name" : "UC 2: Examination 26.03.2025 (Child)",
      "description" : "Example for CH EPREG Encounter: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-8e89c502-964f-4234-9728-540d881b0380.html"
      }],
      "reference" : {
        "reference" : "Encounter/8e89c502-964f-4234-9728-540d881b0380"
      },
      "name" : "UC 2: Examination 26.03.2025 (Mother)",
      "description" : "Example for CH EPREG Encounter: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-833fd8f2-b75f-4dba-990f-6c46aa468d51.html"
      }],
      "reference" : {
        "reference" : "Encounter/833fd8f2-b75f-4dba-990f-6c46aa468d51"
      },
      "name" : "UC 2: Examination 27.03.2025 (Child)",
      "description" : "Example for CH EPREG Encounter: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-1ba6df42-ae1a-4b4a-886f-33d6b2223b1f.html"
      }],
      "reference" : {
        "reference" : "Encounter/1ba6df42-ae1a-4b4a-886f-33d6b2223b1f"
      },
      "name" : "UC 2: Examination 27.03.2025 (Mother)",
      "description" : "Example for CH EPREG Encounter: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-76c2c5aa-3d7f-438d-b23d-56ce827695fd.html"
      }],
      "reference" : {
        "reference" : "Patient/76c2c5aa-3d7f-438d-b23d-56ce827695fd"
      },
      "name" : "UC 2: Fabienne Babyglück",
      "description" : "Example for CH EPREG Patient: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-fbe019f1-6574-40be-940f-d03da0c743db.html"
      }],
      "reference" : {
        "reference" : "Organization/fbe019f1-6574-40be-940f-d03da0c743db"
      },
      "name" : "UC 2: Geburtsklinik",
      "description" : "Example for CH EPREG Organization: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-organization-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-b9145a94-ea12-479b-a031-b07d4ac9f297.html"
      }],
      "reference" : {
        "reference" : "Observation/b9145a94-ea12-479b-a031-b07d4ac9f297"
      },
      "name" : "UC 2: Glucose 3.9 mmol/L (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Lab)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-results-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-bbd6f1bc-1d87-4c90-a313-98bea06c3dfb.html"
      }],
      "reference" : {
        "reference" : "Observation/bbd6f1bc-1d87-4c90-a313-98bea06c3dfb"
      },
      "name" : "UC 2: Glucose Strip (26.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Pregnancy Progress - Further Examination",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-preg-progress"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-4b9ca365-383e-41c8-9bac-b3c79aea1c7e.html"
      }],
      "reference" : {
        "reference" : "Observation/4b9ca365-383e-41c8-9bac-b3c79aea1c7e"
      },
      "name" : "UC 2: Glucose Strip (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Pregnancy Progress - Further Examination",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-preg-progress"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1ce882f2-953f-428e-a90b-a55271020fca.html"
      }],
      "reference" : {
        "reference" : "Observation/1ce882f2-953f-428e-a90b-a55271020fca"
      },
      "name" : "UC 2: Heartburn (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Pregnancy Progress - Further Examination",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-preg-progress"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-c9bba019-9ed9-4574-84e2-f7d302e8f5d0.html"
      }],
      "reference" : {
        "reference" : "Observation/c9bba019-9ed9-4574-84e2-f7d302e8f5d0"
      },
      "name" : "UC 2: MM 5 cm (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Vagina Feature",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-vagina-feature"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC2-Document.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC2-Document"
      },
      "name" : "UC 2: Pregnancy Passport",
      "description" : "Example for CH EPREG Document - using UUIDs for fullUrls/references",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-6eafd07b-c40a-4864-874c-cfe2d5b222ed.html"
      }],
      "reference" : {
        "reference" : "Observation/6eafd07b-c40a-4864-874c-cfe2d5b222ed"
      },
      "name" : "UC 2: Rb/2 (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Fundus Height",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fundus-height"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-67d0e290-21b9-4255-9182-5fe9f21cdbb4.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/67d0e290-21b9-4255-9182-5fe9f21cdbb4"
      },
      "name" : "UC 2: RelatedPerson Mother",
      "description" : "Example for CH EPREG RelatedPerson: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-relatedperson-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-c314ae56-7edb-4ef9-b38a-216c9a979374.html"
      }],
      "reference" : {
        "reference" : "Practitioner/c314ae56-7edb-4ef9-b38a-216c9a979374"
      },
      "name" : "UC 2: Ruth Ohazwei",
      "description" : "Example for CH EPREG Practitioner: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitioner-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-e1b736e3-10bb-41aa-8d17-c7ba28895880.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/e1b736e3-10bb-41aa-8d17-c7ba28895880"
      },
      "name" : "UC 2: Ruth Ohazwei @ Geburtsklinik",
      "description" : "Example for CH EPREG PractitionerRole",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitionerrole-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-a61d6a0b-ee42-443e-92e5-167d2e42f137.html"
      }],
      "reference" : {
        "reference" : "Practitioner/a61d6a0b-ee42-443e-92e5-167d2e42f137"
      },
      "name" : "UC 2: Tanja Allesgut",
      "description" : "Example for CH EPREG Practitioner: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitioner-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-89029102-999c-4b69-a836-e4dbfbd55527.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/89029102-999c-4b69-a836-e4dbfbd55527"
      },
      "name" : "UC 2: Tanja Allesgut @ Geburtsklinik",
      "description" : "Example for CH EPREG PractitionerRole",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitionerrole-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-3e120206-7aa2-4ced-82c3-3704868e023f.html"
      }],
      "reference" : {
        "reference" : "Observation/3e120206-7aa2-4ced-82c3-3704868e023f"
      },
      "name" : "UC 2: Weak (27.03.2025)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Movement",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-movement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-BloodPressure-20250210.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-BloodPressure-20250210"
      },
      "name" : "UC 3: 120/75 mmHg (10.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Blood Pressure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-blood-pressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-FetalHeartFeatureChildA-20250210.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-FetalHeartFeatureChildA-20250210"
      },
      "name" : "UC 3: 155 /min (10.02.2025 - Child A)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Heart Feature",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-heart-feature"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-FetalHeartFeatureChildB-20250210.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-FetalHeartFeatureChildB-20250210"
      },
      "name" : "UC 3: 155 /min (10.02.2025 - Child B)",
      "description" : "Example for CH EPREG Observation (Child): Fetal Heart Feature",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-fetal-heart-feature"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-BodyWeight-20250210.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-BodyWeight-20250210"
      },
      "name" : "UC 3: 64 kg (10.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Body Weight",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-body-weight"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-GestationalAgeInDays-20250210.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-GestationalAgeInDays-20250210"
      },
      "name" : "UC 3: 7 Weeks (10.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Gestational Age",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-gestational-age-in-days"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-UC3-UrineFinding-20250210.html"
      }],
      "reference" : {
        "reference" : "Observation/UC3-UrineFinding-20250210"
      },
      "name" : "UC 3: Bland (10.02.2025)",
      "description" : "Example for CH EPREG Observation (Mother): Urine Finding",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-observation-urine-finding"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC3-ChildA.html"
      }],
      "reference" : {
        "reference" : "Patient/UC3-ChildA"
      },
      "name" : "UC 3: Child A",
      "description" : "Example for CH EPREG Patient: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC3-ChildB.html"
      }],
      "reference" : {
        "reference" : "Patient/UC3-ChildB"
      },
      "name" : "UC 3: Child B",
      "description" : "Example for CH EPREG Patient: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-UC3-ClaudiaFruehblick.html"
      }],
      "reference" : {
        "reference" : "Practitioner/UC3-ClaudiaFruehblick"
      },
      "name" : "UC 3: Claudia Frühblick",
      "description" : "Example for CH EPREG Practitioner: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitioner-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-UC3-ClaudiaFruehblickAtFrauenzimmer.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/UC3-ClaudiaFruehblickAtFrauenzimmer"
      },
      "name" : "UC 3: Claudia Frühblick @ Frauenzimmer",
      "description" : "Example for CH EPREG PractitionerRole",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-practitionerrole-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC3-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/UC3-Composition"
      },
      "name" : "UC 3: Composition",
      "description" : "Example for CH EPREG Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC3-EncounterMother20250210.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC3-EncounterMother20250210"
      },
      "name" : "UC 3: Examination 10.02.2025",
      "description" : "Example for CH EPREG Encounter: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC3-EncounterChildA20250210.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC3-EncounterChildA20250210"
      },
      "name" : "UC 3: Examination 10.02.2025 - Child A",
      "description" : "Example for CH EPREG Encounter: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-UC3-EncounterChildB20250210.html"
      }],
      "reference" : {
        "reference" : "Encounter/UC3-EncounterChildB20250210"
      },
      "name" : "UC 3: Examination 10.02.2025 - Child B",
      "description" : "Example for CH EPREG Encounter: Child",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-encounter-child"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-UC3-Frauenzimmer.html"
      }],
      "reference" : {
        "reference" : "Organization/UC3-Frauenzimmer"
      },
      "name" : "UC 3: Frauenzimmer",
      "description" : "Example for CH EPREG Organization: Treating Healthcare Provider",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-organization-thcp"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Appointment"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Appointment-UC3-Appointment20250310.html"
      }],
      "reference" : {
        "reference" : "Appointment/UC3-Appointment20250310"
      },
      "name" : "UC 3: Next Examination 10.03.2025",
      "description" : "Example for CH EPREG Appointment: Next Examination",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-appointment-next-examination"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC3-Document.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC3-Document"
      },
      "name" : "UC 3: Pregnancy Passport",
      "description" : "Example for CH EPREG Document",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC3-RelatedPerson-ChildA-Mother.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC3-RelatedPerson-ChildA-Mother"
      },
      "name" : "UC 3: RelatedPerson Child A - Mother",
      "description" : "Example for CH EPREG RelatedPerson: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-relatedperson-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-UC3-RelatedPerson-ChildB-Mother.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/UC3-RelatedPerson-ChildB-Mother"
      },
      "name" : "UC 3: RelatedPerson Child B - Mother",
      "description" : "Example for CH EPREG RelatedPerson: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-relatedperson-mother"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UC3-SophieDoppelherz.html"
      }],
      "reference" : {
        "reference" : "Patient/UC3-SophieDoppelherz"
      },
      "name" : "UC 3: Sophie Doppelherz",
      "description" : "Example for CH EPREG Patient: Mother",
      "exampleCanonical" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-patient-mother"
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
        "nameUrl" : "narrative-content.html",
        "title" : "Narrative Content",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "child-relationships.html",
        "title" : "Child Relationships",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "mapping-concept-dataelements.html",
        "title" : "Mapping Concept Data Elements",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "mapping-concept-valuesets.html",
        "title" : "Mapping Concept Value Sets",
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
      "value" : "input/resources"
    },
    {
      "code" : "path-resource",
      "value" : "input/vocabulary"
    },
    {
      "code" : "path-resource",
      "value" : "input/maps"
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
