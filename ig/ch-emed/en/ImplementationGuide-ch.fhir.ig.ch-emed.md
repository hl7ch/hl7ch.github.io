# Resource CH EMED (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-emed",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-emed/ImplementationGuide/ch.fhir.ig.ch-emed",
  "version" : "6.0.1",
  "name" : "CH_EMED",
  "title" : "CH EMED (R4)",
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
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    }]
  }],
  "description" : "Implementation Guide for the eMedication in Switzerland.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-emed",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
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
    "id" : "hl7_terminology_r4",
    "uri" : "http://terminology.hl7.org/ImplementationGuide/hl7.terminology",
    "packageId" : "hl7.terminology.r4",
    "version" : "7.5.0"
  },
  {
    "id" : "hl7_fhir_uv_extensions_r4",
    "uri" : "http://hl7.org/fhir/extensions/ImplementationGuide/hl7.fhir.uv.extensions",
    "packageId" : "hl7.fhir.uv.extensions.r4",
    "version" : "5.4.1"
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
        "valueString" : "2020+"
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
        "valueString" : "http://fhir.ch/ig/ch-emed/history.html"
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
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-1-1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/1-1-Composition"
      },
      "name" : "1-1 Composition for Medication Treatment Plan document",
      "description" : "Example for Composition - Use case step 1-1: First entry (including header information, section(s) and references) in the MTP document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationtreatmentplan"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-1-1-MedStatTriatec.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/1-1-MedStatTriatec"
      },
      "name" : "1-1 Medication Statement with Medication Triatec",
      "description" : "Example for MedicationStatement (MTP) - Use case step 1-1: The record of the medication Triatec, to be taken by Monika Wegmüller in the future.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-1-MedicationTreatmentPlan.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-1-MedicationTreatmentPlan"
      },
      "name" : "1-1 Medication Treatment Plan document",
      "description" : "Example for Bundle - Use case step 1-1: Decision for Triatec as medication treatment for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationtreatmentplan"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-1-2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/1-2-Composition"
      },
      "name" : "1-2 Composition for Medication Dispense document",
      "description" : "Example for Composition - Use case step 1-2: First entry (including header information, section(s) and references) in the DIS document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-2-MedicationDispense.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-2-MedicationDispense"
      },
      "name" : "1-2 Medication Dispense document",
      "description" : "Example for Bundle - Use case step 1-2: Medication dispense of Triatec to Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationDispense-2-4-MedDispBeloczok.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/2-4-MedDispBeloczok"
      },
      "name" : "1-2 Medication Dispense with Medication Beloc Zok",
      "description" : "Example for MedicationDispense (DIS) - Use case step 2-4: The record of the supply of Beloc Zok.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationDispense-1-2-MedDispTriatec.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/1-2-MedDispTriatec"
      },
      "name" : "1-2 Medication Dispense with Medication Triatec",
      "description" : "Example for MedicationDispense (DIS) - Use case step 1-1: The record of the supply of Triatec.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-1-Composition"
      },
      "name" : "2-1 Composition for Medication List document",
      "description" : "Example for Composition - Use case step 2-1: First entry (including header information, section(s) and references) in the LIST document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationlist"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationDispense-2-1-MedDispTriatec.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/2-1-MedDispTriatec"
      },
      "name" : "2-1 Medication Dispense with Medication Triatec",
      "description" : "Example for MedicationDispense (LIST) - Use case step 2-1: Entry in the dynamically generated medication list for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationdispense-list"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-1-MedicationList.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-1-MedicationList"
      },
      "name" : "2-1 Medication List document",
      "description" : "Example for Bundle - Use case step 2-1: Dynamically generated medication list for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationlist"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-2-1-MedStatTriatec.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/2-1-MedStatTriatec"
      },
      "name" : "2-1 Medication Statement with Medication Triatec",
      "description" : "Example for MedicationStatement (LIST) - Use case step 2-1: Entry in the dynamically generated medication list for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-list"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-2-Composition"
      },
      "name" : "2-2 Composition for Pharmaceutical Advice document",
      "description" : "Example for Composition - Use case step 2-2: First entry (including header information, section(s) and references) in the PADV document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-pharmaceuticaladvice"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-2-ObsPharmaceuticalAdvice.html"
      }],
      "reference" : {
        "reference" : "Observation/2-2-ObsPharmaceuticalAdvice"
      },
      "name" : "2-2 Observation for Pharmaceutical Advice document",
      "description" : "Example for Observation (PADV) - Use case step 2-2: Cancellation of Triatec due to undesired side effects.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-2-PharmaceuticalAdvice.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-2-PharmaceuticalAdvice"
      },
      "name" : "2-2 Pharmaceutical Advice document",
      "description" : "Example for Bundle - Use case step 2-2: Cancellation of medication with Triatec due to undesired side effects of the active ingredient Ramipril.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-pharmaceuticaladvice"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-3-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-3-Composition"
      },
      "name" : "2-3 Composition for Medication Treatment Plan document",
      "description" : "Example for Composition - Use case step 2-3: First entry (including header information, section(s) and references) in the MTP document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationtreatmentplan"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-2-3-MedStatBeloczok.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/2-3-MedStatBeloczok"
      },
      "name" : "2-3 Medication Statement with Medication Beloc Zok",
      "description" : "Example for MedicationStatement (MTP) - Use case step 2-3: The record of the medication Beloc Zok, to be taken by Monika Wegmüller in the future.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-3-MedicationTreatmentPlan.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-3-MedicationTreatmentPlan"
      },
      "name" : "2-3 Medication Treatment Plan document",
      "description" : "Example for Bundle - Use case step 2-3: Decistion for Beloc Zok as new medication treatment for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationtreatmentplan"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-4-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-4-Composition"
      },
      "name" : "2-4 Composition for Medication Dispense document",
      "description" : "Example for Composition - Use case step 2-4: First entry (including header information, section(s) and references) in the DIS document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-4-MedicationDispense.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-4-MedicationDispense"
      },
      "name" : "2-4 Medication Dispense document",
      "description" : "Example for Bundle - Use case step 2-4: Medication dispense of Beloc Zok to Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-5-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-5-Composition"
      },
      "name" : "2-5 Composition for Medication Treatment Plan document",
      "description" : "Example for Composition - Use case step 2-5: First entry (including header information, section(s) and references) in the MTP document. The authors of the document are represented as person and device.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationtreatmentplan"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-2-5-MedStatNorvasc.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/2-5-MedStatNorvasc"
      },
      "name" : "2-5 Medication Statement with Medication Norvasc",
      "description" : "Example for MedicationStatement (MTP) - Use case step 2-5: The record of the medication Norvasc, to be taken by Monika Wegmüller in the future.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-5-MedicationTreatmentPlan.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-5-MedicationTreatmentPlan"
      },
      "name" : "2-5 Medication Treatment Plan document",
      "description" : "Example for Bundle - Use case step 2-5: Decistion for Norvasc as new medication treatment for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationtreatmentplan"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-6-MedicationPrescription.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-6-MedicationPrescription"
      },
      "name" : "2-6 Medication Prescription document",
      "description" : "Example for Bundle - Use case 2-6: Prescription for Belok Zok for Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationprescription"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationRequest-2-6-MedReqNorvasc.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/2-6-MedReqNorvasc"
      },
      "name" : "2-6 Medication Request with Medication Norvasc",
      "description" : "Example for MedicationRequest (PRE) - Use case step 2-6: The order for the supply of Norvasc.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationrequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-2-6-pdf.html"
      }],
      "reference" : {
        "reference" : "Binary/2-6-pdf"
      },
      "name" : "2-6 PDF as original representation of the Medication Prescription document",
      "description" : "Example for Binary - Use case step 2-6: Original representation (PDF) in the PRE document.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-7-MedicationCard.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-7-MedicationCard"
      },
      "name" : "2-7 Medication Card document",
      "description" : "Example for Bundle - Use case step 2-7: Medication plan for Monika Wegmüller, created by her general practitioner. The 'fullUrl' elements of the entries and the references use absolute URLs.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationcard"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-7-MedicationCard-UUIDfullUrl.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-7-MedicationCard-UUIDfullUrl"
      },
      "name" : "2-7 Medication Card document (with references/fullUrls as UUIDs)",
      "description" : "Example for Bundle - Use case step 2-7: Medication plan for Monika Wegmüller, created by her general practitioner. The 'fullUrl' elements of the entries and the references use UUIDs.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationcard"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-2-7-MedStatBeloczok.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/2-7-MedStatBeloczok"
      },
      "name" : "2-7 Medication Statement with Medication Beloc Zok",
      "description" : "Example for MedicationStatement (CARD) - Use case step 2-7: The record of Beloc Zok as part of the current medication of Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-card"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-2-7-MedStatNorvasc.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/2-7-MedStatNorvasc"
      },
      "name" : "2-7 Medication Statement with Medication Norvasc",
      "description" : "Example for MedicationStatement (CARD) - Use case step 2-7: The record of Norvasc as part of the current medication of Monika Wegmüller.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-card"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-2-7-pdf.html"
      }],
      "reference" : {
        "reference" : "Binary/2-7-pdf"
      },
      "name" : "2-7 PDF as original representation of the Medication Card document",
      "description" : "Example for Binary - Use case step 2-7: Original representation (PDF) in the CARD document.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-3-1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/3-1-Composition"
      },
      "name" : "3-1 Composition for Medication Dispense document",
      "description" : "Example for Composition - Use case step 3-1: First entry (including header information, section(s) and references) in the DIS document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-3-1-MedicationDispense.html"
      }],
      "reference" : {
        "reference" : "Bundle/3-1-MedicationDispense"
      },
      "name" : "3-1 Medication Dispense document",
      "description" : "Example for Bundle - Use case step 3-1: Documentation of the medication administration of NaCl to Max Moser.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-3-2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/3-2-Composition"
      },
      "name" : "3-2 Composition for Medication Dispense document",
      "description" : "Example for Composition - Use case step 3-3: First entry (including header information, section(s) and references) in the DIS document.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-3-2-MedicationDispense.html"
      }],
      "reference" : {
        "reference" : "Bundle/3-2-MedicationDispense"
      },
      "name" : "3-2 Medication Dispense document",
      "description" : "Example for Bundle - Use case step 3-2: Documentation of the medication administration of Fentanyl to Max Moser.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-dosage-medicationrequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-dosage-medicationrequest"
      },
      "name" : "CH EMED Dosage (MedicationRequest)",
      "description" : "Definition of the dosage (used in MedicationRequest)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-dosage.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-dosage"
      },
      "name" : "CH EMED Dosage (MedicationStatement / MedicationDispense)",
      "description" : "Definition of the dosage (used in MedicationStatement / MedicationDispense)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-dosage-split.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-dosage-split"
      },
      "name" : "CH EMED Dosage Split",
      "description" : "Definition of the split dosage (used in MedicationStatement / MedicationDispense / MedicationRequest)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-dispense.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-dispense"
      },
      "name" : "CH EMED Extension Dispense",
      "description" : "Extension to reference an external MedicationDispense/MedicationAdministration and the Medication Dispense document that contains it",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-last-considered-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-last-considered-document"
      },
      "name" : "CH EMED Extension Last Considered Document",
      "description" : "Extension including the identifier of the last considered document for consolidating this MedicationStatement.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-medicationrequest-changed.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-medicationrequest-changed"
      },
      "name" : "CH EMED Extension MedicationRequest Changed",
      "description" : "Extension to represent the changed MedicationRequest",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-medicationstatement-changed.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-medicationstatement-changed"
      },
      "name" : "CH EMED Extension MedicationStatement Changed",
      "description" : "Extension to represent the changed MedicationStatement",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-pharmaceuticaladvice.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-pharmaceuticaladvice"
      },
      "name" : "CH EMED Extension Pharmaceutical Advice",
      "description" : "Extension to reference an external Observation and the Pharmaceutical Advice document that contains it",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-prescription.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-prescription"
      },
      "name" : "CH EMED Extension Prescription",
      "description" : "Extension to reference an external MedicationRequest and the Medication Prescription document that contains it",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-treatmentplan.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-treatmentplan"
      },
      "name" : "CH EMED Extension Treatment Plan",
      "description" : "Extension to reference an external MedicationStatement and the Medication Treatment Plan document that contains it",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medication.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medication"
      },
      "name" : "CH EMED Medication",
      "description" : "Definition of the medication",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medication-medicationdispense.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medication-medicationdispense"
      },
      "name" : "CH EMED Medication (MedicationDispense)",
      "description" : "Definition of the medication for the medication dispense",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-composition-medicationcard.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-composition-medicationcard"
      },
      "name" : "CH EMED Medication Card Composition",
      "description" : "Definition of the composition for the medication card document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-document-medicationcard.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-document-medicationcard"
      },
      "name" : "CH EMED Medication Card Document",
      "description" : "Definition of the bundle for the medication card document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-composition-medicationdispense.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-composition-medicationdispense"
      },
      "name" : "CH EMED Medication Dispense Composition",
      "description" : "Definition of the composition for the medication dispense document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-document-medicationdispense.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-document-medicationdispense"
      },
      "name" : "CH EMED Medication Dispense Document",
      "description" : "Definition of the bundle for the medication dispense document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-composition-medicationlist.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-composition-medicationlist"
      },
      "name" : "CH EMED Medication List Composition",
      "description" : "Definition of the composition for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-document-medicationlist.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-document-medicationlist"
      },
      "name" : "CH EMED Medication List Document",
      "description" : "Definition of the bundle for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-composition-medicationprescription.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-composition-medicationprescription"
      },
      "name" : "CH EMED Medication Prescription Composition",
      "description" : "Definition of the composition for the medication prescription document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-document-medicationprescription.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-document-medicationprescription"
      },
      "name" : "CH EMED Medication Prescription Document",
      "description" : "Definition of the bundle for the medication prescription document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-composition-medicationtreatmentplan.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-composition-medicationtreatmentplan"
      },
      "name" : "CH EMED Medication Treatment Plan Composition",
      "description" : "Definition of the composition for the medication treatment plan document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-document-medicationtreatmentplan.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-document-medicationtreatmentplan"
      },
      "name" : "CH EMED Medication Treatment Plan Document",
      "description" : "Definition of the bundle for the medication treatment plan document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationadministration.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationadministration"
      },
      "name" : "CH EMED MedicationAdministration (DIS)",
      "description" : "Definition of the medication administration for the medication dispense document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationadministration-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationadministration-list"
      },
      "name" : "CH EMED MedicationAdministration (LIST)",
      "description" : "Definition of the medication administration for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationdispense.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationdispense"
      },
      "name" : "CH EMED MedicationDispense (DIS)",
      "description" : "Definition of the medication dispense for the medication dispense document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationdispense-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationdispense-list"
      },
      "name" : "CH EMED MedicationDispense (LIST)",
      "description" : "Definition of the medication dispense for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationrequest-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationrequest-list"
      },
      "name" : "CH EMED MedicationRequest (LIST)",
      "description" : "Definition of the medication request for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationrequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationrequest"
      },
      "name" : "CH EMED MedicationRequest (PRE)",
      "description" : "Definition of the medication request for the medication prescription document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationrequest-changed.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationrequest-changed"
      },
      "name" : "CH EMED MedicationRequest Changed",
      "description" : "Definition of the changed medication request for the pharmaceutical advice document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationrequest-changed-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationrequest-changed-list"
      },
      "name" : "CH EMED MedicationRequest Changed (LIST)",
      "description" : "Definition of the changed medication request for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationstatement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationstatement"
      },
      "name" : "CH EMED MedicationStatement",
      "description" : "Definition of the medication statement for the medication treatment plan document (and as basis medication statement)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationstatement-card.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationstatement-card"
      },
      "name" : "CH EMED MedicationStatement (CARD)",
      "description" : "Definition of the medication statement for the medication card document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationstatement-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationstatement-list"
      },
      "name" : "CH EMED MedicationStatement (LIST)",
      "description" : "Definition of the medication statement for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationstatement-changed.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationstatement-changed"
      },
      "name" : "CH EMED MedicationStatement Changed",
      "description" : "Definition of the changed medication statement for the pharmaceutical advice document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-medicationstatement-changed-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-medicationstatement-changed-list"
      },
      "name" : "CH EMED MedicationStatement Changed (LIST)",
      "description" : "Definition of the changed medication statement for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-observation-list.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-observation-list"
      },
      "name" : "CH EMED Observation (LIST)",
      "description" : "Definition of the observation for the medication list document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-observation"
      },
      "name" : "CH EMED Observation (PADV)",
      "description" : "Definition of the observation for the pharmaceutical advice document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-organization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-organization"
      },
      "name" : "CH EMED Organization",
      "description" : "Definition of the organization for the eMedication context",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-composition-pharmaceuticaladvice.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-composition-pharmaceuticaladvice"
      },
      "name" : "CH EMED Pharmaceutical Advice Composition",
      "description" : "Definition of the composition for the pharmaceutical advice document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-document-pharmaceuticaladvice.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-document-pharmaceuticaladvice"
      },
      "name" : "CH EMED Pharmaceutical Advice Document",
      "description" : "Definition of the bundle for the pharmaceutical advice document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-practitioner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-practitioner"
      },
      "name" : "CH EMED Practitioner",
      "description" : "Definition of the practitioner for the eMedication context",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-practitionerrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-practitionerrole"
      },
      "name" : "CH EMED PractitionerRole",
      "description" : "Definition of the practitioner role for the eMedication context",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-uuid-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-uuid-identifier"
      },
      "name" : "CH EMED UUID Identifier",
      "description" : "An Identifier profile enforcing CH EMED rules for UUID-based identifiers.     \n- `system` SHALL be `urn:ietf:rfc:3986`\n- `value` SHALL be a UUID in URN format (`urn:uuid:[uuid]`)     \n\nSee also [Relationship between Documents](relationship-between-documents.html#identifier-format) for more information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-Comp-ChangeDosage.html"
      }],
      "reference" : {
        "reference" : "Composition/Comp-ChangeDosage"
      },
      "name" : "Composition - Change Dosage",
      "description" : "Example for Composition - First entry (including header information, section(s) and references) in the PADV document with a dosage change.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-composition-pharmaceuticaladvice"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-ExampleDevice.html"
      }],
      "reference" : {
        "reference" : "Device/ExampleDevice"
      },
      "name" : "Example Device",
      "description" : "Example for Device - A device as (one of the) author(s) of a document.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-FamilienHausarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/FamilienHausarzt"
      },
      "name" : "Familien Hausarzt",
      "description" : "Example for Practitioner - Use case steps 1.x-2.x: General practitioner with a GLN.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-FamilienHausarztAtHausarzt.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/FamilienHausarztAtHausarzt"
      },
      "name" : "Familien Hausarzt @ Hausarzt",
      "description" : "Example for PractitionerRole - Use case steps 1.x-2.x: Representing the relationship between 'Familien Hausarzt' (practitioner) and 'Hausarzt' (organization).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Hausarzt.html"
      }],
      "reference" : {
        "reference" : "Organization/Hausarzt"
      },
      "name" : "Hausarzt",
      "description" : "Example for Organization - Use case steps 1.x-2.x: Organization with a GLN and the address.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-MaxMoser.html"
      }],
      "reference" : {
        "reference" : "Patient/MaxMoser"
      },
      "name" : "Max Moser",
      "description" : "Example for Patient - Use case steps 3.x: Male patient with a local patient identifier, date of birth and address.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationAdministration"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationAdministration-3-2-MedAdminFentanyl.html"
      }],
      "reference" : {
        "reference" : "MedicationAdministration/3-2-MedAdminFentanyl"
      },
      "name" : "Medication Administration Fentanyl",
      "description" : "Example for MedicationAdministration (DIS) - Use case step 3-2: The record of the administration (consumation) of Fentanyl.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationadministration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationAdministration"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationAdministration-3-1-MedAdminNacl.html"
      }],
      "reference" : {
        "reference" : "MedicationAdministration/3-1-MedAdminNacl"
      },
      "name" : "Medication Administration NaCL",
      "description" : "Example for MedicationAdministration (DIS) - Use case step 3-1: The record of the administration (consumation) of NaCL.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationadministration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationDispense-MedDispTriatec-WasNotSubstituted.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/MedDispTriatec-WasNotSubstituted"
      },
      "name" : "Medication Dispense was not substituted",
      "description" : "Example for MedicationDispense (DIS) - Triatec with the explicit statement, that is was NOT substituted.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationDispense-MedDispTriatec-WasSubstituted.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/MedDispTriatec-WasSubstituted"
      },
      "name" : "Medication Dispense was substituted",
      "description" : "Example for MedicationDispense (DIS) - Triatec with the statement, that is was substituted.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationRequest-MedReq-ChangeMedication.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/MedReq-ChangeMedication"
      },
      "name" : "Medication Request - Changed Medication",
      "description" : "Example for MedicationRequest - A new MedicationRequest with the new medication. It is referenced from Observation (PADV 'CHANGE') which includes the note to the change and it references the Observation itself.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationrequest-changed"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationRequest-MedReq-ComplexDosage.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/MedReq-ComplexDosage"
      },
      "name" : "Medication Request - Complex Dosage",
      "description" : "Example for MedicationRequest - Order for the supply of Wallwurz Gel with a complex dosage (free text), as a reserve medication and without timing information.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationrequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-AsNeededWithMaxDose.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/AsNeededWithMaxDose"
      },
      "name" : "Medication Statement with a medication in reserve and a maximum dosage",
      "description" : "Example for MedicationStatment - Nitrostat with the dosage instruction: 'Take 1 tablet as needed for chest pain, maximum 3 tablets in 15 minutes'.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedStatTriatec-ChangeDosage.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedStatTriatec-ChangeDosage"
      },
      "name" : "Medication Statement with changed dosage",
      "description" : "Example for MedicationStatment - A new MedicationStatement with the a new dosage. It is referenced from the Observation (PADV 'CHANGE') which includes the note to the change and it references the Observation itself.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-changed"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-NotRecommendedTimingCodes.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/NotRecommendedTimingCodes"
      },
      "name" : "Medication Statement with NOT recommended timing codes",
      "description" : "Example for MedicationStatment - Norvasc with NOT recommended timing codes.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medicationstatement-card"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-MedicationWithTwoIngredients.html"
      }],
      "reference" : {
        "reference" : "Medication/MedicationWithTwoIngredients"
      },
      "name" : "Medication with 2 ingredients",
      "description" : "Example for Medication - Exforge with the two ingredients Amlodipine and Valsartan.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medication-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-MedicationWithATC.html"
      }],
      "reference" : {
        "reference" : "Medication/MedicationWithATC"
      },
      "name" : "Medication with ATC",
      "description" : "Example for Medication - NaraDex as a foreign product (non-Swiss) and therefore using the ATC code.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medication"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-MonikaWegmueller.html"
      }],
      "reference" : {
        "reference" : "Patient/MonikaWegmueller"
      },
      "name" : "Monika Wegmueller",
      "description" : "Example for Patient - Use case steps 1.x-2.x: Female patient with a local patient identifier, date of birth and address.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Obs-ChangeDosage.html"
      }],
      "reference" : {
        "reference" : "Observation/Obs-ChangeDosage"
      },
      "name" : "Observation for Pharmaceutical Advice document - change of dosage",
      "description" : "Example for Observation (PADV) - CHANGE with new MedicationStatement (change in dosage: 1 tablet in the morning instead of 0.5 tablet).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-PharmaceuticalAdvice-ChangeMedicament.html"
      }],
      "reference" : {
        "reference" : "Observation/PharmaceuticalAdvice-ChangeMedicament"
      },
      "name" : "Observation for Pharmaceutical Advice document - change of medication",
      "description" : "Example for Observation (PADV) - CHANGE with new MedicationRequest (generic medication: Amlodipine instead of Norvasc).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-observation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-PharmaceuticalAdvice-ChangeDosage.html"
      }],
      "reference" : {
        "reference" : "Bundle/PharmaceuticalAdvice-ChangeDosage"
      },
      "name" : "Pharmaceutical Advice document to change the dosage",
      "description" : "Example for Bundle - Documentation of a dosage change (1 tablet in the morning instead of 0.5 tablet) for the medication Triatec.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-document-pharmaceuticaladvice"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-PriskaHuber.html"
      }],
      "reference" : {
        "reference" : "Practitioner/PriskaHuber"
      },
      "name" : "Priska Huber",
      "description" : "Example for Practitioner - Use case steps 3.x: Paramedic with a GLN.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-PriskaHuberAtRettungsdienst.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/PriskaHuberAtRettungsdienst"
      },
      "name" : "Priska Huber @ Rettungsdienst",
      "description" : "Example for PractitionerRole - Use case steps 3.x: Representing the relationship between 'Priska Huber' (practitioner) and 'Rettungsdienst' (organization).",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Rettungsdienst.html"
      }],
      "reference" : {
        "reference" : "Organization/Rettungsdienst"
      },
      "name" : "Rettungsdienst",
      "description" : "Example for Organization - Use case steps 3.x: Organization with a GLN and the address.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TriatecWithCodeNotFromVS.html"
      }],
      "reference" : {
        "reference" : "Medication/TriatecWithCodeNotFromVS"
      },
      "name" : "Triatec with code not from VS",
      "description" : "Example for Medication - Triatec with an ingredient code (SCT), which is NOT included in the SCT-VS which has an extensible binding.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medication"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TriatecWithLocalCodes.html"
      }],
      "reference" : {
        "reference" : "Medication/TriatecWithLocalCodes"
      },
      "name" : "Triatec with local codes",
      "description" : "Example for Medication - Triatec with the defined GTIN and a local medication code.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-medication-medicationdispense"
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
        "nameUrl" : "medication-treatment-plan-document.html",
        "title" : "Medication Treatment Plan document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "medication-prescription-document.html",
        "title" : "Medication Prescription document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "medication-dispense-document.html",
        "title" : "Medication Dispense document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "pharmaceutical-advice-document.html",
        "title" : "Pharmaceutical Advice document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "medication-list-document.html",
        "title" : "Medication List document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "medication-card-document.html",
        "title" : "Medication Card document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-german.html",
        "title" : "Anwendungsfälle",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-french.html",
        "title" : "Cas d’application",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "dosage.html",
        "title" : "Dosage",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "repeated-dispense.html",
        "title" : "Repeated Dispense",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "authorship.html",
        "title" : "Authorship",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "relationship-between-documents.html",
        "title" : "Relationship Between Documents",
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
        "nameUrl" : "changelog.html",
        "title" : "Change Log",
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
