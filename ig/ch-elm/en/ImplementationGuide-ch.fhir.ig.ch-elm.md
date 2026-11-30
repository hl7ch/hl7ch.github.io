# Resource CH ELM (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-elm",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-elm/ImplementationGuide/ch.fhir.ig.ch-elm",
  "version" : "1.16.0",
  "name" : "CH_ELM",
  "title" : "CH ELM (R4)",
  "status" : "active",
  "date" : "2026-11-30",
  "publisher" : "Federal Office of Public Health FOPH",
  "contact" : [{
    "name" : "Federal Office of Public Health FOPH",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.bag.admin.ch/bag/en/home/das-bag/kontakt-standort.html"
    }]
  }],
  "description" : "FHIR® Implementation Guide for the Electronic Laboratory Report of the Swiss Federal Office of Public Health",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-elm",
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
    "id" : "ch_fhir_ig_ch_term",
    "uri" : "http://fhir.ch/ig/ch-term/ImplementationGuide/ch.fhir.ig.ch-term",
    "packageId" : "ch.fhir.ig.ch-term",
    "version" : "3.3.x"
  },
  {
    "id" : "ch_fhir_ig_ch_core",
    "uri" : "http://fhir.ch/ig/ch-core/ImplementationGuide/ch.fhir.ig.ch-core",
    "packageId" : "ch.fhir.ig.ch-core",
    "version" : "6.0.0"
  },
  {
    "id" : "ch_fhir_ig_ch_lab_report",
    "uri" : "http://fhir.ch/ig/ch-lab-report/ImplementationGuide/ch.fhir.ig.ch-lab-report",
    "packageId" : "ch.fhir.ig.ch-lab-report",
    "version" : "2.0.0"
  },
  {
    "id" : "ch_fhir_ig_ch_ips",
    "uri" : "http://fhir.ch/ig/ch-ips/ImplementationGuide/ch.fhir.ig.ch-ips",
    "packageId" : "ch.fhir.ig.ch-ips",
    "version" : "2.0.0"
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
    "version" : "2.0.0"
  },
  {
    "id" : "hl7_fhir_uv_xver_r5_r4",
    "uri" : "http://hl7.org/fhir/uv/xver/ImplementationGuide/hl7.fhir.uv.xver-r5.r4",
    "packageId" : "hl7.fhir.uv.xver-r5.r4",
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
      "valueCode" : "hl7.fhir.uv.tools.r4#1.3.0"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "copyrightyear"
      },
      {
        "url" : "value",
        "valueString" : "2023+"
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
        "valueString" : "release"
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
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Bundle/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Composition/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "DiagnosticReport/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "DocumentReference/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Observation/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Organization/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Patient/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Practitioner/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "PractitionerRole/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "ServiceRequest/*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-narrative"
      },
      {
        "url" : "value",
        "valueString" : "Specimen/*"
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
        "valueString" : "urn:oid:2.16.840.1.113883.6.316"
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
        "valueString" : "urn:oid:2.16.756.5.30.1.127.3.10.10"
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
        "valueString" : "urn:oid:2.16.756.5.30.1.129.1.5.1"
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
        "valueString" : "http://fhir.ch/ig/ch-elm/history.html"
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
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1cDoc-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Bundle/1cDoc-NeisseriaGonorrhoeae"
      },
      "name" : "1 Doc - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Document: Laboratory Report (where the 'Lab' is the same as the 'Author')",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-10Doc-Legionella.html"
      }],
      "reference" : {
        "reference" : "Bundle/10Doc-Legionella"
      },
      "name" : "10Doc - Legionella",
      "description" : "Example Document for Legionella",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-11Doc-Malaria.html"
      }],
      "reference" : {
        "reference" : "Bundle/11Doc-Malaria"
      },
      "name" : "11Doc - Malaria",
      "description" : "Example Document for Malaria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-12Doc-Mpox.html"
      }],
      "reference" : {
        "reference" : "Bundle/12Doc-Mpox"
      },
      "name" : "12Doc - Mpox",
      "description" : "Example Document for Mpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-13Doc-Shigella.html"
      }],
      "reference" : {
        "reference" : "Bundle/13Doc-Shigella"
      },
      "name" : "13Doc - Shigella",
      "description" : "Example Document for Shigella",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-14Doc-Neisseriameningitidis-confirmationtest.html"
      }],
      "reference" : {
        "reference" : "Bundle/14Doc-Neisseriameningitidis-confirmationtest"
      },
      "name" : "14Doc - Neisseria meningitidis - confirmation test",
      "description" : "Example Document for a confirmation test of Neisseria meningitidis by secondary lab (reference laboratory)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-14Doc-Neisseriameningitidis-confirmationtest-originalorder.html"
      }],
      "reference" : {
        "reference" : "Bundle/14Doc-Neisseriameningitidis-confirmationtest-originalorder"
      },
      "name" : "14Doc - Neisseria meningitidis - confirmation test with original order",
      "description" : "Example Document for a confirmation test of Neisseria meningitidis by secondary lab (reference laboratory) with original order information",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-15Doc-Measles-Seroconversion.html"
      }],
      "reference" : {
        "reference" : "Bundle/15Doc-Measles-Seroconversion"
      },
      "name" : "15Doc - Measles Seroconversion",
      "description" : "Example Document Measles Seroconversion",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-16Doc-Dengue-Titer.html"
      }],
      "reference" : {
        "reference" : "Bundle/16Doc-Dengue-Titer"
      },
      "name" : "16Doc - Dengue Titer",
      "description" : "Example Document Dengue with high IgG Ab-Titer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-17Doc-Neisseria.html"
      }],
      "reference" : {
        "reference" : "Bundle/17Doc-Neisseria"
      },
      "name" : "17Doc - Neisseria meningitidis – microscopic finding",
      "description" : "Example Document for a microscopic observation of Neisseria meningitidis by primary lab",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-18Doc-C-diphtheriae.html"
      }],
      "reference" : {
        "reference" : "Bundle/18Doc-C-diphtheriae"
      },
      "name" : "18Doc - Corynebacterium diphtheriae",
      "description" : "Example Document for Corynebacterium diphtheriae with specimen specification",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-19Doc-S-pneumoniae.html"
      }],
      "reference" : {
        "reference" : "Bundle/19Doc-S-pneumoniae"
      },
      "name" : "19Doc - Streptococcus pneumoniae",
      "description" : "Example Document for Streptococcus pneumoniae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-1bComp-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Composition/1bComp-NeisseriaGonorrhoeae"
      },
      "name" : "1bComp - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Composition: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1bDoc-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Bundle/1bDoc-NeisseriaGonorrhoeae"
      },
      "name" : "1bDoc - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Document: Laboratory Report (where the 'Lab' is NOT the same as the 'Author' -> Broker Scenario)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DiagnosticReport"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DiagnosticReport-1bDR-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "DiagnosticReport/1bDR-NeisseriaGonorrhoeae"
      },
      "name" : "1bDR - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM DiagnosticReport: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-diagnosticreport"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1bObs-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Observation/1bObs-NeisseriaGonorrhoeae"
      },
      "name" : "1bObs - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Observation Results: Laboratory",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-results-laboratory-microbiolgy-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1bOrg-Broker.html"
      }],
      "reference" : {
        "reference" : "Organization/1bOrg-Broker"
      },
      "name" : "1bOrg - Broker",
      "description" : "Example for a CH ELM Organization: Author",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-author"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1bOrg-Labor.html"
      }],
      "reference" : {
        "reference" : "Organization/1bOrg-Labor"
      },
      "name" : "1bOrg - Labor",
      "description" : "Example for a CH ELM Organization: Lab",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Specimen"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Specimen-1bSpec-Specimen.html"
      }],
      "reference" : {
        "reference" : "Specimen/1bSpec-Specimen"
      },
      "name" : "1bSpec - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Specimen: Laboratory",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-specimen"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-1bSR-Order.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/1bSR-Order"
      },
      "name" : "1bSR - Order",
      "description" : "Example for a CH ELM ServiceRequest: Laboratory Order",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-servicerequest-laboratory-order"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DiagnosticReport"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DiagnosticReport-1cDR-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "DiagnosticReport/1cDR-NeisseriaGonorrhoeae"
      },
      "name" : "1cDR - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM DiagnosticReport: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-diagnosticreport"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-1Comp-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Composition/1Comp-NeisseriaGonorrhoeae"
      },
      "name" : "1Comp - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Composition: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-1cPR-KsAbc.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/1cPR-KsAbc"
      },
      "name" : "1cPR - Giacometti (organization unknown)",
      "description" : "Example for a CH ELM PractitionerRole: Orderer where the organization is not known, only the practitioner",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitionerrole-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-1cSR-Order.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/1cSR-Order"
      },
      "name" : "1cSR - Order",
      "description" : "Example for a CH ELM ServiceRequest: Laboratory Order",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-servicerequest-laboratory-order"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1Doc-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Bundle/1Doc-NeisseriaGonorrhoeae"
      },
      "name" : "1Doc - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Document: Laboratory Report (where the 'Lab' is the same as the 'Author')",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DiagnosticReport"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DiagnosticReport-1DR-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "DiagnosticReport/1DR-NeisseriaGonorrhoeae"
      },
      "name" : "1DR - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM DiagnosticReport: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-diagnosticreport"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1Obs-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "Observation/1Obs-NeisseriaGonorrhoeae"
      },
      "name" : "1Obs - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Observation Results: Laboratory",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-observation-results-laboratory-microbiolgy-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1Org-KsAbc.html"
      }],
      "reference" : {
        "reference" : "Organization/1Org-KsAbc"
      },
      "name" : "1Org - Kantonsspital ABC",
      "description" : "Example for a CH ELM Organization: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1Org-Labor.html"
      }],
      "reference" : {
        "reference" : "Organization/1Org-Labor"
      },
      "name" : "1Org - Labor",
      "description" : "Example for a CH ELM Organization: Lab and Author",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-lab"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-001.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-001"
      },
      "name" : "1Pat - DM",
      "description" : "Example for a CH ELM Patient (only with initials)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-1PR-KsAbc.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/1PR-KsAbc"
      },
      "name" : "1PR - Monika Giacometti @ Kantonsspital ABC",
      "description" : "Example for a CH ELM PractitionerRole: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitionerrole-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1cPract-KsAbc.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1cPract-KsAbc"
      },
      "name" : "1Pract - Giacometti",
      "description" : "Example for a CH ELM Practitioner: Orderer where only the name, plz and city is known",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitioner-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1Pract-KsAbc.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1Pract-KsAbc"
      },
      "name" : "1Pract - Monika Giacometti",
      "description" : "Example for a CH ELM Practitioner: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitioner-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Specimen"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Specimen-1Spec-Specimen.html"
      }],
      "reference" : {
        "reference" : "Specimen/1Spec-Specimen"
      },
      "name" : "1Spec - Neisseria Gonorrhoeae",
      "description" : "Example for a CH ELM Specimen: Laboratory",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-specimen"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-1SR-Order.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/1SR-Order"
      },
      "name" : "1SR - Order",
      "description" : "Example for a CH ELM ServiceRequest: Laboratory Order",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-servicerequest-laboratory-order"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-20Doc-Vibrio-cholerae.html"
      }],
      "reference" : {
        "reference" : "Bundle/20Doc-Vibrio-cholerae"
      },
      "name" : "20Doc - Vibrio cholerae",
      "description" : "Example Document for Vibrio cholerae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-21Doc-HepatiteE.html"
      }],
      "reference" : {
        "reference" : "Bundle/21Doc-HepatiteE"
      },
      "name" : "21Doc - Hepatite E",
      "description" : "Example Document for Hepatite E",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-22Doc-H-influenzae.html"
      }],
      "reference" : {
        "reference" : "Bundle/22Doc-H-influenzae"
      },
      "name" : "22Doc - Haemophilus influenzae",
      "description" : "Example Document for Haemophilus influenzae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-23Doc-F-tularensis.html"
      }],
      "reference" : {
        "reference" : "Bundle/23Doc-F-tularensis"
      },
      "name" : "23Doc - Francisella tularensis with organism specification",
      "description" : "Example Document for Francisella tularensis with organism specification",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-24Doc-Chikungunya.html"
      }],
      "reference" : {
        "reference" : "Bundle/24Doc-Chikungunya"
      },
      "name" : "24Doc - Chikungunya fever",
      "description" : "Example Document for Chikungunya fever",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-25Doc-Tick-borne-encephalitis.html"
      }],
      "reference" : {
        "reference" : "Bundle/25Doc-Tick-borne-encephalitis"
      },
      "name" : "25Doc - Tick-borne encephalitis",
      "description" : "Example Document for Tick-borne encephalitis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-26Doc-HepatiteA.html"
      }],
      "reference" : {
        "reference" : "Bundle/26Doc-HepatiteA"
      },
      "name" : "26Doc - Hepatite A",
      "description" : "Example Document for Hepatite A",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-28Doc-Listeria-monocytogenes.html"
      }],
      "reference" : {
        "reference" : "Bundle/28Doc-Listeria-monocytogenes"
      },
      "name" : "28Doc - Listeria monocytogenes",
      "description" : "Example Document for Listeria monocytogenes",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-29Doc-Rubella.html"
      }],
      "reference" : {
        "reference" : "Bundle/29Doc-Rubella"
      },
      "name" : "29Doc - Rubella",
      "description" : "Example Document for Rubella",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2Doc-ChlamydiaTrachomatis.html"
      }],
      "reference" : {
        "reference" : "Bundle/2Doc-ChlamydiaTrachomatis"
      },
      "name" : "2Doc - Chlamydia Trachomatis",
      "description" : "Example for a CH ELM Document: Laboratory Report (collection material in addition to the leading LOINC code, with references/fullUrls as UUIDs)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2Doc-ChlamydiaTrachomatis-Vct-Deprecated.html"
      }],
      "reference" : {
        "reference" : "Bundle/2Doc-ChlamydiaTrachomatis-Vct-Deprecated"
      },
      "name" : "2Doc - Chlamydia Trachomatis (VCT Deprecated)",
      "description" : "Laboratory Report collection material in addition to the leading LOINC code and Patient with Patient VCT code, note VCT code is deprecated in name.extension, use identifier",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2Doc-ChlamydiaTrachomatis-Vct.html"
      }],
      "reference" : {
        "reference" : "Bundle/2Doc-ChlamydiaTrachomatis-Vct"
      },
      "name" : "2Doc - Chlamydia Trachomatis (VCT)",
      "description" : "Example for a CH ELM Document: Laboratory Report collection material in addition to the leading LOINC code and Patient with Patient VCT code",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-30Doc-Salmonella-enteritidis.html"
      }],
      "reference" : {
        "reference" : "Bundle/30Doc-Salmonella-enteritidis"
      },
      "name" : "30Doc - Salmonella enteritidis",
      "description" : "Example Document for Salmonella enteritidis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-32Doc-Rubella-avidity.html"
      }],
      "reference" : {
        "reference" : "Bundle/32Doc-Rubella-avidity"
      },
      "name" : "32Doc - Rubella avidity",
      "description" : "Example Document for reporting a rubella avidity",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-33Doc-Salmonella-valueString.html"
      }],
      "reference" : {
        "reference" : "Bundle/33Doc-Salmonella-valueString"
      },
      "name" : "33Doc - Salmonella valueString",
      "description" : "Example Document for Salmonella reporting a (new) serotype for which no coding exists",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-34Doc-Brucella.html"
      }],
      "reference" : {
        "reference" : "Bundle/34Doc-Brucella"
      },
      "name" : "34Doc - Brucella",
      "description" : "Example Document for Brucella",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-35Doc-CJD.html"
      }],
      "reference" : {
        "reference" : "Bundle/35Doc-CJD"
      },
      "name" : "35Doc CJD",
      "description" : "Example Document for Creutzfeldt-Jakob disease",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-36Doc-Salmonella-paratyphi.html"
      }],
      "reference" : {
        "reference" : "Bundle/36Doc-Salmonella-paratyphi"
      },
      "name" : "36Doc - Salmonella paratyphi",
      "description" : "Example Document for Salmonella paratyphi",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-37Doc-Zika.html"
      }],
      "reference" : {
        "reference" : "Bundle/37Doc-Zika"
      },
      "name" : "37Doc - Zika",
      "description" : "Example Document for Zika",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-38Doc-Anthrax.html"
      }],
      "reference" : {
        "reference" : "Bundle/38Doc-Anthrax"
      },
      "name" : "38Doc - Anthrax",
      "description" : "Example Document for Bacillus anthracis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-39Doc-Botulims.html"
      }],
      "reference" : {
        "reference" : "Bundle/39Doc-Botulims"
      },
      "name" : "39Doc - Botulism",
      "description" : "Example Document for Clostridium botulinum",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-40Doc-Crimean-Congo.html"
      }],
      "reference" : {
        "reference" : "Bundle/40Doc-Crimean-Congo"
      },
      "name" : "40Doc - Crimean-Congo",
      "description" : "Example Document for Crimean-congo virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-41Doc-Ebola.html"
      }],
      "reference" : {
        "reference" : "Bundle/41Doc-Ebola"
      },
      "name" : "41Doc - Ebola",
      "description" : "Example Document for Ebola virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-42Doc-Lassa.html"
      }],
      "reference" : {
        "reference" : "Bundle/42Doc-Lassa"
      },
      "name" : "42Doc - Lassa",
      "description" : "Example Document for Lassa virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-43Doc-Marburg.html"
      }],
      "reference" : {
        "reference" : "Bundle/43Doc-Marburg"
      },
      "name" : "43Doc - Marburg",
      "description" : "Example Document for Marburg virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-44Doc-Mers-CoV.html"
      }],
      "reference" : {
        "reference" : "Bundle/44Doc-Mers-CoV"
      },
      "name" : "44Doc - MERS-CoV",
      "description" : "Example Document for MERS coronavirus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-45Doc-Sars-CoV.html"
      }],
      "reference" : {
        "reference" : "Bundle/45Doc-Sars-CoV"
      },
      "name" : "45Doc - SARS-CoV",
      "description" : "Example Document for Sars coronavirus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-46Doc-Yersinia-pestis.html"
      }],
      "reference" : {
        "reference" : "Bundle/46Doc-Yersinia-pestis"
      },
      "name" : "46Doc - Yersinia pestis",
      "description" : "Example Document for Yersinia pestis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-47Doc-Variola.html"
      }],
      "reference" : {
        "reference" : "Bundle/47Doc-Variola"
      },
      "name" : "47Doc - Variola",
      "description" : "Example Document for Variola",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-48Doc-Mpox-Clade.html"
      }],
      "reference" : {
        "reference" : "Bundle/48Doc-Mpox-Clade"
      },
      "name" : "48Doc - Mpox Clade",
      "description" : "Example Document for Mpox Clade",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-49Doc-HIV.html"
      }],
      "reference" : {
        "reference" : "Bundle/49Doc-HIV"
      },
      "name" : "49Doc - HIV",
      "description" : "Example Document for HIV",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-4Doc-Campylobacter.html"
      }],
      "reference" : {
        "reference" : "Bundle/4Doc-Campylobacter"
      },
      "name" : "4Doc - Campylobacter coli",
      "description" : "Example for a CH ELM Document: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-51Doc-Gelbfieber.html"
      }],
      "reference" : {
        "reference" : "Bundle/51Doc-Gelbfieber"
      },
      "name" : "51Doc - Gelbfieber",
      "description" : "Example Document for Yellow fever-virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-52Doc-Hantavirus.html"
      }],
      "reference" : {
        "reference" : "Bundle/52Doc-Hantavirus"
      },
      "name" : "52Doc - Hantavirus",
      "description" : "Example Document for Hanta-virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-53Doc-InfluenzaHxNy.html"
      }],
      "reference" : {
        "reference" : "Bundle/53Doc-InfluenzaHxNy"
      },
      "name" : "53Doc - Influenza HxNy",
      "description" : "Example Document for Influenza A virus reporting a specific subtype",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-54Doc-Poliomyelitis.html"
      }],
      "reference" : {
        "reference" : "Bundle/54Doc-Poliomyelitis"
      },
      "name" : "54Doc - Poliomyelitis",
      "description" : "Example Document for Polio",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-55Doc-Tollwut.html"
      }],
      "reference" : {
        "reference" : "Bundle/55Doc-Tollwut"
      },
      "name" : "55Doc - Tollwut",
      "description" : "Example Document for Rabies-virus",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-56Doc-Trichinella-spiralis.html"
      }],
      "reference" : {
        "reference" : "Bundle/56Doc-Trichinella-spiralis"
      },
      "name" : "56Doc - Trichinella spiralis",
      "description" : "Example Document for Trichinella",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-57Doc-West-Nile.html"
      }],
      "reference" : {
        "reference" : "Bundle/57Doc-West-Nile"
      },
      "name" : "57Doc - West Nile",
      "description" : "Example Document for West-Nile-Fever-virus using an organism-specification code",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-58Doc-Coxiella.html"
      }],
      "reference" : {
        "reference" : "Bundle/58Doc-Coxiella"
      },
      "name" : "58Doc - Coxiella",
      "description" : "Example Document for reporting titer ratio",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-59Doc-EHEC.html"
      }],
      "reference" : {
        "reference" : "Bundle/59Doc-EHEC"
      },
      "name" : "59Doc - EHEC",
      "description" : "Example Document for reporting EHEC toxin",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-5Doc-TreponemaPallidum.html"
      }],
      "reference" : {
        "reference" : "Bundle/5Doc-TreponemaPallidum"
      },
      "name" : "5Doc - Treponema pallidum",
      "description" : "Example for a CH ELM Document: Laboratory Report (SNOMED CT as leading code)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-61Doc-Tb-Susceptibility.html"
      }],
      "reference" : {
        "reference" : "Bundle/61Doc-Tb-Susceptibility"
      },
      "name" : "61Doc - Tuberculosis Susceptibility",
      "description" : "Example document for reporting microbial susceptibility panels (antibiograms)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-63Doc-Tb-Genotyping.html"
      }],
      "reference" : {
        "reference" : "Bundle/63Doc-Tb-Genotyping"
      },
      "name" : "63Doc - Tuberculosis Genotyping",
      "description" : "Example document for reporting genotyping analysis (resistance mutation)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-65Doc-Tuberculosis.html"
      }],
      "reference" : {
        "reference" : "Bundle/65Doc-Tuberculosis"
      },
      "name" : "65Doc-Tuberculosis",
      "description" : "Example document for reporting mycobacterium culture",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-66Doc-HivRecency.html"
      }],
      "reference" : {
        "reference" : "Bundle/66Doc-HivRecency"
      },
      "name" : "66Doc - HIV Recency",
      "description" : "Example document for HIV Recency",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-67Doc-Emerging-Pathogen.html"
      }],
      "reference" : {
        "reference" : "Bundle/67Doc-Emerging-Pathogen"
      },
      "name" : "67Doc-Emerging-Pathogen",
      "description" : "Example document for FOPH emerging pathogen reporting",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-68Doc-CPE-Genotyping-Default.html"
      }],
      "reference" : {
        "reference" : "Bundle/68Doc-CPE-Genotyping-Default"
      },
      "name" : "68Doc - CPE Genotyping Default",
      "description" : "Example for a CH ELM Document: CPE Genotyping with leading code, no observation.value, 1 component code",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-69Doc-CPE-Genotyping-TwoComponents.html"
      }],
      "reference" : {
        "reference" : "Bundle/69Doc-CPE-Genotyping-TwoComponents"
      },
      "name" : "69Doc - CPE Genotyping with Observation Value",
      "description" : "Example for a CH ELM Document: CPE Genotyping with leading code, 2 component codes",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-6Doc-Influenza.html"
      }],
      "reference" : {
        "reference" : "Bundle/6Doc-Influenza"
      },
      "name" : "6Doc - Influenza",
      "description" : "Example for a CH ELM Document: Laboratory Report",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-70Doc-CPE-Genotyping-TwoComponentsFreetext.html"
      }],
      "reference" : {
        "reference" : "Bundle/70Doc-CPE-Genotyping-TwoComponentsFreetext"
      },
      "name" : "70Doc - CPE Genotyping Freetext",
      "description" : "Example for a CH ELM Document: CPE Genotyping with leading code, 1 coded component and 1 generic component code with freetext valueString",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-71Doc-RSV.html"
      }],
      "reference" : {
        "reference" : "Bundle/71Doc-RSV"
      },
      "name" : "71Doc-RSV",
      "description" : "Example Document for RSV",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-72Doc-RSV.html"
      }],
      "reference" : {
        "reference" : "Bundle/72Doc-RSV"
      },
      "name" : "72Doc-RSV",
      "description" : "Example Document for RSV with Specimen",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-73Doc-CPE-Genotyping-Enterobacterales.html"
      }],
      "reference" : {
        "reference" : "Bundle/73Doc-CPE-Genotyping-Enterobacterales"
      },
      "name" : "73Doc - CPE Genotyping Enterobacterales",
      "description" : "Example for a CH ELM Document: CPE Genotyping with the leading code 51281000087103, which can also be reported as negative (see 74Doc)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-74Doc-CPE-Negative-Enterobacterales.html"
      }],
      "reference" : {
        "reference" : "Bundle/74Doc-CPE-Negative-Enterobacterales"
      },
      "name" : "74Doc - CPE Negative Enterobacterales",
      "description" : "Example for a CH ELM Document: negative CPE result with the leading code 51281000087103 in a Microbiology studies section",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-7Doc-SARSCoV2.html"
      }],
      "reference" : {
        "reference" : "Bundle/7Doc-SARSCoV2"
      },
      "name" : "7Doc - SARS-CoV-2",
      "description" : "Example for a CH ELM Document: Laboratory Report (document in French, patient with initials)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-8Doc-HepatiteB.html"
      }],
      "reference" : {
        "reference" : "Bundle/8Doc-HepatiteB"
      },
      "name" : "8Doc - HepatiteB",
      "description" : "Document for Hepatite B",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-9Doc-HepatiteC.html"
      }],
      "reference" : {
        "reference" : "Bundle/9Doc-HepatiteC"
      },
      "name" : "9Doc - HepatiteC",
      "description" : "Example Document for Hepatite C",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-3Doc-CPE.html"
      }],
      "reference" : {
        "reference" : "Bundle/3Doc-CPE"
      },
      "name" : "Carbapenemase-producing Enterobacteriaceae",
      "description" : "Example Document for reporting Carbapenemase-producing Enterobacteriaceae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-codeableconcept.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-codeableconcept"
      },
      "name" : "CH ELM CodeableConcept",
      "description" : "This profile represents the constraint applied to the CodeableConcept data type by this IG to use the 'CH ELM CodeableConcept' data type profile.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-coding.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-coding"
      },
      "name" : "CH ELM Coding",
      "description" : "This profile represents the constraints applied to the Coding data type by this IG used in the 'CH ELM Coding' data type profile.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-composition"
      },
      "name" : "CH ELM Composition: Laboratory Report",
      "description" : "This CH ELM base profile constrains the Composition resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-composition-strict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-composition-strict"
      },
      "name" : "CH ELM Composition: Laboratory Report Strict",
      "description" : "This CH ELM Composition profile constrains that the section codes have corresponding observation value codes",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-diagnosticreport.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-diagnosticreport"
      },
      "name" : "CH ELM DiagnosticReport: Laboratory Report",
      "description" : "This CH ELM base profile constrains the DiagnosticReport resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-document"
      },
      "name" : "CH ELM Document: Laboratory Report",
      "description" : "This CH ELM base profile constrains the Bundle resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-document-strict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-document-strict"
      },
      "name" : "CH ELM Document: Laboratory Report (strict)",
      "description" : "CH ELM profile for the Bundle resource with a stricter validation mechanism than the base profile via binding strength reinforcement for the leading code element and checking patient name requirements if possible.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-expecting-organism-specification.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-expecting-organism-specification"
      },
      "name" : "CH ELM Expecting Organism Specification",
      "description" : "This CH ELM value set includes the leading codes for the laboratory test results, which have to be completed by another code for the expecting organism.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-expecting-organism-specification-to-results-completion-vs.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-expecting-organism-specification-to-results-completion-vs"
      },
      "name" : "CH ELM Expecting Organism Specification To Results Completion Vs",
      "description" : "This CH ELM concept map shows which leading codes have to be completed by an additional code to specify the organism. The target code shows the URL of the value set containing the permitted codes for the organism specification.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-expecting-specimen-specification.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-expecting-specimen-specification"
      },
      "name" : "CH ELM Expecting Specimen Specification",
      "description" : "This CH ELM value set includes the leading codes for the laboratory test results, which have to be completed by another code for the expecting specimen.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-expecting-specimen-specification-to-results-completion-vs.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-expecting-specimen-specification-to-results-completion-vs"
      },
      "name" : "CH ELM Expecting Specimen Specification To Results Completion Vs",
      "description" : "This CH ELM concept map shows which leading codes have to be completed by an additional code to specify the specimen. The target code shows the URL of the value set containing the permitted codes for the specimen specification.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-ext-department.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-ext-department"
      },
      "name" : "CH ELM Extension: Department",
      "description" : "This CH ELM extension enables the representation of a department (name) of an organization directly in the resource Organization itself.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-ext-hiv-code.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-ext-hiv-code"
      },
      "name" : "CH ELM Extension: HIV code",
      "description" : "This CH ELM extension enables to provide the HIV Code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-ext-vct-code.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-ext-vct-code"
      },
      "name" : "CH ELM Extension: VCT code",
      "description" : "This CH ELM extension enables to provide the VCT Code. Retired. Use identifier instead (see Guidance)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-foph-business-rules.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-foph-business-rules"
      },
      "name" : "CH ELM FOPH Business Rules",
      "description" : "This CH ELM code system describes specific business rules of the FOPH, which are applied during processing. Please note that the set of rules detailed herein only covers processes explicitly declared by the FOPH. Additional rules, not included in this code system, are applied by the FHIR validation logic, resulting in further codes. For more information about these additional codes, consult the official FHIR documentation and the implementation guideline.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-foph-code-reserve.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-foph-code-reserve"
      },
      "name" : "CH ELM FOPH Code Reserve",
      "description" : "This code system contains proprietary placeholder codes for use in situations of emerging pathogens for which no other code exist.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-foph-patient-name-representation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-foph-patient-name-representation"
      },
      "name" : "CH ELM FOPH Patient Name Representation",
      "description" : "This CH ELM resource defines the codes which identify possible patient name schemas to be used.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-foph-patient-name-representation.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-foph-patient-name-representation"
      },
      "name" : "CH ELM FOPH Patient Name Representation (CodeSystem)",
      "description" : "This CH ELM resource defines the codes which identify possible patient name schemas to be used.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-avidity.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-avidity"
      },
      "name" : "CH ELM Interpretation Codes AVIDITY",
      "description" : "This CH ELM value set includes the code for avidity interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-neg.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-neg"
      },
      "name" : "CH ELM Interpretation Codes NEG",
      "description" : "This CH ELM value set includes the code for neg interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-pos.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-pos"
      },
      "name" : "CH ELM Interpretation Codes Positive",
      "description" : "This CH ELM value set includes the code for positive interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-pos-neg.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-pos-neg"
      },
      "name" : "CH ELM Interpretation Codes Positive and Negative",
      "description" : "This CH ELM value set includes the code for positive and negative interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-res.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-res"
      },
      "name" : "CH ELM Interpretation Codes RES",
      "description" : "This CH ELM value set includes the code for res interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-res-sus.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-res-sus"
      },
      "name" : "CH ELM Interpretation Codes Resistant and Susceptible",
      "description" : "This CH ELM value set includes the code for resistant and susceptible interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-sero.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-sero"
      },
      "name" : "CH ELM Interpretation Codes SERO",
      "description" : "This CH ELM value set includes the code for sero interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-titer.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-titer"
      },
      "name" : "CH ELM Interpretation Codes TITER",
      "description" : "This CH ELM value set includes the code for titer interpretation code(s).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-interpretation-codes-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-interpretation-codes-vs"
      },
      "name" : "CH ELM Interpretation Codes Vs",
      "description" : "This CH ELM value set includes the value set URLs as interpretation codes to map in the concept maps the leading codes.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-interpretation-codes-vs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-interpretation-codes-vs"
      },
      "name" : "CH ELM Interpretation Codes Vs (CodeSystem)",
      "description" : "The codes contained in this code system represent URLs of value sets that can be used as target codes in ConceptMaps. These value sets define the codes that are permitted to indicate the observation interpretation in relation to the leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-lab-study-types.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-lab-study-types"
      },
      "name" : "CH ELM Lab Study Types",
      "description" : "This CH ELM value set includes the codes for the laboratory specialties.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-LaboratoryReport.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/LaboratoryReport"
      },
      "name" : "CH ELM Laboratory Report",
      "description" : "The logical model represents the CH ELM laboratory report as an abstract data model. These data elements are defined by the ordinance of the Federal Office of Public Health (FOPH) and are then mapped to the FHIR document structure. \n\nCardinalities:\n- The cardinalities in the logical model show the so-called 'best case'. This means that if these data are available, they must be submitted to the FOPH.\n- Since in reality the data is not always available, the CH ELM profiles define which elements are required or optional.\n- See also the concept 'Must Support', which is described on the 'Home' page of this implementation guide",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-component-conc.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-component-conc"
      },
      "name" : "CH ELM Observation Component Results: Concentration",
      "description" : "Concentration as Quantity in observation.component result, see also 'Guidance - Laboratory Result'",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-component-cpe-txt.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-component-cpe-txt"
      },
      "name" : "CH ELM Observation Component Results: Text",
      "description" : "Text as observation.component result, if component.code is LP113695-3",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-observation-profile-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-observation-profile-vs"
      },
      "name" : "CH ELM Observation Profile Vs",
      "description" : "This CH ELM value set includes the profile URLs as codes to map in the concept maps the leading codes, which specify how the observation value must be provided.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-observation-profile-vs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-observation-profile-vs"
      },
      "name" : "CH ELM Observation Profile Vs (CodeSystem)",
      "description" : "The codes contained in this code system represent URLs of Profile Observations that can be used as target codes in ConceptMaps. These profiles defines the Observation in relation to the leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory-genotyping.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory-genotyping"
      },
      "name" : "CH ELM Observation Results for Genotyping",
      "description" : "This CH ELM profile constrains the Observation resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory-genotyping-strict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory-genotyping-strict"
      },
      "name" : "CH ELM Observation Results for Genotyping (strict)",
      "description" : "CH ELM profile for the Observation resource with a stricter validation mechanism than the base profile via binding strength reinforcement for the leading code element.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-hiv-recency-strict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-hiv-recency-strict"
      },
      "name" : "CH ELM Observation Results for HIV Recency Testing (strict)",
      "description" : "This CH ELM profile constrains the Observation resource for the purpose of laboratory test reports for hiv recency.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory-susceptibility.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory-susceptibility"
      },
      "name" : "CH ELM Observation Results for Microbial susceptibility tests",
      "description" : "This CH ELM profile constrains the Observation resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory-susceptibility-strict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory-susceptibility-strict"
      },
      "name" : "CH ELM Observation Results for Microbial susceptibility tests (strict)",
      "description" : "CH ELM profile for the Observation resource with a stricter validation mechanism than the base profile via binding strength reinforcement for the leading code element.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory-microbiology.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory-microbiology"
      },
      "name" : "CH ELM Observation Results for Microbiology studies (set)",
      "description" : "This CH ELM profile constrains the Observation resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory-microbiolgy-strict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory-microbiolgy-strict"
      },
      "name" : "CH ELM Observation Results for Microbiology studies (set) strict",
      "description" : "CH ELM profile for the Observation resource with a stricter validation mechanism than the base profile via binding strength reinforcement for the leading code element.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-results-laboratory.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-results-laboratory"
      },
      "name" : "CH ELM Observation Results: Laboratory",
      "description" : "This CH ELM base profile constrains the Observation resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-rto.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-rto"
      },
      "name" : "CH ELM Observation Results: Ratio",
      "description" : "Ratio as observation result, see also 'Guidance - Laboratory Result'",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-observation-txt.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-observation-txt"
      },
      "name" : "CH ELM Observation Results: Text",
      "description" : "Text as observation result, see also 'Guidance - Laboratory Result'",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-organization-author.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-organization-author"
      },
      "name" : "CH ELM Organization: Author",
      "description" : "This CH ELM base profile constrains the Organization resource for the author of the laboratory report.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-organization-lab.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-organization-lab"
      },
      "name" : "CH ELM Organization: Lab",
      "description" : "This CH ELM base profile constrains the Organization resource for the reporting laboratory.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-organization-orderer.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-organization-orderer"
      },
      "name" : "CH ELM Organization: Orderer",
      "description" : "This CH ELM base profile constrains the Organization resource for the orderer.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-patient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-patient"
      },
      "name" : "CH ELM Patient",
      "description" : "This CH ELM base profile constrains the Patient resource for the purpose of laboratory orders and test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ChElmPatientHIV.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ChElmPatientHIV"
      },
      "name" : "CH ELM Patient HIV",
      "description" : "Patient representation for HIV",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ChElmPatientInitials.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ChElmPatientInitials"
      },
      "name" : "CH ELM Patient Initials",
      "description" : "Patient representation via Initials",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ChElmPatientVCT.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ChElmPatientVCT"
      },
      "name" : "CH ELM Patient VCT",
      "description" : "Patient representation via a VCT Code extension or local pid",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-practitioner-orderer.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-practitioner-orderer"
      },
      "name" : "CH ELM Practitioner: Orderer",
      "description" : "This CH ELM base profile constrains the Practitioner resource for the orderer.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-practitionerrole-orderer.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-practitionerrole-orderer"
      },
      "name" : "CH ELM PractitionerRole: Orderer",
      "description" : "This profile constrains the PractitionerRole resource for the orderer: \n- orderer organization and/or practitioner must be present\n- a postalCode and city must be present from organization and/or practitioner",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-quantity-arbu.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-quantity-arbu"
      },
      "name" : "CH ELM Quantity arb'U",
      "description" : "Quantity with unit arb'U and system http://unitsofmeasure.org",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-component-antibiotic-tb.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-component-antibiotic-tb"
      },
      "name" : "CH ELM Results Antibiotic Tb",
      "description" : "The \"ch elm results antibiotic tb\" group provides a curated set of codes representing specific antibiotics. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"ch elm results antibiotic tb\" group should refer to the provided codes to ensure they capture and report antibiotic information correctly and consistently",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-bru-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-bru-org"
      },
      "name" : "CH ELM Results Bru Org",
      "description" : "The \"CH ELM Results Bru Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Bru Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-camp-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-camp-org"
      },
      "name" : "CH ELM Results Camp Org",
      "description" : "The \"CH ELM Results Camp Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Camp Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-chol-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-chol-org"
      },
      "name" : "CH ELM Results Chol Org",
      "description" : "The \"CH ELM Results Chol Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Chol Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-cjd-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-cjd-org"
      },
      "name" : "CH ELM Results Cjd Org",
      "description" : "The \"CH ELM Results Cjd Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Cjd Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-coded-values-laboratory.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-coded-values-laboratory"
      },
      "name" : "CH ELM Results Coded Values Laboratory",
      "description" : "This CH ELM value set includes the codes for the laboratory test results (presence/absence).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-complete-spec.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-complete-spec"
      },
      "name" : "CH ELM Results Complete Spec",
      "description" : "The \"CH ELM Results Complete Spec\" material group provides a curated set of codes representing specific materials. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Complete Spec\" group should refer to the provided codes to ensure they capture and report material information correctly and consistently.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-completion-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-completion-vs"
      },
      "name" : "CH ELM Results Completion Vs",
      "description" : "This CH ELM value set includes the value set URLs as codes to map in the concept maps the leading codes, which must be completed with additional codes.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-results-completion-vs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-results-completion-vs"
      },
      "name" : "CH ELM Results Completion Vs (CodeSystem)",
      "description" : "The codes contained in this code system represent URLs of value sets that can be used as target codes in ConceptMaps. These value sets define the codes that are permitted for specifying the organism or specimen in relation to the leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-component-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-component-vs"
      },
      "name" : "CH ELM Results Component Vs",
      "description" : "This CH ELM value set includes the value set URLs as codes to map in the concept maps the leading codes.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-elm-results-component-vs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-elm-results-component-vs"
      },
      "name" : "CH ELM Results Component Vs (CodeSystem)",
      "description" : "This CH ELM value set includes the value set URLs as codes to map in the concept maps the leading codes.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-diph-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-diph-org"
      },
      "name" : "CH ELM Results Diph Org",
      "description" : "The \"CH ELM Results Diph Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Diph Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-component-gene-cpe.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-component-gene-cpe"
      },
      "name" : "CH ELM Results Gene Cpe",
      "description" : "The \"CH ELM Results Gene Cpe\" group provides a curated set of codes representing specific genotypes. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Gene Cpe\" group should refer to the provided codes to ensure they capture and report antibiotic information correctly and consistently",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-component-gene-tb.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-component-gene-tb"
      },
      "name" : "CH ELM Results Gene Tb",
      "description" : "The \"CH ELM Results Gene Tb\" group provides a curated set of codes representing specific genotypes. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Gene Tb\" group should refer to the provided codes to ensure they capture and report antibiotic information correctly and consistently",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-geni-spec.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-geni-spec"
      },
      "name" : "CH ELM Results Geni Spec",
      "description" : "The \"CH ELM Results Geni Spec\" material group provides a curated set of codes representing specific materials. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Geni Spec\" group should refer to the provided codes to ensure they capture and report material information correctly and consistently.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-geno-to-component-code.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-geno-to-component-code"
      },
      "name" : "CH ELM Results Genotype To Component Code",
      "description" : "This CH ELM concept map shows for each leading code defining genotype testing results its corresponding genotyp-valueset. The target code shows the URL of the value set containing the permitted genotype codes.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-geno-to-component-interpretation-code.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-geno-to-component-interpretation-code"
      },
      "name" : "CH ELM Results Genotyping To Component Interpretation Code",
      "description" : "This CH ELM concept map specifies the ValuesSet for component.code for each leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-geno-to-component-observation-profile.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-geno-to-component-observation-profile"
      },
      "name" : "CH ELM Results Genotyping To Component Obersvation Profile",
      "description" : "This CH ELM concept map specifies the ValuesSet for component.code for each leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-haem-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-haem-org"
      },
      "name" : "CH ELM Results Haem Org",
      "description" : "The \"CH ELM Results Haem Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Haem Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-hanta-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-hanta-org"
      },
      "name" : "CH ELM Results Hanta Org",
      "description" : "The \"CH ELM Results Hanta Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Hanta Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-component-hiv-recency.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-component-hiv-recency"
      },
      "name" : "CH ELM Results HIV Recency",
      "description" : "The \"CH ELM Results HIV Recency\" group provides a curated set codes needed to capture and report HIV recency test results.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-influenza-hxny-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-influenza-hxny-org"
      },
      "name" : "CH ELM Results Influenza Hxny Org",
      "description" : "The \"CH ELM Results Influenza Hxny Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Influenza Hxny Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-laboratory-observation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-laboratory-observation"
      },
      "name" : "CH ELM Results Laboratory Observation",
      "description" : "This CH ELM value set includes the codes for the laboratory test results (organism).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-laboratory-observation-complete.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-laboratory-observation-complete"
      },
      "name" : "CH ELM Results Laboratory Observation Complete",
      "description" : "This CH ELM value set includes the codes for every type of laboratory test results (organism detection, genotyping, susceptibility).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-laboratory-observation-geno.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-laboratory-observation-geno"
      },
      "name" : "CH ELM Results Laboratory Observation Genotyping",
      "description" : "This CH ELM value set includes the codes for the laboratory genotyping test results.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-laboratory-observation-susc.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-laboratory-observation-susc"
      },
      "name" : "CH ELM Results Laboratory Observation Susceptibility",
      "description" : "This CH ELM value set includes the codes for the laboratory Susceptibility test results.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-leg-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-leg-org"
      },
      "name" : "CH ELM Results Leg Org",
      "description" : "The \"CH ELM Results Leg Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Leg Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-lis-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-lis-org"
      },
      "name" : "CH ELM Results Lis Org",
      "description" : "The \"CH ELM Results Lis Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Lis Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-lis-spec.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-lis-spec"
      },
      "name" : "CH ELM Results Lis Spec",
      "description" : "The \"CH ELM Results Lis Spec\" material group provides a curated set of codes representing specific materials. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Lis Spec\" group should refer to the provided codes to ensure they capture and report material information correctly and consistently.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-mal-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-mal-org"
      },
      "name" : "CH ELM Results Mal Org",
      "description" : "The \"CH ELM Results Mal Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Mal Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-maldi-tof-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-maldi-tof-org"
      },
      "name" : "CH ELM Results Maldi-tof Org",
      "description" : "The \"CH ELM Results Maldi-tof Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Maldi-tof Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-mea-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-mea-org"
      },
      "name" : "CH ELM Results Mea Org",
      "description" : "The \"CH ELM Results Mea Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Mea Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-men-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-men-org"
      },
      "name" : "CH ELM Results Men Org",
      "description" : "The \"CH ELM Results Men Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Men Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-mpox-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-mpox-org"
      },
      "name" : "CH ELM Results Mpox Org",
      "description" : "The \"CH ELM Results Mpox Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Mpox Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-pneu-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-pneu-org"
      },
      "name" : "CH ELM Results Pneu Org",
      "description" : "The \"CH ELM Results Pneu Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Pneu Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-sal-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-sal-org"
      },
      "name" : "CH ELM Results Sal Org",
      "description" : "The \"CH ELM Results Sal Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Sal Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-sal-org-complete.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-sal-org-complete"
      },
      "name" : "CH ELM Results Sal Org Complete",
      "description" : "The \"CH ELM Results Sal Org Complete\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Sal Org Complete\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-shi-nent-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-shi-nent-org"
      },
      "name" : "CH ELM Results Shi Nent Org",
      "description" : "The \"CH ELM Results Shi Nent Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Shi Nent Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-shi-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-shi-org"
      },
      "name" : "CH ELM Results Shi Org",
      "description" : "The \"CH ELM Results Shi Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Shi Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-sterile-spec.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-sterile-spec"
      },
      "name" : "CH ELM Results Sterile Spec",
      "description" : "The \"CH ELM Results Sterile Spec\" material group provides a curated set of codes representing specific materials. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Sterile Spec\" group should refer to the provided codes to ensure they capture and report material information correctly and consistently.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-susc-to-component-code.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-susc-to-component-code"
      },
      "name" : "CH ELM Results Susceptibility To Component Code",
      "description" : "This CH ELM concept map shows for each leading code defining susceptibility testing results its corresponding antibiotic-valueset. The target code shows the URL of the value set containing the permitted antibiotic codes.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-susc-to-component-interpretation-code.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-susc-to-component-interpretation-code"
      },
      "name" : "CH ELM Results Susceptibility To Component Interpretation Code",
      "description" : "This CH ELM concept map specifies the ValuesSet for component.code for each leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-susc-to-component-observation-profile.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-susc-to-component-observation-profile"
      },
      "name" : "CH ELM Results Susceptibility To Component Observation Profile",
      "description" : "This CH ELM concept map specifies the ValuesSet for component.code for each leading code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-to-foph-patient-name-representation.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-to-foph-patient-name-representation"
      },
      "name" : "CH ELM Results To FOPH Patient Name Representation",
      "description" : "This CH ELM concept map specifies the required mode of patient representation for each leading code. It determines whether the full name, initials, or a unique code (e.g., for HIV patients) should be used, based on the specific LOINC code associated with the laboratory data. This ensures consistent and appropriate handling of patient identity in accordance with the type of pathogen reported.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-to-interpretation-code.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-to-interpretation-code"
      },
      "name" : "CH ELM Results To Interpretation Code",
      "description" : "This CH ELM concept map specifies the interpretation codes for each leading code. E.g. if positive, positive and negative or resistant-susceptible values are allowed",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-ch-elm-results-to-observation-profile.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/ch-elm-results-to-observation-profile"
      },
      "name" : "CH ELM Results To Observation Profile",
      "description" : "This CH ELM concept map specifies the observation profile for each leading code",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-tub-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-tub-org"
      },
      "name" : "CH ELM Results Tub Org",
      "description" : "The \"CH ELM Results Tub Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Tub Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-tul-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-tul-org"
      },
      "name" : "CH ELM Results Tul Org",
      "description" : "The \"CH ELM Results Tul Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Tul Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-results-virus-cult-org.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-results-virus-cult-org"
      },
      "name" : "CH ELM Results Virus Cult Org",
      "description" : "The \"CH ELM Results Virus Cult Org\" organism group provides a curated set of codes representing specific organisms. Each code within this group has been selected to ensure precise representation and consistency in relation to the primary LOINC codes. Clients utilizing the \"CH ELM Results Virus Cult Org\" group should refer to the provided codes to accurately and uniformly capture and report organism-related information.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-servicerequest-laboratory-order.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-servicerequest-laboratory-order"
      },
      "name" : "CH ELM ServiceRequest: Laboratory Order",
      "description" : "This CH ELM base profile constrains the ServiceRequest resource for the purpose of laboratory orders.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-servicerequest-previous-laboratory-order.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-servicerequest-previous-laboratory-order"
      },
      "name" : "CH ELM ServiceRequest: Previous Laboratory Order",
      "description" : "This CH ELM base profile constrains the ServiceRequest resource for the purpose of the previous laboratory order.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-specimen.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-specimen"
      },
      "name" : "CH ELM Specimen: Laboratory",
      "description" : "This CH ELM base profile constrains the Specimen resource for the purpose of laboratory test reports.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-elm-status.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-elm-status"
      },
      "name" : "CH ELM Status",
      "description" : "This CH ELM value set includes the codes for the laboratory specialities.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-ChlamydiaPatientMissingBirthdate.html"
      }],
      "reference" : {
        "reference" : "Bundle/ChlamydiaPatientMissingBirthdate"
      },
      "name" : "Chlamydia - Patient missing birthdate",
      "description" : "Example document for Chlamydiosis where patient birthdate is missing",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-ChlamydiaPatientMissingNameGiven.html"
      }],
      "reference" : {
        "reference" : "Bundle/ChlamydiaPatientMissingNameGiven"
      },
      "name" : "Chlamydia - Patient missing name.given",
      "description" : "Example document for Chlamydiosis where patient name.given is missing",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-ChlamydiaPatientPartialBirthdate.html"
      }],
      "reference" : {
        "reference" : "Bundle/ChlamydiaPatientPartialBirthdate"
      },
      "name" : "Chlamydia - Patient with partial birthdate",
      "description" : "Example document for Chlamydiosis where patient birthdate is partial (year-month only)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-PublishDocumentReferenceResponse.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/PublishDocumentReferenceResponse"
      },
      "name" : "DocumentReference for  Publish Response",
      "description" : "A profile on the DocumentReference resource for the publication response: \n- must be status current\n- must have an identifier",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-PublishDocumentReference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/PublishDocumentReference"
      },
      "name" : "DocumentReference for sending the report",
      "description" : "A profile on the DocumentReference resource with publication constraints: \n- must be status current\n- must have an identifier\n- uses attachment.url to carry the document as a contained resource\n- validation according to http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-PublishDocumentReferenceStrict.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/PublishDocumentReferenceStrict"
      },
      "name" : "DocumentReference for sending the report with strict validation",
      "description" : "A profile on the DocumentReference resource with publication constraints: \n- must be status current\n- must have an identifier\n- uses attachment.url to carry the document as a contained resource\n- strict validation according to http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UnknownPatientNameBirthDate.html"
      }],
      "reference" : {
        "reference" : "Bundle/UnknownPatientNameBirthDate"
      },
      "name" : "Example Document with unknown patient name and birthdate",
      "description" : "Laboratory Report where patient name and birthdate are unknown",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-ex-findDocumentReferencesResponse.html"
      }],
      "reference" : {
        "reference" : "Bundle/ex-findDocumentReferencesResponse"
      },
      "name" : "Example of a Find Document References Response Message",
      "description" : "Example of a Find Document References Bundle Search Set with a single DocumentReference",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/FindDocumentReferencesResponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-FindDocumentReferencesResponse.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/FindDocumentReferencesResponse"
      },
      "name" : "Find Document References Response message",
      "description" : "A profile on the Find Document References Response message",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CapabilityStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CapabilityStatement-ch-elm-documentrecipient.html"
      }],
      "reference" : {
        "reference" : "CapabilityStatement/ch-elm-documentrecipient"
      },
      "name" : "FOPH CapabilityStatement for receiving laboratory reports",
      "description" : "CapabilityStatement for receiving laboratory reports",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-humanname.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-humanname"
      },
      "name" : "Human Name",
      "description" : "Name with extensions for data-absent-reason",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-elm-idn-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-elm-idn-identifier"
      },
      "name" : "IDN Identifier",
      "description" : "Identifier holding the IDN Liechtenstein. It is a 13-digit number without check digit and without special characters.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "NamingSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "NamingSystem-IDN.html"
      }],
      "reference" : {
        "reference" : "NamingSystem/IDN"
      },
      "name" : "IDN Liechtenstein",
      "description" : "The IDN is a unique identification number generated for each person with health insurance in Liechtenstein. \nFor more details please visit https://www.llv.li/de/privatpersonen/gesundheit-vorsorge-und-pflege/elektronisches-gesundheitsdossier/datenschutzhinweis.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Org-JeanneMoreau.html"
      }],
      "reference" : {
        "reference" : "Organization/Org-JeanneMoreau"
      },
      "name" : "Org - Hôpital régional soleil",
      "description" : "Example for a CH ELM Organization: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Org-PeterHauser.html"
      }],
      "reference" : {
        "reference" : "Organization/Org-PeterHauser"
      },
      "name" : "Org - Praxis Dr. Hauser",
      "description" : "Example for a CH ELM Organization: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Organization-OrdererWithBERUIDB.html"
      }],
      "reference" : {
        "reference" : "Organization/Organization-OrdererWithBERUIDB"
      },
      "name" : "Org: Orderer with BER and UIDB",
      "description" : "Example for a CH ELM Organization: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-organization-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-008.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-008"
      },
      "name" : "Pat - AD",
      "description" : "Example for a CH ELM Patient - initials (Antoine Dupont)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ChElmPatientInitials"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-003.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-003"
      },
      "name" : "Pat - Antoine Dupont",
      "description" : "Example for a CH ELM Patient - full name",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-PartialBirthDate.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-PartialBirthDate"
      },
      "name" : "Pat - Antoine Dupont (partial birthdate)",
      "description" : "Example for a CH ELM Patient - partial birthdate",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-UnknownBirthDate.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-UnknownBirthDate"
      },
      "name" : "Pat - Antoine Dupont (unknown birthdate)",
      "description" : "Example for a CH ELM Patient - unknown birthdate",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-UnknownName.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-UnknownName"
      },
      "name" : "Pat - Antoine Dupont (unknown name)",
      "description" : "Example for a CH ELM Patient - unknown name",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-006.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-006"
      },
      "name" : "Pat - Ernst Karl Tanner",
      "description" : "Example for a CH ELM Patient - full name (and full address)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-005.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-005"
      },
      "name" : "Pat - ET",
      "description" : "Example for a CH ELM Patient - initials",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ChElmPatientInitials"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-004.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-004"
      },
      "name" : "Pat - HIV",
      "description" : "Example for a CH ELM Patient - special case HIV/AIDS",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ChElmPatientHIV"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-007.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-007"
      },
      "name" : "Pat - Lilly Liechtenstein",
      "description" : "Example for a CH ELM Patient - IDN Liechtenstein",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-VCT-Deprecated.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-VCT-Deprecated"
      },
      "name" : "Pat - VCT with extension (deprecated)",
      "description" : "Example for a CH ELM Patient with VCT Code (Deprecated)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ChElmPatientVCT"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-Pat-VCT.html"
      }],
      "reference" : {
        "reference" : "Patient/Pat-VCT"
      },
      "name" : "Pat - VCT with localpid",
      "description" : "Example for a CH ELM Patient with VCT Code",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ChElmPatientVCT"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-PR-JeanneMoreau.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/PR-JeanneMoreau"
      },
      "name" : "PR - Jeanne Moreau @ Hôpital régional soleil",
      "description" : "Example for a CH ELM PractitionerRole: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitionerrole-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-PR-PeterHauser.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/PR-PeterHauser"
      },
      "name" : "PR - Peter Hauser @ Praxis Dr. Hauser",
      "description" : "Example for a CH ELM PractitionerRole: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitionerrole-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-Pract-JeanneMoreau.html"
      }],
      "reference" : {
        "reference" : "Practitioner/Pract-JeanneMoreau"
      },
      "name" : "Pract - Jeanne Moreau",
      "description" : "Example for a CH ELM Practitioner: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitioner-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-Pract-PeterHauser.html"
      }],
      "reference" : {
        "reference" : "Practitioner/Pract-PeterHauser"
      },
      "name" : "Pract - Peter Hauser",
      "description" : "Example for a CH ELM Practitioner: Orderer",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-practitioner-orderer"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-1c-DocumentReferenceStrict.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/1c-DocumentReferenceStrict"
      },
      "name" : "Publish 1cDoc-NeisseriaGonorrhoeae (Strict)",
      "description" : "Reporting Neisseria Gonorhoeae with minimal orderer information (name, plz, city)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Publish-1Doc-NeisseriaGonorrhoeae.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Publish-1Doc-NeisseriaGonorrhoeae"
      },
      "name" : "Publish 1Doc-NeisseriaGonorrhoeae",
      "description" : "Reporting Neisseria Gonorhoeae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-1-DocumentReferenceStrict.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/1-DocumentReferenceStrict"
      },
      "name" : "Publish 1Doc-NeisseriaGonorrhoeae (Strict)",
      "description" : "Reporting Neisseria Gonorhoeae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-2-DocumentReference.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/2-DocumentReference"
      },
      "name" : "Publish 2Doc-ChlamydiaTrachomatis",
      "description" : "Reporting Chlamydia Trachomatis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-2-DocumentReferenceStrict.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/2-DocumentReferenceStrict"
      },
      "name" : "Publish 2Doc-ChlamydiaTrachomatis (Strict)",
      "description" : "Reporting Chlamydia Trachomatis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Publish-2Doc-ChlamydiaTrachomatis-Vct.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Publish-2Doc-ChlamydiaTrachomatis-Vct"
      },
      "name" : "Publish 2Doc-ChlamydiaTrachomatis with Patient VCT Code",
      "description" : "Reporting Chlamydia Trachomatis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-2-DocumentReferenceVctStrict.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/2-DocumentReferenceVctStrict"
      },
      "name" : "Publish 2Doc-ChlamydiaTrachomatis with Patient VCT Code (Strict)",
      "description" : "Reporting Chlamydia Trachomatis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Publish-4Doc-Campylobacter.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Publish-4Doc-Campylobacter"
      },
      "name" : "Publish 4Doc-Campylobacter",
      "description" : "Reporting Campylobacter coli",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Publish-5Doc-TreponemaPallidum.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Publish-5Doc-TreponemaPallidum"
      },
      "name" : "Publish 5Doc-TreponemaPallidum",
      "description" : "Reporting Treponema pallidum",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Publish-6Doc-Influenza.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Publish-6Doc-Influenza"
      },
      "name" : "Publish 6Doc-Influenza",
      "description" : "Reporting Influenza",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Publish-7Doc-SARSCoV2.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Publish-7Doc-SARSCoV2"
      },
      "name" : "Publish 7Doc-SARSCoV2",
      "description" : "Reporting SARSCoV2",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceStrict"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-1-DocumentReferenceResponseCompleted.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/1-DocumentReferenceResponseCompleted"
      },
      "name" : "Publish Response for Neisseria Gonorhoeae completed",
      "description" : "Reporting Neisseria Gonorhoeae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceResponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-1-DocumentReferenceResponseFailed.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/1-DocumentReferenceResponseFailed"
      },
      "name" : "Publish Response for Neisseria Gonorhoeae failed",
      "description" : "Reporting Neisseria Gonorhoeae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceResponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-1-DocumentReferenceResponseInProgress.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/1-DocumentReferenceResponseInProgress"
      },
      "name" : "Publish Response for Neisseria Gonorhoeae in progress",
      "description" : "Reporting Neisseria Gonorhoeae",
      "exampleCanonical" : "http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReferenceResponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-SearchParameter-ch-elm-status.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/SearchParameter-ch-elm-status"
      },
      "name" : "SearchParameter-ch-elm-status",
      "description" : "Status of the processing of the document referenced by the DocumentReference",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-elm-status.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-elm-status"
      },
      "name" : "Status of the processing of the document",
      "description" : "Extension to define the status of the processing of the document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-Test100-Bundle-Kosovo.html"
      }],
      "reference" : {
        "reference" : "Binary/Test100-Bundle-Kosovo"
      },
      "name" : "Test100-Bundle-Kosovo",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test100-Kosovo.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test100-Kosovo"
      },
      "name" : "Test100-Kosovo",
      "description" : "Test100: Verify that XK iso country code is allowed for Kosovo",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-Test101-Bundle-InvalidCountryCode.html"
      }],
      "reference" : {
        "reference" : "Binary/Test101-Bundle-InvalidCountryCode"
      },
      "name" : "Test101-Bundle-InvalidCountryCode",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test101-InvalidCountryCode.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test101-InvalidCountryCode"
      },
      "name" : "Test101-InvalidCountryCode",
      "description" : "Test101: Verify that XX raises an error for invalid country code",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test102-BirthDateFuture.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test102-BirthDateFuture"
      },
      "name" : "Test102-BirthDateFuture",
      "description" : "Test102: Verify that Birthdate in the future raises an error",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-Test102-Bundle-BirthDateFuture.html"
      }],
      "reference" : {
        "reference" : "Binary/Test102-Bundle-BirthDateFuture"
      },
      "name" : "Test102-Bundle-BirthDateFuture",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test92-WarningBerUidGln.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test92-WarningBerUidGln"
      },
      "name" : "Test92 - Warning for Ber Uid and Gln",
      "description" : "Test script to verify if incorrect BerUid Gln are detected with warnings",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-resource-format",
        "valueCode" : "application/fhir+json"
      },
      {
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-Test92-Bundle-WarningBerUidGln.html"
      }],
      "reference" : {
        "reference" : "Binary/Test92-Bundle-WarningBerUidGln"
      },
      "name" : "Test92 Bundle - Bundle provoking warning for Ber Uid and Gln",
      "description" : "Test bundle to verify if incorrect BerUid Gln are detected with warnings",
      "exampleCanonical" : "http://hl7.org/fhir/StructureDefinition/Binary"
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
        "valueUri" : "Binary-Test93-DocumentReference-Error-FullName-Influenca.html"
      }],
      "reference" : {
        "reference" : "Binary/Test93-DocumentReference-Error-FullName-Influenca"
      },
      "name" : "Test93 Bundle - DocumentReference with contained Bundle provoking error for full name for Influenca (must be initials)",
      "description" : "Test DocumentReference with contained Bundle provoking error for full name for Influenca (must be initials)",
      "exampleCanonical" : "http://hl7.org/fhir/StructureDefinition/Binary"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test93-Error-FullName-Influenca.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test93-Error-FullName-Influenca"
      },
      "name" : "Test93 Error if full name is provided by Influenca (should be initials)",
      "description" : "Test script to verify error if full name is provided by Influenca (must be initials)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test94-Ignore-Source-Warning.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test94-Ignore-Source-Warning"
      },
      "name" : "Test94 - If warning is ignored for Binding for path (.+) has no source",
      "description" : "Test script to verify if warning is ignored for Binding for path (.+) has no source",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test95-Ignore-Observation-Interpretation-Codes-Warning.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test95-Ignore-Observation-Interpretation-Codes-Warning"
      },
      "name" : "Test95-Ignore-Observation-Interpretation-Codes-Warning",
      "description" : "Test script to verify that warning None of the codings provided are in the value set 'Observation Interpretation Codes' is ignored",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test96-Ignore-Slice-Patient-Eu-Lab-Information.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test96-Ignore-Slice-Patient-Eu-Lab-Information"
      },
      "name" : "Test96-Ignore-Slice-Patient-Eu-Lab-Information",
      "description" : "Test script to verify that Information This element does not match any known slice defined in the profile http://hl7.eu/fhir/laboratory/StructureDefinition/Patient-eu-lab is ignored",
      "exampleBoolean" : true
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
        "valueUri" : "Binary-Test97-Bundle-CoaxiellaNoRatio.html"
      }],
      "reference" : {
        "reference" : "Binary/Test97-Bundle-CoaxiellaNoRatio"
      },
      "name" : "Test97 Bundle - Coxiella without titer ratio which should raise an error",
      "description" : "Coxiella without titer ratio which should raise an error",
      "exampleCanonical" : "http://hl7.org/fhir/StructureDefinition/Binary"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test97-CoaxiellaNoRatio.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test97-CoaxiellaNoRatio"
      },
      "name" : "Test97-CoaxiellaNoRatio",
      "description" : "Test97: Verify that error for missing ratio is raised",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test98-HivInvalidCode.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test98-HivInvalidCode"
      },
      "name" : "Test98 - Verify that error for invalid hiv code is raised",
      "description" : "Test script to verify if error is raised for an invalid hiv code",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-Test98-Bundle-HivInvalidCode.html"
      }],
      "reference" : {
        "reference" : "Binary/Test98-Bundle-HivInvalidCode"
      },
      "name" : "Test98-Bundle-HivInvalidCode",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-resource-format",
        "valueCode" : "application/fhir+json"
      },
      {
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-Test99-Bundle-CoaxiellaZeroDenominator.html"
      }],
      "reference" : {
        "reference" : "Binary/Test99-Bundle-CoaxiellaZeroDenominator"
      },
      "name" : "Test99 Bundle - Coxiella without zero denominator should raise an error",
      "description" : "Coxiella with zero denomiator should raise an error",
      "exampleCanonical" : "http://hl7.org/fhir/StructureDefinition/Binary"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "TestScript"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "TestScript-Test99-CoaxiellaZeroDenominator.html"
      }],
      "reference" : {
        "reference" : "TestScript/Test99-CoaxiellaZeroDenominator"
      },
      "name" : "Test99-CoaxiellaZeroDenominator",
      "description" : "Test99: Verify that error for denominator not positive is raised",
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
        "nameUrl" : "document.html",
        "title" : "FHIR Document (Bundle)",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "logical.html",
        "title" : "Logical Model",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase.html",
        "title" : "Use Case",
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
        "nameUrl" : "api.html",
        "title" : "API",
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
        "nameUrl" : "businessrules.html",
        "title" : "Business Rules",
        "generation" : "markdown"
      }]
    },
    "parameter" : [{
      "code" : "path-resource",
      "value" : "input/resources"
    },
    {
      "code" : "path-resource",
      "value" : "fsh-generated/resources"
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
      "code" : "path-pages",
      "value" : "template/config"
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
