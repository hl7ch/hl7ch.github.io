# Resource CH ALIS Connect (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-alis-connect",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ImplementationGuide/ch.fhir.ig.ch-alis-connect",
  "version" : "1.0.0",
  "name" : "CH_ALIS_CONNECT",
  "title" : "CH ALIS Connect (R4)",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-alis-connect",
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
    "id" : "chcore",
    "uri" : "http://fhir.ch/ig/ch-core/ImplementationGuide/ch.fhir.ig.ch-core",
    "packageId" : "ch.fhir.ig.ch-core",
    "version" : "7.0.0"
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
        "valueCode" : "special-url"
      },
      {
        "url" : "value",
        "valueString" : "http://forum-datenaustausch.ch/tariff/TMA"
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
        "valueString" : "http://fhir.ch/ig/ch-alis-connect/history.html"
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
    }],
    "resource" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLabServiceAssignment.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLabServiceAssignment"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLabServiceAssignment",
      "description" : "ChargeItemLabServiceAssignment",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLKAATIcd.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLKAATIcd"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLKAATIcd",
      "description" : "ChargeItemLKAATIcd",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLKAATIcd-45679.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLKAATIcd-45679"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLKAATIcd-45679",
      "description" : "ChargeItemLKAATIcd-45679",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLKAATIcd-45680.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLKAATIcd-45680"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLKAATIcd-45680",
      "description" : "ChargeItemLKAATIcd-45680",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLKAATIcdSessionB.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLKAATIcdSessionB"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLKAATIcdSessionB",
      "description" : "ChargeItemLKAATIcdSessionB",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLKAATIcdSessionB-45679.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLKAATIcdSessionB-45679"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLKAATIcdSessionB-45679",
      "description" : "ChargeItemLKAATIcdSessionB-45679",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemLKAATIcdSessionB-45680.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemLKAATIcdSessionB-45680"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemLKAATIcdSessionB-45680",
      "description" : "ChargeItemLKAATIcdSessionB-45680",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ChargeItem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ChargeItem-ChargeItemPauschaleKomplett.html"
      }],
      "reference" : {
        "reference" : "ChargeItem/ChargeItemPauschaleKomplett"
      },
      "name" : "ALIS 5.1 FHIR  ChargeItemPauschaleKomplett",
      "description" : "ChargeItemPauschaleKomplett",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-resource-format",
        "valueCode" : "application/fhir+xml"
      },
      {
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-VisitLabServiceAssignment.html"
      }],
      "reference" : {
        "reference" : "Binary/VisitLabServiceAssignment"
      },
      "name" : "ALIS 5.1 XML VisitLabServiceAssignment",
      "description" : "VisitLabServiceAssignment",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-resource-format",
        "valueCode" : "application/fhir+xml"
      },
      {
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-VisitLKAATIcd.html"
      }],
      "reference" : {
        "reference" : "Binary/VisitLKAATIcd"
      },
      "name" : "ALIS 5.1 XML VisitLKAATIcd",
      "description" : "VisitLKAATIcd",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-resource-format",
        "valueCode" : "application/fhir+xml"
      },
      {
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-VisitLKAATIcdSessionB.html"
      }],
      "reference" : {
        "reference" : "Binary/VisitLKAATIcdSessionB"
      },
      "name" : "ALIS 5.1 XML VisitLKAATIcdSessionB",
      "description" : "VisitLKAATIcdSessionB",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-resource-format",
        "valueCode" : "application/fhir+xml"
      },
      {
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-VisitPauschaleKomplett.html"
      }],
      "reference" : {
        "reference" : "Binary/VisitPauschaleKomplett"
      },
      "name" : "ALIS 5.1 XML VisitPauschaleKomplett",
      "description" : "VisitPauschaleKomplett",
      "exampleCanonical" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirDiagnosis.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirDiagnosis"
      },
      "name" : "ALIS Diagnosis to FHIR Mapping",
      "description" : "Mapping of the ALIS Diagnosis logical model to the FHIR Condition profile.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirParameterV40.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirParameterV40"
      },
      "name" : "ALIS ParameterV40 to FHIR Mapping",
      "description" : "Mapping of the ALIS ParameterV40 logical model to the FHIR ParameterV40 extension (on ChargeItem). Specific ParamTyp values (BMI, Billable, Amount, SLIndicationCode) are mapped to dedicated ChargeItem elements instead of the generic ParameterV40 extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirPersonV40.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirPersonV40"
      },
      "name" : "ALIS PersonV40 to FHIR Mapping",
      "description" : "Mapping of the ALIS PersonV40 logical model to the FHIR ChargeItem.performer element.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirService.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirService"
      },
      "name" : "ALIS Service to FHIR Mapping",
      "description" : "Mapping of the ALIS Service logical model to the FHIR ChargeItem and Condition profiles.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirServiceAssignment.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirServiceAssignment"
      },
      "name" : "ALIS ServiceAssignment to FHIR Mapping",
      "description" : "Mapping of the ALIS ServiceAssignment logical model to the FHIR ServiceAssignment extension (on ChargeItem).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirSessionSectionB.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirSessionSectionB"
      },
      "name" : "ALIS SessionSectionB to FHIR Mapping",
      "description" : "Mapping of the ALIS SessionSectionB logical model to the FHIR SessionAnnexB extension (on ChargeItem).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-Alis2FhirVisit.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/Alis2FhirVisit"
      },
      "name" : "ALIS Visit to FHIR Mapping",
      "description" : "Mapping of the ALIS Visit logical model to the FHIR Encounter, Patient and ChargeItem profiles.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-chargeitem.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-chargeitem"
      },
      "name" : "CH ALIS ChargeItem Profile",
      "description" : "Base definition for the ChargeItem resource in the context of ALIS-Connect.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-condition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-condition"
      },
      "name" : "CH ALIS Condition Profile",
      "description" : "Base definition for the Condition resource in the context of ALIS-Connect.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Boolean.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Boolean"
      },
      "name" : "CH ALIS Data Type Boolean",
      "description" : "Data Type Boolean",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Date.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Date"
      },
      "name" : "CH ALIS Data Type Date",
      "description" : "Data Type Date",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-DateTime.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/DateTime"
      },
      "name" : "CH ALIS Data Type DateTime",
      "description" : "Data Type DateTime",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Decimal.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Decimal"
      },
      "name" : "CH ALIS Data Type Decimal",
      "description" : "Data Type Decimal",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Text.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Text"
      },
      "name" : "CH ALIS Data Type Text",
      "description" : "Data Type Text",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-UnsignedInt.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/UnsignedInt"
      },
      "name" : "CH ALIS Data Type UnsignedInt",
      "description" : "Data Type UnsignedInt",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-encounter.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-encounter"
      },
      "name" : "CH ALIS Encounter Profile",
      "description" : "Base definition for the Encounter resource in the context of ALIS-Connect.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-diagnosisconfidential.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-diagnosisconfidential"
      },
      "name" : "CH ALIS Extension DiagnosisConfidential",
      "description" : "This extension describes the DiagnosisConfidential.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-form.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-form"
      },
      "name" : "CH ALIS Extension Form",
      "description" : "This extension describes the Form.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-itemnumber.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-itemnumber"
      },
      "name" : "CH ALIS Extension ItemNumber",
      "description" : "This extension describes the ItemNumber (Laufnummer).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-orderdate.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-orderdate"
      },
      "name" : "CH ALIS Extension OrderDate",
      "description" : "This extension describes the OrderDate.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-orderid.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-orderid"
      },
      "name" : "CH ALIS Extension OrderID",
      "description" : "This extension describes the OrderID.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-parameterv40.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-parameterv40"
      },
      "name" : "CH ALIS Extension ParameterV40",
      "description" : "This extension describes the ParameterV40 with ParamTyp and ParamValue.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-refitemnumber.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-refitemnumber"
      },
      "name" : "CH ALIS Extension RefItemNumber",
      "description" : "This extension describes the RefItemNumber (Referenz Laufnummer zu Hauptleistung).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-sectioncode.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-sectioncode"
      },
      "name" : "CH ALIS Extension SectionCode",
      "description" : "This extension describes the SectionCode.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-serviceassignment.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-serviceassignment"
      },
      "name" : "CH ALIS Extension ServiceAssignment",
      "description" : "This extension describes ServiceAssignment",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-serviceitemerrorcode.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-serviceitemerrorcode"
      },
      "name" : "CH ALIS Extension ServiceItemErrorCode",
      "description" : "This extension describes the ServiceItemErrorCode (Fehlercode).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-sessionannexb.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-sessionannexb"
      },
      "name" : "CH ALIS Extension SessionAnnexB",
      "description" : "This extension describes SessionAnnexB",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-sessionid.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-sessionid"
      },
      "name" : "CH ALIS Extension SessionID",
      "description" : "This extension describes the SessionID.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-termination.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-termination"
      },
      "name" : "CH ALIS Extension Termination",
      "description" : "This extension describes the TerminationVisit and TerminationReason.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-ext-tpvalue.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-ext-tpvalue"
      },
      "name" : "CH ALIS Extension TPValue",
      "description" : "This extension describes the TPValue.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-alis-connect-laterality.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-alis-connect-laterality"
      },
      "name" : "CH ALIS Laterality",
      "description" : "This code system defines the values of the ALIS Diagnosis Laterality (3.20.6 Seitigkeit).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-alis-connect-laterality-snomed.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-alis-connect-laterality-snomed"
      },
      "name" : "CH ALIS Laterality (SNOMED CT)",
      "description" : "SNOMED CT laterality qualifiers used in Condition.bodySite for the ALIS Diagnosis Laterality (l, r, b). See the ConceptMap CH ALIS Laterality to SNOMED CT.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ChAlisLateralityToSnomed.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ChAlisLateralityToSnomed"
      },
      "name" : "CH ALIS Laterality to SNOMED CT",
      "description" : "Maps the ALIS Diagnosis Laterality (l, r, b) to the SNOMED CT laterality qualifiers used in Condition.bodySite.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Diagnosis.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Diagnosis"
      },
      "name" : "CH ALIS Leistungsschnittstelle - Diagnosis",
      "description" : "This logical model describes the Diagnosis of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Header.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Header"
      },
      "name" : "CH ALIS Leistungsschnittstelle - Header",
      "description" : "This logical model describes the Header of 'Leistungsschnittstelle ALIS Version 5.1', the root element of an ALIS XML file that carries the Visits.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ParameterV40.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ParameterV40"
      },
      "name" : "CH ALIS Leistungsschnittstelle - ParameterV40",
      "description" : "This logical model describes the ParameterV40 of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-PersonV40.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/PersonV40"
      },
      "name" : "CH ALIS Leistungsschnittstelle - PersonV40",
      "description" : "This logical model describes the PersonV40 of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Service.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Service"
      },
      "name" : "CH ALIS Leistungsschnittstelle - Service",
      "description" : "This logical model describes the Service of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ServiceAssignment.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ServiceAssignment"
      },
      "name" : "CH ALIS Leistungsschnittstelle - ServiceAssignment",
      "description" : "This logical model describes the ServiceAssignment of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-SessionSectionB.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/SessionSectionB"
      },
      "name" : "CH ALIS Leistungsschnittstelle - SessionSectionB",
      "description" : "This logical model describes the Treatment of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-Visit.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/Visit"
      },
      "name" : "CH ALIS Leistungsschnittstelle - Visit",
      "description" : "This logical model describes the Visit of 'Leistungsschnittstelle ALIS Version 5.1'.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-alis-connect-paramtyp.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-alis-connect-paramtyp"
      },
      "name" : "CH ALIS ParamTyp",
      "description" : "This code system defines the ParamTyp.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-alis-connect-paramtyp.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-alis-connect-paramtyp"
      },
      "name" : "CH ALIS ParamTyp ValueSet",
      "description" : "This value set defines the ParamTyp, which are displayed via CH ALIS Extension ParameterV40.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-alis-connect-patient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-alis-connect-patient"
      },
      "name" : "CH ALIS Patient Profile",
      "description" : "Base definition for the Patient resource in the context of ALIS-Connect.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-alis-connect-persontyp.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-alis-connect-persontyp"
      },
      "name" : "CH ALIS PersonTyp",
      "description" : "This code system defines the PersonTyp.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-alis-connect-persontyp.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-alis-connect-persontyp"
      },
      "name" : "CH ALIS PersonTyp ValueSet",
      "description" : "This value set defines the PersonTyp.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-LKAAT.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/LKAAT"
      },
      "name" : "Leistungskatalog ambulante Arzttarife (LKAAT)",
      "description" : "Externally maintained ambulatory physician tariff catalogue (LKAAT) published by OAAT. Declared as not-present: its codes are referenced from this IG but not enumerated here, because the catalogue is owned and published externally.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-lkaat.html"
      }],
      "reference" : {
        "reference" : "ValueSet/lkaat"
      },
      "name" : "LKAAT",
      "description" : "Externally maintained ambulatory physician tariff catalogue (LKAAT) published by OAAT. Declared as not-present: its codes are referenced from this IG but not enumerated here, because the catalogue is owned and published externally.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-swiss-medical-specialties.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/swiss-medical-specialties"
      },
      "name" : "Swiss Medical Specialties (Fachbereiche)",
      "description" : "Code system for Swiss medical specialty areas (Fachbereiche) used in ambulatory care settings. Based on the regulation document 'Reglement Fachbereiche inkl. Liste der Fachbereiche' valid from January 1, 2026. Declared as fragment: only the codes actually referenced in this IG are listed here.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-SwissMedicalSpecialities.html"
      }],
      "reference" : {
        "reference" : "ValueSet/SwissMedicalSpecialities"
      },
      "name" : "SwissMedicalSpecialities",
      "description" : "ValueSet for Swiss medical specialty areas (Fachbereiche) used in ambulatory care settings. Based on the regulation document 'Reglement Fachbereiche inkl. Liste der Fachbereiche' valid from January 1, 2026. Declared as fragment: only the codes actually referenced in this IG are listed here.",
      "exampleBoolean" : false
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
        "nameUrl" : "mapping.html",
        "title" : "Mapping",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
        "generation" : "html"
      },
      {
        "nameUrl" : "logicalmodels.html",
        "title" : "Logical Models",
        "generation" : "html"
      },
      {
        "nameUrl" : "extensions.html",
        "title" : "Extensions",
        "generation" : "html"
      },
      {
        "nameUrl" : "terminology.html",
        "title" : "Terminology",
        "generation" : "html"
      },
      {
        "nameUrl" : "changelog.html",
        "title" : "Changelog",
        "generation" : "markdown"
      }]
    },
    "parameter" : [{
      "code" : "path-pages",
      "value" : "input/pages"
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
