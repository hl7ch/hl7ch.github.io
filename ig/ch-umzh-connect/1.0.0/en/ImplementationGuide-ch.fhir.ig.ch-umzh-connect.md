# Resource CH UMZH Connect IG (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-umzh-connect",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-umzh-connect/ImplementationGuide/ch.fhir.ig.ch-umzh-connect",
  "version" : "1.0.0",
  "name" : "CHUMZHConnect",
  "title" : "CH UMZH Connect IG (R4)",
  "status" : "active",
  "date" : "2026-12-18",
  "publisher" : "UMZH Connect Team",
  "contact" : [{
    "name" : "UMZH Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://umzhconnect.ch/"
    }]
  }],
  "description" : "FHIR Implementation Guide for the University Medicine Zurich (UMZH) focusing on referral processes",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-umzh-connect",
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
    "id" : "ch_fhir_ig_ch_emed",
    "uri" : "http://fhir.ch/ig/ch-emed/ImplementationGuide/ch.fhir.ig.ch-emed",
    "packageId" : "ch.fhir.ig.ch-emed",
    "version" : "6.0.1"
  },
  {
    "id" : "ch_fhir_ig_ch_etoc",
    "uri" : "http://fhir.ch/ig/ch-etoc/ImplementationGuide/ch.fhir.ig.ch-etoc",
    "packageId" : "ch.fhir.ig.ch-etoc",
    "version" : "3.0.2"
  },
  {
    "id" : "ch_fhir_ig_ch_orf",
    "uri" : "http://fhir.ch/ig/ch-orf/ImplementationGuide/ch.fhir.ig.ch-orf",
    "packageId" : "ch.fhir.ig.ch-orf",
    "version" : "3.0.3"
  },
  {
    "id" : "hl7_fhir_uv_cow",
    "uri" : "http://hl7.org/fhir/uv/cow/ImplementationGuide/hl7.fhir.uv.cow",
    "packageId" : "hl7.fhir.uv.cow",
    "version" : "1.0.0-ballot"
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
        "valueString" : "2024+"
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
        "valueString" : "http://fhir.ch/ig/ch-umzh-connect/history.html"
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
        "valueUri" : "AllergyIntolerance-AllergyGado.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/AllergyGado"
      },
      "name" : "AllergyGado",
      "description" : "Allergy intolerance against gadolinium-based contrast agent. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Appointment"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Appointment-AppointmentOrthopedicConsultation.html"
      }],
      "reference" : {
        "reference" : "Appointment/AppointmentOrthopedicConsultation"
      },
      "name" : "Appointment Orthopedic Pre-Surgery Consultation",
      "description" : "Pre-operative orthopedic consultation scheduled before the planned knee surgery. Intermediary result referenced in the completed Coordination Task output. Hosted on fulfiller.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-DocDischargeReportOrthopedics.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/DocDischargeReportOrthopedics"
      },
      "name" : "Austrittsbericht Orthopädie",
      "description" : "Discharge report after knee surgery. Referenced in the completed Coordination Task output. Hosted on fulfiller.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-umzh-connect-coordinationtask.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-umzh-connect-coordinationtask"
      },
      "name" : "CH UMZH Connect Coordination Task",
      "description" : "CH UMZH Connect Coordination Task",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-umzh-connect-questionnaireresponse.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-umzh-connect-questionnaireresponse"
      },
      "name" : "CH UMZH Connect QuestionnaireResponse",
      "description" : "QuestionnaireResponse authored and hosted by the Placer during a UMZH Connect workflow.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-umzh-connect-servicerequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-umzh-connect-servicerequest"
      },
      "name" : "CH UMZH Connect ServiceRequest",
      "description" : "CH UMZH Connect ServiceRequest is derived from CH eTOC",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-umzh-connect-servicerequest-category.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-umzh-connect-servicerequest-category"
      },
      "name" : "CH UMZH Connect ServiceRequest Category",
      "description" : "Value set for ServiceRequest.category defining the type of service request.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-ch-umzhconnectig-servicerequest-insurance.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/ch-umzhconnectig-servicerequest-insurance"
      },
      "name" : "ch-umzhconnectig-servicerequest-insurance",
      "description" : "Custom search parameter for ServiceRequest.insurance",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-ch-umzhconnectig-servicerequest-reasonreference.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/ch-umzhconnectig-servicerequest-reasonreference"
      },
      "name" : "ch-umzhconnectig-servicerequest-reasonreference",
      "description" : "Custom search parameter for ServiceRequest.reasonReference",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-ch-umzhconnectig-servicerequest-supportinginfo.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/ch-umzhconnectig-servicerequest-supportinginfo"
      },
      "name" : "ch-umzhconnectig-servicerequest-supportinginfo",
      "description" : "Custom search parameter for ServiceRequest.supportingInfo",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-ch-umzhconnectig-task-outputcanonical.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/ch-umzhconnectig-task-outputcanonical"
      },
      "name" : "ch-umzhconnectig-task-outputcanonical",
      "description" : "Custom search parameter for Task.output.valueCanonical",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-ch-umzhconnectig-task-outputreference.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/ch-umzhconnectig-task-outputreference"
      },
      "name" : "ch-umzhconnectig-task-outputreference",
      "description" : "Custom search parameter for Task.output.valueReference",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CapabilityStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CapabilityStatement-ChUmzhConnectCapabilityStatement.html"
      }],
      "reference" : {
        "reference" : "CapabilityStatement/ChUmzhConnectCapabilityStatement"
      },
      "name" : "ChUmzhConnectCapabilityStatement",
      "description" : "UMZH Connect API requirements. This CapabilityStatement applies to both the [Placer](ActorDefinition-ch-umzh-connect-placer.html) and [Fulfiller](ActorDefinition-ch-umzh-connect-fulfiller.html) server roles. The required interactions overlap significantly; the applicable subset depends on the actor role:\n- **Placer server** — hosts the ServiceRequest and all referenced clinical resources. \\\nThe Fulfiller queries these via `read` and `search`.\n- **Fulfiller server** — hosts the Coordination Task and related output resources. \\\nThe Placer creates it via `create`, applies selective updates via `update`, and queries via `read` and `search`.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-CoverageMeier.html"
      }],
      "reference" : {
        "reference" : "Coverage/CoverageMeier"
      },
      "name" : "Coverage P. Meier",
      "description" : "Coverage (Garant) with Mrs. Meier as beneficiary and the health insurance Krankenkasse as issuer of the policy (represented as contained resource). Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedicationAspirin.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedicationAspirin"
      },
      "name" : "Discharge Medication Aspirin",
      "description" : "Aspirin (Acetylsalicylic acid 100 mg) blood thinner for thromboprophylaxis after knee surgery. Discharge medication referenced in the completed Coordination Task output. Hosted on fulfiller.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Endpoint"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Endpoint-EndpointFulfiller.html"
      }],
      "reference" : {
        "reference" : "Endpoint/EndpointFulfiller"
      },
      "name" : "Endpoint Fulfiller",
      "description" : "FHIR REST API endpoint for Fulfiller. Hosted on registry.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Endpoint"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Endpoint-EndpointPlacer.html"
      }],
      "reference" : {
        "reference" : "Endpoint/EndpointPlacer"
      },
      "name" : "Endpoint Placer",
      "description" : "FHIR REST API endpoint for Placer. Hosted on registry.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ActorDefinition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ActorDefinition-ch-umzh-connect-fulfiller.html"
      }],
      "reference" : {
        "reference" : "ActorDefinition/ch-umzh-connect-fulfiller"
      },
      "name" : "Fulfiller",
      "description" : "The party performing the requested service. Hosts the Coordination Task and related output resources.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Fulfiller.html"
      }],
      "reference" : {
        "reference" : "Organization/Fulfiller"
      },
      "name" : "Fulfiller Organization",
      "description" : "Example Organization for Fulfiller. Hosted on registry.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-HansMuster.html"
      }],
      "reference" : {
        "reference" : "Practitioner/HansMuster"
      },
      "name" : "Hans Muster",
      "description" : "Example for CH IG Practitioner. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-HansMusterRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/HansMusterRole"
      },
      "name" : "Hans Muster Role",
      "description" : "Example PractitionerRole for Hans Muster as referring physician at Placer. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "HealthcareService"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "HealthcareService-HealthcareServiceOrthopedicsFulfiller.html"
      }],
      "reference" : {
        "reference" : "HealthcareService/HealthcareServiceOrthopedicsFulfiller"
      },
      "name" : "HealthcareService Orthopedics Fulfiller",
      "description" : "Example HealthcareService for orthopedic referrals provided by Fulfiller. Hosted on registry.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "HealthcareService"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "HealthcareService-HealthcareServiceTumorboardFulfiller.html"
      }],
      "reference" : {
        "reference" : "HealthcareService/HealthcareServiceTumorboardFulfiller"
      },
      "name" : "HealthcareService Sarcoma Tumor Board Fulfiller",
      "description" : "Example HealthcareService for sarcoma tumor board provided by Fulfiller. Hosted on registry.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-HeartFailureHFrEF.html"
      }],
      "reference" : {
        "reference" : "Condition/HeartFailureHFrEF"
      },
      "name" : "Heart Failure HFrEF",
      "description" : "Chronic heart failure with reduced ejection fraction (HFrEF), NYHA class II. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImagingStudy"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImagingStudy-ImagingCT.html"
      }],
      "reference" : {
        "reference" : "ImagingStudy/ImagingCT"
      },
      "name" : "ImagingCT",
      "description" : "CT Scan Right Knee. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImagingStudy"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImagingStudy-ImagingPET.html"
      }],
      "reference" : {
        "reference" : "ImagingStudy/ImagingPET"
      },
      "name" : "ImagingPET",
      "description" : "PET Scan Whole Body (external). Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-MedAspirin.html"
      }],
      "reference" : {
        "reference" : "Medication/MedAspirin"
      },
      "name" : "Medication Aspirin",
      "description" : "Aspirin (Acetylsalicylic acid 100 mg) film tablet. Standalone (non-contained) Medication resource referenced by the discharge MedicationStatement.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedicationConcor.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedicationConcor"
      },
      "name" : "Medication Concor",
      "description" : "Concor (Bisoprolol 10 mg) beta-blocker for heart failure treatment. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedicationEntresto.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedicationEntresto"
      },
      "name" : "Medication Entresto",
      "description" : "Entresto (Sacubitril/valsartan 97/103 mg) for heart failure treatment. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-PetraMeier.html"
      }],
      "reference" : {
        "reference" : "Patient/PetraMeier"
      },
      "name" : "Petra Meier",
      "description" : "Example for CH Core Patient. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ActorDefinition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ActorDefinition-ch-umzh-connect-placer.html"
      }],
      "reference" : {
        "reference" : "ActorDefinition/ch-umzh-connect-placer"
      },
      "name" : "Placer",
      "description" : "The party initiating the referral or order. Hosts the ServiceRequest and all referenced clinical resources.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Placer.html"
      }],
      "reference" : {
        "reference" : "Organization/Placer"
      },
      "name" : "Placer Organization",
      "description" : "Example Organization for Placer. Hosted on registry.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-ReferralOrthopedicSurgery.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/ReferralOrthopedicSurgery"
      },
      "name" : "Referral Orthopedic Surgery",
      "description" : "Example ServiceRequest for a referral to orthopedic surgery for knee replacement evaluation using the CH eTOC profile. Hosted on placer.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-servicerequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-ReferralTumorboard.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/ReferralTumorboard"
      },
      "name" : "Referral Sarcoma Tumor Board",
      "description" : "Example ServiceRequest for a referral to tumor board for sarcoma. Hosted on placer.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-servicerequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-SarcomaKnee.html"
      }],
      "reference" : {
        "reference" : "Condition/SarcomaKnee"
      },
      "name" : "SarcomaKnee",
      "description" : "Synovial sarcoma of the right knee. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-QuestionnaireSmokingStatus.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/QuestionnaireSmokingStatus"
      },
      "name" : "Smoking Status Questionnaire",
      "description" : "Questionnaire sent by Fulfiller to Placer to inquire about the patient's smoking status. Hosted on fulfiller.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "QuestionnaireResponse-QuestionnaireResponseSmokingStatus.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/QuestionnaireResponseSmokingStatus"
      },
      "name" : "Smoking Status Questionnaire Response",
      "description" : "QuestionnaireResponse created by the Placer providing the patient's smoking status. Referenced from Task.input by absolute URL. Hosted on placer.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-questionnaireresponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-DocCardiologyAttachment.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/DocCardiologyAttachment"
      },
      "name" : "Sprechstundenbericht Kardiologie",
      "description" : "Example of Document Reference with attachment (pdf). Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-SuspectedACLRupture.html"
      }],
      "reference" : {
        "reference" : "Condition/SuspectedACLRupture"
      },
      "name" : "Suspected ACL Rupture",
      "description" : "Suspected rupture of left anterior cruciate ligament after an accident. Hosted on placer.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Task"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Task-TaskReferralOrthopedicSurgeryCancelled.html"
      }],
      "reference" : {
        "reference" : "Task/TaskReferralOrthopedicSurgeryCancelled"
      },
      "name" : "Task for Referral Orthopedic Surgery (Cancelled by Placer)",
      "description" : "Task as submitted by the Placer to cancel the Initial Task before the Fulfiller has started work. Identical to the Initial Task except for status cancelled and the added statusReason; the Fulfiller's server sets lastModified. Hosted on fulfiller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-coordinationtask"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Task"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Task-TaskReferralOrthopedicSurgeryCompleted.html"
      }],
      "reference" : {
        "reference" : "Task/TaskReferralOrthopedicSurgeryCompleted"
      },
      "name" : "Task for Referral Orthopedic Surgery (Completed with Results)",
      "description" : "Completed Task after Fulfiller has performed the knee surgery. Carries forward the smoking-status Questionnaire (output) and the Placer-hosted QuestionnaireResponse referenced by absolute URL (input), and adds the results: the intermediary pre-surgery consultation Appointment, the discharge report and the discharge medication (blood thinner) in Task.output. Hosted on fulfiller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-coordinationtask"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Task"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Task-TaskReferralOrthopedicSurgery.html"
      }],
      "reference" : {
        "reference" : "Task/TaskReferralOrthopedicSurgery"
      },
      "name" : "Task for Referral Orthopedic Surgery (Initial)",
      "description" : "Initial Task created by Placer based on the ServiceRequest and sent to Fulfiller. Hosted on fulfiller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-coordinationtask"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Task"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Task-TaskReferralOrthopedicSurgeryUpdated.html"
      }],
      "reference" : {
        "reference" : "Task/TaskReferralOrthopedicSurgeryUpdated"
      },
      "name" : "Task for Referral Orthopedic Surgery (Updated with Questionnaire)",
      "description" : "Updated Task after Fulfiller has accepted the initial Task and added a reference to the Questionnaire to request smoking status from Placer. Hosted on fulfiller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-coordinationtask"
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
        "nameUrl" : "core-concept-workflow-api.html",
        "title" : "Workflow oriented API design",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "core-concept-registry.html",
        "title" : "Registry",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "workflow-states.html",
        "title" : "Workflow States",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-referral-orthopedic.html",
        "title" : "Referral - Orthopedic Surgery",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-referral-sarcoma-tumorboard.html",
        "title" : "Referral - Sarcoma Tumor Board",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "security.html",
        "title" : "Security",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "guidance-reference-architecture.html",
        "title" : "Reference Architecture",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "security-implementation.html",
        "title" : "Security Implementation",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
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
      },
      {
        "nameUrl" : "guidance-interactions.html",
        "title" : "Interactions",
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
