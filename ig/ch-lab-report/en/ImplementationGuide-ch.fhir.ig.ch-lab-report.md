# Resource CH LAB-Report (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-lab-report",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-lab-report/ImplementationGuide/ch.fhir.ig.ch-lab-report",
  "version" : "2.0.1",
  "name" : "CH_LAB_REPORT",
  "title" : "CH LAB-Report (R4)",
  "status" : "active",
  "date" : "2026-12-18",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch"
    }]
  },
  {
    "name" : "Marcel Hanselmann",
    "telecom" : [{
      "system" : "email",
      "value" : "laborprojektgruppe@gmail.com",
      "use" : "work"
    }]
  }],
  "description" : "FHIR® Implementation Guide for Laboratory Reports in Switzerland",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-lab-report",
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
    "id" : "hl7_fhir_uv_xver_r5_r4",
    "uri" : "http://hl7.org/fhir/uv/xver/ImplementationGuide/hl7.fhir.uv.xver-r5.r4",
    "packageId" : "hl7.fhir.uv.xver-r5.r4",
    "version" : "0.1.0"
  },
  {
    "id" : "hl7_fhir_eu_laboratory",
    "uri" : "http://hl7.eu/fhir/laboratory/ImplementationGuide/hl7.fhir.eu.laboratory",
    "packageId" : "hl7.fhir.eu.laboratory",
    "version" : "0.1.1"
  },
  {
    "id" : "hl7_fhir_uv_ips",
    "uri" : "http://hl7.org/fhir/uv/ips/ImplementationGuide/hl7.fhir.uv.ips",
    "packageId" : "hl7.fhir.uv.ips",
    "version" : "1.1.0"
  },
  {
    "id" : "hl7_fhir_eu_extensions",
    "uri" : "http://hl7.eu/fhir/extensions/ImplementationGuide/hl7.fhir.eu.extensions",
    "packageId" : "hl7.fhir.eu.extensions",
    "version" : "0.1.0"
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
        "valueString" : "http://fhir.ch/ig/ch-lab-report/history.html"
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
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-Afinion-2.html"
      }],
      "reference" : {
        "reference" : "Device/Afinion-2"
      },
      "name" : "Afinion™ 2",
      "description" : "Example of a Hematology Analyzer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-device-analyzer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-729d1c62-051e-4e3a-80d4-06f861b2a794.html"
      }],
      "reference" : {
        "reference" : "Device/729d1c62-051e-4e3a-80d4-06f861b2a794"
      },
      "name" : "Afinion™ CRP Test",
      "description" : "Example of a laboratory Testkit",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-device-test-kit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-AlbuminCreatininRatioUrin.html"
      }],
      "reference" : {
        "reference" : "Observation/AlbuminCreatininRatioUrin"
      },
      "name" : "Albumin Creatinin Ratio Urin",
      "description" : "Example of Laboratory Test Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-albumin-creatinine-urine-ratio"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Specimen"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Specimen-BloodCBC.html"
      }],
      "reference" : {
        "reference" : "Specimen/BloodCBC"
      },
      "name" : "Blood CBC Sample",
      "description" : "Example for Specimen for automated CBC Examination",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-specimen"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroupMemberABO.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroupMemberABO"
      },
      "name" : "Blood Group ABO",
      "description" : "Example reporting just blood group ABO System",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ChLab-observation-single-test"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroupPanel.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroupPanel"
      },
      "name" : "Blood Group ABO Rh Panel",
      "description" : "Example reporting Blood Group and RhD Result separately in a member and coded with SNOMED CT",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ChLab-observation-panel"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroup-codedResult-2.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroup-codedResult-2"
      },
      "name" : "Blood Group coded Result with Components ABO, RhD, Antibody Screen Test and DAT",
      "description" : "Example reporting ABO group [Type], Rh [Type], antibody screen test and DAT",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroup-codedResult-1.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroup-codedResult-1"
      },
      "name" : "Blood Group coded Result with Components ABO, RhD, Date, Period and Antibody Results",
      "description" : "Example reporting ABO group [Type], Rh [Type], T + S, Antibodies",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroup-codedResult-3.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroup-codedResult-3"
      },
      "name" : "Blood Group coded Result with Components Hemoglobine, ABO, RhD, Rh Phenotype and Antibody Results",
      "description" : "Example reporting Hemoglobin, ABO group [Type] and Rh [Type], Rhesus Phenotype and Antibodies",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroup-freeTextResult-2.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroup-freeTextResult-2"
      },
      "name" : "Blood Group free Text Result with Components ABO, RhD, Antibody Screen Test and DAT",
      "description" : "Example reporting ABO group [Type], Rh [Type], antibody screen test and DAT",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroup-freeTextResult-1.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroup-freeTextResult-1"
      },
      "name" : "Blood Group free Text Result with Components ABO, RhD, Date, Period and Antibody Results",
      "description" : "Example reporting ABO group [Type], Rh [Type], T + S, Antibodies",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroup-freeTextResult-3.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroup-freeTextResult-3"
      },
      "name" : "Blood Group free Text Result with Components Hemoglobine, ABO, RhD, Rh Phenotype and Antibody Results",
      "description" : "Example reporting Hemoglobin, ABO group [Type] and Rh [Type], Rhesus Phenotype and Antibodies",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroupCompAB0CompRhD.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroupCompAB0CompRhD"
      },
      "name" : "Blood Group Panel with Component ABO and Component Rh",
      "description" : "Example reporting ABO group [Type] and Rh [Type] separately in a component and coded with SNOMED CT",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroupCompAB0CompRhDWeakD.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroupCompAB0CompRhDWeakD"
      },
      "name" : "Blood Group Panel with Component ABO and Component Rh resulting Weak D",
      "description" : "Example reporting ABO group [Type] and Rh [Type] separately in a component and coded with SNOMED CT, the latter proving weak D is in VS",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroupMemberRh.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroupMemberRh"
      },
      "name" : "Blood Group Rh",
      "description" : "Example reporting just blood group Rh System",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ChLab-observation-single-test"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-BloodGroupAB0RhD.html"
      }],
      "reference" : {
        "reference" : "Observation/BloodGroupAB0RhD"
      },
      "name" : "Blood Group Rh combined",
      "description" : "Example reporting Blood Group and RhD Result combined and coded with SNOMED CT",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-blood-group"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-LabResultReport-1-tvt.html"
      }],
      "reference" : {
        "reference" : "Bundle/LabResultReport-1-tvt"
      },
      "name" : "Bundle 1-tvt",
      "description" : "Example of a Laboratory Report for scenario deep vein thrombosis, containing Results from Hematology, Coagulation and Clinical Chemistry",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-LabResultReport-2-electrophoresis.html"
      }],
      "reference" : {
        "reference" : "Bundle/LabResultReport-2-electrophoresis"
      },
      "name" : "Bundle 2-electrophoresis",
      "description" : "Example of a Laboratory Report containing images",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-LabResultReport-3-breath-test.html"
      }],
      "reference" : {
        "reference" : "Bundle/LabResultReport-3-breath-test"
      },
      "name" : "Bundle 3-breath-test",
      "description" : "Example of a laboratory report containing scalar results in chronological order",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-LabResultReport-4-sepsis.html"
      }],
      "reference" : {
        "reference" : "Bundle/LabResultReport-4-sepsis"
      },
      "name" : "Bundle 4-sepsis",
      "description" : "Example of a Laboratory Report for suspected sepsis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-egfr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-egfr"
      },
      "name" : "CH LAB Observation Results: eGFR",
      "description" : "Renal function can be determined by laboratory measurement of serum creatinine, from which the estimated glomerular filtration rate (eGFR) can be calculated.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-egfr-ckd-epi-2009.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-egfr-ckd-epi-2009"
      },
      "name" : "CH LAB Observation Results: eGFR-CKD-EPI(ASR) 2009 Profile for blacks and non-blacks",
      "description" : "Renal function can be determined by laboratory measurement of serum creatinine, from \nwhich the estimated glomerular (eGFR_CKD_EPI) filtration rate can be calculated. Further input parameters are age, race, gender, body height and weight.\n \nUse [this calculator:](https://nierenrechner.de/index.php?page=egfr-ckd-rechner)\nor [GFR Calculators:](http://www.mdrd.com/)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-specimen-additive-substance.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-specimen-additive-substance"
      },
      "name" : "CH LAB-Report Additive Substance",
      "description" : "This profile defines how to represent Specimen Additive Substances in HL7 FHIR for the purpose of this guide.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-lab-bloodgroup-antibody-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-lab-bloodgroup-antibody-vs"
      },
      "name" : "CH LAB-Report BloodGroup Antibody Result (SNOMED CT coded substances)",
      "description" : "This value set is used in the ChLabObservationBloodGroup profile. It contains results of Blood Group Antibodies\n(substance) coded with SNOMED CT. It is used in the ChLabObservationBloodGroup profile",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-lab-bloodgroup-antibody-screen-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-lab-bloodgroup-antibody-screen-vs"
      },
      "name" : "CH LAB-Report BloodGroup Antibody Screen Test (LOINC codes)",
      "description" : "This value set is used in the ChLabObservationBloodGroup profile. It represents\natypical IgG antibodies prior to transfusion or during pregnancy. The screening test is designed\nspecifically to detect IgG antibodies and some IgM antibodies (non ABO) may also be detected.\nAntibodies detected by the antibody screen should then be identified, and a titer performed if\nthe antibody identified is considered to be clinically significant during pregnancy.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-lab-bloodgroup-immuno-hematology-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-lab-bloodgroup-immuno-hematology-vs"
      },
      "name" : "CH LAB-Report BloodGroup Immunohematology Tests (SNOMED CT coded procedures)",
      "description" : "This value set is used in the ChLabObservationBloodGroup profile. It contains Laboratory tests related to immunohematology",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-observation-code-mdrd-male-female.html"
      }],
      "reference" : {
        "reference" : "ValueSet/observation-code-mdrd-male-female"
      },
      "name" : "CH LAB-Report Codes for eGFR (MDRD)",
      "description" : "ValueSet for the allowed eGFR among males and eGFR among females codes",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-observation-code-cdk-epi-2009.html"
      }],
      "reference" : {
        "reference" : "ValueSet/observation-code-cdk-epi-2009"
      },
      "name" : "CH LAB-Report Codes for eGFR in CKD-EPI",
      "description" : "ValueSet for the allowed eGFRcr and eGFRcr-cys codes among non-blacks",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-observation-code-cdk-epi-2021.html"
      }],
      "reference" : {
        "reference" : "ValueSet/observation-code-cdk-epi-2021"
      },
      "name" : "CH LAB-Report Codes for eGFR in CKD-EPI 2021",
      "description" : "ValueSet for the allowed eGFRcr and eGFRcr-cys codes, has no race term",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-observation-code-entsvol-ratio.html"
      }],
      "reference" : {
        "reference" : "ValueSet/observation-code-entsvol-ratio"
      },
      "name" : "CH LAB-Report Codes for Erythrocyte Distribuiton Width Test",
      "description" : "ValueSet for the allowed codes ENTVOL and RATIO",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-report-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-report-composition"
      },
      "name" : "CH LAB-Report Composition: Laboratory Report",
      "description" : "This profile constrains the Composition resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-report-device-analyzer.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-report-device-analyzer"
      },
      "name" : "CH LAB-Report Device: Analyzer",
      "description" : "Holds Laboratory Analyzer Data.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-report-device-test-kit.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-report-device-test-kit"
      },
      "name" : "CH LAB-Report Device: TestKit",
      "description" : "Holds Laboratory Test-Kit Data.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-diagnosticreport.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-diagnosticreport"
      },
      "name" : "CH LAB-Report DiagnosticReport: Laboratory Report",
      "description" : "This profile constrains the DiagnosticReport resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-report-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-report-document"
      },
      "name" : "CH LAB-Report Document: Laboratory Report",
      "description" : "This profile constrains the Bundle resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-cbc-panel.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-cbc-panel"
      },
      "name" : "CH LAB-Report Observation Results CBC Panel - Blood by Automated count, Results in nested Profiles",
      "description" : "This panel is the traditional hemogram plus platelet count which must now be reported with with hemograms according to current US re-imbursement rule The panel includes 2 different RDWs to accommodate the two different ways of reporting them. (Most automated instruments report as a percent ). The hemoglobin produced by the automatic counters does not use a counting method to generate the hemoglobin so we have used the fotometry version of hemoglobin in this panel.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-cbc.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-cbc"
      },
      "name" : "CH LAB-Report Observation Results CBC Panel - Blood by Automated count, Results in sliced component",
      "description" : "Profile for observation laboratory result of automated Count of Blood Cells. We choose as Unit 10⁹/L or 10¹²/L for Cell Count.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-albumin-creatinine-urine-ratio.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-albumin-creatinine-urine-ratio"
      },
      "name" : "CH LAB-Report Observation Results: Albumin/Creatinine Ratio in Urine",
      "description" : "This profile constrains the ChLabObservationSingleTest profile determine ratio of the concentration of albumin and creatinine in urine.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-blood-group.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-blood-group"
      },
      "name" : "CH LAB-Report Observation Results: Blood Group",
      "description" : "Profile to report Blood Group and RhD data. In addition to the code element valuesets delivered from EU Laboratory we have added\n3 supplement value sets: CH LAB-Report BloodGroup Antibody Screen Test Result, CH LAB-Report BloodGroup Antibody Result, CH LAB-Report BloodGroup Immunohematology\nTests. These value sets have a candidate binding, i.e. they are candidates to substitute general value sets in some\ndefined situations.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-egfr-mdrd.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-egfr-mdrd"
      },
      "name" : "CH LAB-Report Observation Results: eGFR - MDRD Profile for male and female Patients, components for blacks and non-blacks",
      "description" : "Renal function can be determined by laboratory measurement of serum creatinine, from which the estimated glomerular\n(eGFR_MDMR) filtration rate can be calculated. Further input parameters are age, race and gender.  \nNote: The MDRD equation is hardly used any more and is replaced by the CKD-EPI equation.  \n[GFR Calculators:](http://www.mdrd.com/)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-egfr-ckd-epi-2021.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-egfr-ckd-epi-2021"
      },
      "name" : "CH LAB-Report Observation Results: eGFR-CKD-EPI(AS) 2021 Creatinin/Cystatin-C based Profile",
      "description" : "Glomerular filtration rate (GFR) is considered the best overall index of kidney function; \nhowever measured GFR is not practical in the routine clinical setting. Estimated glomerular filtration \nrate (eGFR) is a suitable alternative and can be calculated for adults >= 18 years using an equation \nincorporating the patient's age, gender, and measured serum/plasma/blood creatinine only (eGFRcr) (this term) \nor both serum/plasma/blood creatinine and serum/plasma cystatin-C (eGFRcr-cys) [LOINC: 98979-8](https://loinc.org/98979-8/).\nThe serum/plasma/blood creatinine value is based on a measurement procedure that is traceable to the isotope dilution\nmass spectrometry (IDMS) reference measurement procedure for creatinine. The 2021 CKD-EPI equations used for \neGFRcr and eGFRcr-cys do not have a race term as does the older estimating equations that they replace.\n[https://www.nejm.org/doi/pdf/10.1056/NEJMoa2102953](https://www.nejm.org/doi/pdf/10.1056/NEJMoa2102953)\n\nThere is a [corresponding calculator](https://www.kidney.org/professionals/gfr_calculator)\n\nFor children below 18 y there is a [Pediatric GFR Calculator](https://www.kidney.org/professionals/kdoqi/gfr_calculatorPed)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-ery-distribution-width.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-ery-distribution-width"
      },
      "name" : "CH LAB-Report Observation Results: Erythrocyte distribution width by Automated count",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory Erythrocyte Distribuition Width in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-rbc.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-rbc"
      },
      "name" : "CH LAB-Report Observation Results: ErythrocyteCount",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory erythrocyte count.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-hb.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-hb"
      },
      "name" : "CH LAB-Report Observation Results: Hemoglobin",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory hemoglobin.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-ht.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-ht"
      },
      "name" : "CH LAB-Report Observation Results: Hemotocrit",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory hemotocrit in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-laboratory.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-laboratory"
      },
      "name" : "CH LAB-Report Observation Results: Laboratory Report",
      "description" : "This profile constrains the Observation resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-wbc.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-wbc"
      },
      "name" : "CH LAB-Report Observation Results: LeucocyteCount",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory leucocyte count.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-mchc.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-mchc"
      },
      "name" : "CH LAB-Report Observation Results: Mean Corpuscular Hemoglobin Concentration MCHC",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory MCHC in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-mch.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-mch"
      },
      "name" : "CH LAB-Report Observation Results: Mean Corpuscular Hemoglobin MCH",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory MCH in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-mcv.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-mcv"
      },
      "name" : "CH LAB-Report Observation Results: MeanCorpuscularVolume MCV",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory MCV.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ChLab-observation-panel.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ChLab-observation-panel"
      },
      "name" : "CH LAB-Report Observation Results: Panel",
      "description" : "This profile constrains the ChLabObservationResultsLaboratory profile to represent only a panel / battery of laboratory test results for the HL7 Swiss project. The top-level observation contains only further observations-panels and observations-single-tests in the hasMember element. The observation-panels may carry a conclusion in the note element and/or a global interpretation by the producer of the study, in the interpretation element; value[x] and component elements are not allowed and have to be shown in the observation-single-test profile.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-platelets.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-platelets"
      },
      "name" : "CH LAB-Report Observation Results: Platelet Count",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory platelet count.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-platelets-distribution-width.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-platelets-distribution-width"
      },
      "name" : "CH LAB-Report Observation Results: Platelet Distribution Width",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory platelet count.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-results-platelets-mean-volume.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-results-platelets-mean-volume"
      },
      "name" : "CH LAB-Report Observation Results: Platelet Mean Volume",
      "description" : "This profile constrains the ChLabObservationSingleTest profile for the purpose of laboratory platelet mean volume.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-observation-renal-insufficiency-panel.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-observation-renal-insufficiency-panel"
      },
      "name" : "CH LAB-Report Observation Results: Renal Insufficiency Panel",
      "description" : "This panel collects the lab results in relation to renal insufiency.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ChLab-observation-single-test.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ChLab-observation-single-test"
      },
      "name" : "CH LAB-Report Observation Results: Single Test",
      "description" : "This profile constrains the ChLabObservationResultsLaboratory profile to represent single test results for the  HL7 Swiss project. The profile enables only value[x] and component elements, hasMember elemens are not allowed",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-patient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-patient"
      },
      "name" : "CH LAB-Report Patient",
      "description" : "This profile constrains the Patient resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-practitioner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-practitioner"
      },
      "name" : "CH LAB-Report Practitioner",
      "description" : "This profile constrains the Practitioner resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-practitionerrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-practitionerrole"
      },
      "name" : "CH LAB-Report PractitionerRole",
      "description" : "This profile constrains the PractitionerRole resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-report-servicerequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-report-servicerequest"
      },
      "name" : "CH LAB-Report ServiceRequest: Laboratory Order",
      "description" : "This profile constrains the ServiceRequest resource for the purpose of laboratory orders in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-lab-specimen.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-lab-specimen"
      },
      "name" : "CH LAB-Report Specimen",
      "description" : "This profile constrains the Specimen resource for the purpose of laboratory test reports in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-Combur-Test.html"
      }],
      "reference" : {
        "reference" : "Device/Combur-Test"
      },
      "name" : "Combur Urin Test Streifen - Device",
      "description" : "Example of a laboratory Testkit",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-device-test-kit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Substance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Substance-EDTA.html"
      }],
      "reference" : {
        "reference" : "Substance/EDTA"
      },
      "name" : "Dipotassium EDTA (ethylenediaminetetraacetate)",
      "description" : "Specimen Additive Substance EDTA",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-specimen-additive-substance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationRBC.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationRBC"
      },
      "name" : "Erythrocyte Count",
      "description" : "Red blood Cells Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-rbc"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationRDW-SD.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationRDW-SD"
      },
      "name" : "Erythrocyte Distribution Width",
      "description" : "RDW-SD Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-ery-distribution-width"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationRDW-CV.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationRDW-CV"
      },
      "name" : "Erythrocyte Distribution Width Ratio",
      "description" : "RDW-CV Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-ery-distribution-width"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Estimated-GFR.html"
      }],
      "reference" : {
        "reference" : "Observation/Estimated-GFR"
      },
      "name" : "Example of estimated Glomerulum Filtration Rate",
      "description" : "eGFR",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationPanel.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationPanel"
      },
      "name" : "Example of Observation Result Panel",
      "description" : "Contains nested Laboratory observation results",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ChLab-observation-panel"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Result-egfr-cr-ckd-epi-2021.html"
      }],
      "reference" : {
        "reference" : "Observation/Result-egfr-cr-ckd-epi-2021"
      },
      "name" : "Example of Result eGFR-cr CKD-EPI 2021",
      "description" : "eGFR-cr CKD-EPI 2021 based on Creatinin",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr-ckd-epi-2021"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Result-egfr-cr-cys-ckd-epi-2021.html"
      }],
      "reference" : {
        "reference" : "Observation/Result-egfr-cr-cys-ckd-epi-2021"
      },
      "name" : "Example of Result eGFR-cr-cys CKD-EPI 2021",
      "description" : "eGFR-cr-cys CKD-EPI 2021 based on Creatinine and Cystatin C",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr-ckd-epi-2021"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationHt.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationHt"
      },
      "name" : "Hematocrit",
      "description" : "Hematocrit Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-ht"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Hematocrit.html"
      }],
      "reference" : {
        "reference" : "Observation/Hematocrit"
      },
      "name" : "Hematocrit (Single Test)",
      "description" : "Single Laboratory Test Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ChLab-observation-single-test"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationHb.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationHb"
      },
      "name" : "Hemoglobin",
      "description" : "Hemoglobin Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-hb"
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
      "name" : "Hemoglobin (Single Test)",
      "description" : "Single Laboratory Test Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ChLab-observation-single-test"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationWBC.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationWBC"
      },
      "name" : "Leucocyte Count",
      "description" : "White blood Cells Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-wbc"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationMCH.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationMCH"
      },
      "name" : "MCH",
      "description" : "MCH Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-mch"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationMCHC.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationMCHC"
      },
      "name" : "MCHC",
      "description" : "MCHC Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-mchc"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationMCV.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationMCV"
      },
      "name" : "MCV",
      "description" : "MCV Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-mcv"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationCBCPanel.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationCBCPanel"
      },
      "name" : "Observation CBC panel using 'hasMember'",
      "description" : "Example to illustrate ChLabObservationCBCPanel",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-cbc-panel"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationRenalInsufficiencyPanel.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationRenalInsufficiencyPanel"
      },
      "name" : "Observation Results: Renal Insufficiency Panel",
      "description" : "Panel containing Laboratory Results in case of Renal Insufficiency",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-renal-insufficiency-panel"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Observation-eGFR-CKD-EPI-2009-cr.html"
      }],
      "reference" : {
        "reference" : "Observation/Observation-eGFR-CKD-EPI-2009-cr"
      },
      "name" : "Observation-eGFR-CKD-EPI-2009-cr",
      "description" : "Example of an Observation Instance with component.referenceRange",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr-ckd-epi-2009"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Observation-eGFR-CKD-EPI-2009-cr-cys.html"
      }],
      "reference" : {
        "reference" : "Observation/Observation-eGFR-CKD-EPI-2009-cr-cys"
      },
      "name" : "Observation-eGFR-CKD-EPI-2009-cr-cys",
      "description" : "Example of an Observation Instance with component.referenceRange",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr-ckd-epi-2009"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Observation-eGFR-MDRD-female.html"
      }],
      "reference" : {
        "reference" : "Observation/Observation-eGFR-MDRD-female"
      },
      "name" : "Observation-eGFR-MDRD-female",
      "description" : "Example of an Observation Instance with component.referenceRange",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr-mdrd"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Observation-eGFR-MDRD-male.html"
      }],
      "reference" : {
        "reference" : "Observation/Observation-eGFR-MDRD-male"
      },
      "name" : "Observation-eGFR-MDRD-male",
      "description" : "Example of an Observation Instance with component.referenceRange",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-egfr-mdrd"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ExampleObservationPlateletCount.html"
      }],
      "reference" : {
        "reference" : "Observation/ExampleObservationPlateletCount"
      },
      "name" : "Platelet Count",
      "description" : "Platelet Count Result",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-results-platelets"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-Result-CBC.html"
      }],
      "reference" : {
        "reference" : "Observation/Result-CBC"
      },
      "name" : "Result CBC Panel - Blood by Automated count, Results in sliced component",
      "description" : "laboratory result of automated Count of Blood Cells, Sysmex XN RunScreen",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-observation-cbc"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-523fa1b9-f24d-4ae6-aa98-92d7f57b2066.html"
      }],
      "reference" : {
        "reference" : "Device/523fa1b9-f24d-4ae6-aa98-92d7f57b2066"
      },
      "name" : "Roche CARDIAC D-Dimer Testkit",
      "description" : "Example of a laboratory Testkit",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-device-test-kit"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-3b9c6849-cf71-45e9-9d88-31f7879342f0.html"
      }],
      "reference" : {
        "reference" : "Device/3b9c6849-cf71-45e9-9d88-31f7879342f0"
      },
      "name" : "Sysmex XP-300",
      "description" : "Example of a Hematology Analyzer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-lab-report/StructureDefinition/ch-lab-report-device-analyzer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Specimen"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Specimen-Urin.html"
      }],
      "reference" : {
        "reference" : "Specimen/Urin"
      },
      "name" : "Urin",
      "description" : "Specimen EU Laboratory",
      "exampleBoolean" : true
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
        "nameUrl" : "usecases.html",
        "title" : "Usecases",
        "generation" : "markdown",
        "page" : [{
          "nameUrl" : "usecases-en.html",
          "title" : "Use Cases in English",
          "generation" : "markdown"
        },
        {
          "nameUrl" : "usecases-fr.html",
          "title" : "Use Cases in French",
          "generation" : "markdown"
        },
        {
          "nameUrl" : "usecases-ge.html",
          "title" : "Use Cases in German",
          "generation" : "markdown"
        },
        {
          "nameUrl" : "usecases-it.html",
          "title" : "Use Cases in Italian",
          "generation" : "markdown"
        }]
      },
      {
        "nameUrl" : "document.html",
        "title" : "Document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "guidance.html",
        "title" : "Guidance",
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
