# Resource CH eTOC (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-etoc",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-etoc/ImplementationGuide/ch.fhir.ig.ch-etoc",
  "version" : "3.0.2",
  "name" : "CH_eTOC",
  "title" : "CH eTOC (R4)",
  "status" : "active",
  "date" : "2026-12-18",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "Juerg P. Bleuer",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch"
    }]
  }],
  "description" : "Implementation guide for eTOC based on CH ORF",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-etoc",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
    "id" : "hl7tx",
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-dependency-comment",
      "valueMarkdown" : "Automatically added as a dependency - all IGs depend on HL7 Terminology"
    }],
    "uri" : "http://terminology.hl7.org/ImplementationGuide/hl7.terminology",
    "packageId" : "hl7.terminology.r4",
    "version" : "7.5.0"
  },
  {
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
    "id" : "ch_fhir_ig_ch_orf",
    "uri" : "http://fhir.ch/ig/ch-orf/ImplementationGuide/ch.fhir.ig.ch-orf",
    "packageId" : "ch.fhir.ig.ch-orf",
    "version" : "3.0.3"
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
        "valueString" : "2021+"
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
        "valueString" : "http://fhir.ch/ig/ch-etoc/history.html"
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
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-AllergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/AllergyIntolerance"
      },
      "name" : "Allergy / Intolerance",
      "description" : "Example for Allergy / Intolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-allergyintolerance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Appointment"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Appointment-AppointmentHospitalStay.html"
      }],
      "reference" : {
        "reference" : "Appointment/AppointmentHospitalStay"
      },
      "name" : "Appointment Hospital Stay",
      "description" : "Example for Appointment",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-DocumentReferenceAttachment.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/DocumentReferenceAttachment"
      },
      "name" : "Befund_Rx_Thorax_S_Ufferer_20190401",
      "description" : "Example of Document Reference for Attachment (e.g. pdf)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Biopsy.html"
      }],
      "reference" : {
        "reference" : "Observation/Biopsy"
      },
      "name" : "Biopsie Duodenum / Magen",
      "description" : "Example for Pathology result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-pathology-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BodyHeight.html"
      }],
      "reference" : {
        "reference" : "Observation/BodyHeight"
      },
      "name" : "Body Height 176 cm",
      "description" : "Example for Body Height Observation",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-bodyheight-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BodyWeight.html"
      }],
      "reference" : {
        "reference" : "Observation/BodyWeight"
      },
      "name" : "Body Weight 99 kg",
      "description" : "Example for Body Weight Observation",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-bodyweight-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-DocumentEtoc.html"
      }],
      "reference" : {
        "reference" : "Bundle/DocumentEtoc"
      },
      "name" : "Bundle Medical Referral",
      "description" : "Example for Bundle",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-allergyintolerance.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-allergyintolerance"
      },
      "name" : "CH eTOC Allergy Intolerance",
      "description" : "Definition for the Allergy Intolerance resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-bodyheight-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-bodyheight-observation"
      },
      "name" : "CH eTOC Body Height Observation",
      "description" : "Definition for the Body Height Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-bodyweight-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-bodyweight-observation"
      },
      "name" : "CH eTOC Body Weight Observation",
      "description" : "Definition for the Body Weight Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-cardiology-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-cardiology-observation"
      },
      "name" : "CH eTOC Cardiology Observation",
      "description" : "Definition for the cardiology Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-composition"
      },
      "name" : "CH eTOC Composition",
      "description" : "Definition for the Composition resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-device.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-device"
      },
      "name" : "CH eTOC Device",
      "description" : "Definition for the Device resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-document"
      },
      "name" : "CH eTOC Document",
      "description" : "Definition for the Bundle (document) resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-expecteddeliverydate.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-expecteddeliverydate"
      },
      "name" : "CH eTOC Expected Delivery Date Observation",
      "description" : "Definition for the Expected Delivery Date Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-functionalstatus.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-functionalstatus"
      },
      "name" : "CH eTOC Functional Status Condition",
      "description" : "Definition for the Functional Status Condition resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-immunization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-immunization"
      },
      "name" : "CH eTOC immunizationstatus",
      "description" : "Definition for the immunizationstatus resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-lab-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-lab-observation"
      },
      "name" : "CH eTOC Lab Observation",
      "description" : "Definition for the Lab Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-illness.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-illness"
      },
      "name" : "CH eTOC Past History of Illnesses Condition",
      "description" : "Definition for the Past History of Illnesses Condition resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-pathology-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-pathology-observation"
      },
      "name" : "CH eTOC Pathology Observation",
      "description" : "Definition for the Pathology Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-pregnancystatus.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-pregnancystatus"
      },
      "name" : "CH eTOC Pregnancy Status Observation",
      "description" : "Definition for the Pregnancy Status Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-primary-diagnosis.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-primary-diagnosis"
      },
      "name" : "CH eTOC Primary Diagnosis Condition",
      "description" : "Definition for the Primary Diagnosis Condition resource in the context of electronic tranisiton of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-procedure.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-procedure"
      },
      "name" : "CH eTOC Procedure",
      "description" : "Definition for the Procedure resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-radiology-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-radiology-observation"
      },
      "name" : "CH eTOC Radiology Observation",
      "description" : "Definition for the Radiology Observation resource in the context of CH eTOC.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-secondary-diagnosis.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-secondary-diagnosis"
      },
      "name" : "CH eTOC Secondary Diagnosis Condition",
      "description" : "Definition for the Secondary Diagnosis Condition resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-servicerequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-servicerequest"
      },
      "name" : "CH eTOC Service Request",
      "description" : "Definition for the ServiceRequest resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-etoc-socialhistory.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-etoc-socialhistory"
      },
      "name" : "CH eTOC Social History Condition",
      "description" : "Definition for the Social History Condition resource in the context of electronic transition of care.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-CompositionEtoc.html"
      }],
      "reference" : {
        "reference" : "Composition/CompositionEtoc"
      },
      "name" : "Composition Medical Referral",
      "description" : "Example for Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-CoverageKVG.html"
      }],
      "reference" : {
        "reference" : "Coverage/CoverageKVG"
      },
      "name" : "Coverage KVG",
      "description" : "Example for Coverage",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-DAtaenterer.html"
      }],
      "reference" : {
        "reference" : "Practitioner/DAtaenterer"
      },
      "name" : "Doris Ataenterer",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-DAtaentererHappyDoctors.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/DAtaentererHappyDoctors"
      },
      "name" : "Doris Ataenterer@Happy Doctors",
      "description" : "Example for PractionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Electrocardiogram.html"
      }],
      "reference" : {
        "reference" : "Observation/Electrocardiogram"
      },
      "name" : "EKG",
      "description" : "Example for cardiology result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-cardiology-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Hemoglobin.html"
      }],
      "reference" : {
        "reference" : "Observation/Hemoglobin"
      },
      "name" : "Haemoglobin",
      "description" : "Example for Lab result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-lab-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-HbA1c.html"
      }],
      "reference" : {
        "reference" : "Observation/HbA1c"
      },
      "name" : "Hb-A1c",
      "description" : "Example for Lab result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-lab-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-HappyHospital.html"
      }],
      "reference" : {
        "reference" : "Organization/HappyHospital"
      },
      "name" : "Innere Medizin Klinik Happy Hospital",
      "description" : "Example for Organization",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-LocationHospitalStay.html"
      }],
      "reference" : {
        "reference" : "Location/LocationHospitalStay"
      },
      "name" : "Location Hospital Stay",
      "description" : "Example for Location",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-MedicationEtoc1.html"
      }],
      "reference" : {
        "reference" : "Medication/MedicationEtoc1"
      },
      "name" : "Medication at Medical Referral (Erdabyclor)",
      "description" : "Medication at Medical Referral",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-MedicationEtoc2.html"
      }],
      "reference" : {
        "reference" : "Medication/MedicationEtoc2"
      },
      "name" : "Medication at Medical Referral (Morphin)",
      "description" : "Medication at Medical Referral",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-MedicationEtoc3.html"
      }],
      "reference" : {
        "reference" : "Medication/MedicationEtoc3"
      },
      "name" : "Medication at Medical Referral (Nitroglycerin)",
      "description" : "Medication at Medical Referral",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-allergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-allergyIntolerance"
      },
      "name" : "Module Questionnaire AllergyIntolerlance",
      "description" : "Subquestionnaire AllergyIntolerlance",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-anamnesis.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-anamnesis"
      },
      "name" : "Module Questionnaire Anamnesis",
      "description" : "Subquestionnaire Anamnesis",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-attachment.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-attachment"
      },
      "name" : "Module Questionnaire Attachment",
      "description" : "Subquestionnaire Attachment",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-cardiology.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-cardiology"
      },
      "name" : "Module Questionnaire Cardiology",
      "description" : "Subquestionnaire cardiology",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-diagnosis.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-diagnosis"
      },
      "name" : "Module Questionnaire Diagnosis",
      "description" : "Subquestionnaire Diagnosis",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-imaging.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-imaging"
      },
      "name" : "Module Questionnaire imaging",
      "description" : "Subquestionnaire imaging",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-immunizationstatus.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-immunizationstatus"
      },
      "name" : "Module Questionnaire immunizationstatus",
      "description" : "Subquestionnaire immunizationstatus",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-lab.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-lab"
      },
      "name" : "Module Questionnaire Lab",
      "description" : "Subquestionnaire Lab",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-medication.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-medication"
      },
      "name" : "Module Questionnaire Medication",
      "description" : "Subquestionnaire Medication",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-pathology.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-pathology"
      },
      "name" : "Module Questionnaire Pathologyg",
      "description" : "Subquestionnaire Pathology",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-etoc-module-purpose.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-etoc-module-purpose"
      },
      "name" : "Module Questionnaire Purpose",
      "description" : "Subquestionnaire Purpose",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-ORderplacer.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ORderplacer"
      },
      "name" : "Ottilie Rderplacer",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-ORderplacerHappyDoctors.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/ORderplacerHappyDoctors"
      },
      "name" : "Ottilie Rderplacer@Happy Doctors",
      "description" : "Example for PractionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-ORderfiller.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ORderfiller"
      },
      "name" : "Otto Rderfiller",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-ORderfillerHappyHospital.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/ORderfillerHappyHospital"
      },
      "name" : "Otto Rderfiller@Happy Hospital",
      "description" : "Example for PractionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-PastHistoryofIllnessesConditionEtoc.html"
      }],
      "reference" : {
        "reference" : "Condition/PastHistoryofIllnessesConditionEtoc"
      },
      "name" : "Past History of Illnesses",
      "description" : "HistoryofIllnessesCondition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-illness"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-HappyDoctors.html"
      }],
      "reference" : {
        "reference" : "Organization/HappyDoctors"
      },
      "name" : "Praxis Happy Doctors",
      "description" : "Example for Organization",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-PrimaryDiagnosis.html"
      }],
      "reference" : {
        "reference" : "Condition/PrimaryDiagnosis"
      },
      "name" : "Primary Diagnosis",
      "description" : "Example for Primary Diagnosis Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-primary-diagnosis"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-QuestionnaireEtoc-modular.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/QuestionnaireEtoc-modular"
      },
      "name" : "Questionnaire eTOC (Modular version)",
      "description" : "Questionnaire Modules",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-QuestionnaireEtoc.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/QuestionnaireEtoc"
      },
      "name" : "QuestionnaireEtoc",
      "description" : "Example of Questionnaire",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "QuestionnaireResponse-QuestionnaireResponseEtocRequestPrevious.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/QuestionnaireResponseEtocRequestPrevious"
      },
      "name" : "QuestionnaireResponse für die Anfrage für Unterlagen von früher",
      "description" : "Example for QuestionnaireResponse for a request for a discharge letter from earlier",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "QuestionnaireResponse-QuestionnaireResponseEtocTransCare.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/QuestionnaireResponseEtocTransCare"
      },
      "name" : "QuestionnaireResponse für eine Überweisung",
      "description" : "Example for QuestionnaireResponse for a transition of care letter",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-SMeier.html"
      }],
      "reference" : {
        "reference" : "Practitioner/SMeier"
      },
      "name" : "Sabine Meier",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-SecondaryDiagnosis1.html"
      }],
      "reference" : {
        "reference" : "Condition/SecondaryDiagnosis1"
      },
      "name" : "Secondary Diagnosis 1",
      "description" : "Example for Secondary Diagnosis Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-secondary-diagnosis"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-SecondaryDiagnosis2.html"
      }],
      "reference" : {
        "reference" : "Condition/SecondaryDiagnosis2"
      },
      "name" : "Secondary Diagnosis 2",
      "description" : "Example for Diagnosis Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-secondary-diagnosis"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-ServiceRequestEtoc.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/ServiceRequestEtoc"
      },
      "name" : "ServiceRequest Medical Referral",
      "description" : "Example for ServiceRequest",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-servicerequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-SUfferer.html"
      }],
      "reference" : {
        "reference" : "Patient/SUfferer"
      },
      "name" : "Susanna Ufferer",
      "description" : "Example for Patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Imaging.html"
      }],
      "reference" : {
        "reference" : "Observation/Imaging"
      },
      "name" : "Thx ap / seitl.",
      "description" : "Example for Imaging Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-radiology-observation"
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
        "nameUrl" : "usecase-english.html",
        "title" : "Use Cases",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-german.html",
        "title" : "Anwendungsfälle",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "questionnaire-form.html",
        "title" : "Questionnaire",
        "generation" : "html"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
        "generation" : "html"
      },
      {
        "nameUrl" : "extensions.html",
        "title" : "Extensions",
        "generation" : "html"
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
