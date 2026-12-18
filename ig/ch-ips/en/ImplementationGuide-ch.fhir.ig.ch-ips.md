# Resource CH IPS (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-ips",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-ips/ImplementationGuide/ch.fhir.ig.ch-ips",
  "version" : "2.0.1",
  "name" : "CH_IPS",
  "title" : "CH IPS (R4)",
  "status" : "active",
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
  "description" : "The FHIR implementation guide CH IPS is derived from the Swiss Core IG (CH Core) and ensures conformity with the International Patient Summary (IPS).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-ips",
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
    "id" : "hl7_fhir_uv_ips",
    "uri" : "http://hl7.org/fhir/uv/ips/ImplementationGuide/hl7.fhir.uv.ips",
    "packageId" : "hl7.fhir.uv.ips",
    "version" : "2.0.1"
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
        "valueString" : "http://fhir.ch/ig/ch-ips/history.html"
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
        "valueUri" : "StructureDefinition-ch-ips-allergyintolerance.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-allergyintolerance"
      },
      "name" : "CH IPS AllergyIntolerance",
      "description" : "This CH IPS profile for the resource AllergyIntolerance is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-composition"
      },
      "name" : "CH IPS Composition",
      "description" : "This CH IPS profile for the resource Composition is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-condition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-condition"
      },
      "name" : "CH IPS Condition",
      "description" : "This CH IPS profile for the resource Condition is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-document"
      },
      "name" : "CH IPS Document",
      "description" : "This CH IPS profile for the resource Bundle is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-document-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-document-epr"
      },
      "name" : "CH IPS Document EPR",
      "description" : "This CH IPS EPR profile for the resource Bundle is derived from the CH IPS Document profile and additionally ensures Swiss EPR conformity via the CH Core Document EPR profile referenced by the imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-immunization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-immunization"
      },
      "name" : "CH IPS Immunization",
      "description" : "This CH IPS profile for the resource Immunization is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-medication.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-medication"
      },
      "name" : "CH IPS Medication",
      "description" : "This CH IPS profile for the resource Medication is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-medicationrequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-medicationrequest"
      },
      "name" : "CH IPS MedicationRequest",
      "description" : "This CH IPS profile for the resource MedicationRequest is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-medicationstatement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-medicationstatement"
      },
      "name" : "CH IPS MedicationStatement",
      "description" : "This CH IPS profile for the resource MedicationStatement is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-organization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-organization"
      },
      "name" : "CH IPS Organization",
      "description" : "This CH IPS profile for the resource Organization is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-patient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-patient"
      },
      "name" : "CH IPS Patient",
      "description" : "This CH IPS profile for the resource Patient is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-practitioner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-practitioner"
      },
      "name" : "CH IPS Practitioner",
      "description" : "This CH IPS profile for the resource Practitioner is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ips-practitionerrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ips-practitionerrole"
      },
      "name" : "CH IPS PractitionerRole",
      "description" : "This CH IPS profile for the resource PractitionerRole is derived from the corresponding CH Core profile and also ensures IPS conformity via the IPS profile referenced by the so-called imposeProfile extension.",
      "exampleBoolean" : false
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
      "name" : "UC 1.1.: Familien Hausarzt",
      "description" : "Example for CH IPS Practitioner",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedStatCandesartan.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedStatCandesartan"
      },
      "name" : "UC 1.1: Candesartan",
      "description" : "Example for CH IPS MedicationStatement - Dosage 1-0-0-0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-UC1-Composition1.html"
      }],
      "reference" : {
        "reference" : "Composition/UC1-Composition1"
      },
      "name" : "UC 1.1: Composition",
      "description" : "Example for CH IPS Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-CoronaryHeartDisease.html"
      }],
      "reference" : {
        "reference" : "Condition/CoronaryHeartDisease"
      },
      "name" : "UC 1.1: Coronary Heart Disease",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-DiabetesMellitus.html"
      }],
      "reference" : {
        "reference" : "Condition/DiabetesMellitus"
      },
      "name" : "UC 1.1: Diabetes Mellitus",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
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
      "name" : "UC 1.1: Familien Hausarzt @ Hausarzt",
      "description" : "Example for CH IPS PractitionerRole",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"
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
      "name" : "UC 1.1: Hausarzt",
      "description" : "Example for CH IPS Organization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-HighBloodPressure.html"
      }],
      "reference" : {
        "reference" : "Condition/HighBloodPressure"
      },
      "name" : "UC 1.1: High Blood Pressure",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedStatMetformin.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedStatMetformin"
      },
      "name" : "UC 1.1: Metformin",
      "description" : "Example for CH IPS MedicationStatement - Dosage 1-0-1-0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medicationstatement"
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
      "name" : "UC 1.1: Monika Wegmüller",
      "description" : "Example for CH IPS Patient",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-StentPlacement.html"
      }],
      "reference" : {
        "reference" : "Procedure/StentPlacement"
      },
      "name" : "UC 1.1: Stent Placement",
      "description" : "Example for Procedure",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC1-SwissIpsDocument1.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC1-SwissIpsDocument1"
      },
      "name" : "UC 1.1: Swiss IPS Document",
      "description" : "Example for CH IPS Document (required sections (incl. 'empty section') and recommended section) - using absolute URLs for fullUrls/references",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-f27b9345-6ba6-4fd6-83ab-6db6c2acd981.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/f27b9345-6ba6-4fd6-83ab-6db6c2acd981"
      },
      "name" : "UC 1.2: Aspirin",
      "description" : "Example for CH IPS MedicationStatement - Dosage 1-0-0-0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-6f369210-adb1-4f11-893d-9977e34932de.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/6f369210-adb1-4f11-893d-9977e34932de"
      },
      "name" : "UC 1.2: Atorvastatin",
      "description" : "Example for CH IPS MedicationStatement - Dosage 0.5-0-1-0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-07b2e450-a62e-4734-98bf-51462f008e0f.html"
      }],
      "reference" : {
        "reference" : "Observation/07b2e450-a62e-4734-98bf-51462f008e0f"
      },
      "name" : "UC 1.2: Body Height",
      "description" : "Example for Observation (Vital Signs)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-db5ef7b0-e946-4260-a604-128b8887a41b.html"
      }],
      "reference" : {
        "reference" : "Observation/db5ef7b0-e946-4260-a604-128b8887a41b"
      },
      "name" : "UC 1.2: Body Weight",
      "description" : "Example for Observation (Vital Signs)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-e463547f-7414-47cb-b97f-04a81e1ab7d8.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/e463547f-7414-47cb-b97f-04a81e1ab7d8"
      },
      "name" : "UC 1.2: Clopidogrel",
      "description" : "Example for CH IPS MedicationStatement - Dosage 1-0-0-0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-2c67cf62-d712-44c7-aedb-b5582bc707f1.html"
      }],
      "reference" : {
        "reference" : "Condition/2c67cf62-d712-44c7-aedb-b5582bc707f1"
      },
      "name" : "UC 1.2: Coronary Heart Disease",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-506b9fef-be0a-4398-bb7e-7d14c311912f.html"
      }],
      "reference" : {
        "reference" : "Condition/506b9fef-be0a-4398-bb7e-7d14c311912f"
      },
      "name" : "UC 1.2: Diabetes Mellitus",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-19efd704-3461-4120-b3cf-a76ae046e150.html"
      }],
      "reference" : {
        "reference" : "Immunization/19efd704-3461-4120-b3cf-a76ae046e150"
      },
      "name" : "UC 1.2: DiTePe",
      "description" : "Example for CH IPS Immunization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-12d8debe-5e03-465d-83f3-17675be9db4a.html"
      }],
      "reference" : {
        "reference" : "Condition/12d8debe-5e03-465d-83f3-17675be9db4a"
      },
      "name" : "UC 1.2: Heart Attack",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8a79d459-0d2f-460b-87fd-a7de12d49871.html"
      }],
      "reference" : {
        "reference" : "Condition/8a79d459-0d2f-460b-87fd-a7de12d49871"
      },
      "name" : "UC 1.2: High Blood Pressure",
      "description" : "Example for CH IPS Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4d4e3587-42eb-4921-8c87-8bbf89b7eb4b.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4d4e3587-42eb-4921-8c87-8bbf89b7eb4b"
      },
      "name" : "UC 1.2: Martina Meier",
      "description" : "Example for CH IPS Practitioner",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-869a4dd9-3a4a-4838-ad1e-42453d341147.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/869a4dd9-3a4a-4838-ad1e-42453d341147"
      },
      "name" : "UC 1.2: Martina Meier @ Spital",
      "description" : "Example for CH IPS PractitionerRole",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-88ee1ffb-26d0-49a2-95e4-6212261805a6.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/88ee1ffb-26d0-49a2-95e4-6212261805a6"
      },
      "name" : "UC 1.2: Metformin",
      "description" : "Example for CH IPS MedicationStatement - Dosage 1-0-1-0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-8383926c-ece1-4384-94bc-b4250b4cb71b.html"
      }],
      "reference" : {
        "reference" : "Patient/8383926c-ece1-4384-94bc-b4250b4cb71b"
      },
      "name" : "UC 1.2: Monika Wegmüller",
      "description" : "Example for CH IPS Patient",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-27da84cc-526a-4098-afb5-f08c7836d893.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/27da84cc-526a-4098-afb5-f08c7836d893"
      },
      "name" : "UC 1.2: No Known Allergy",
      "description" : "Example for CH IPS AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-allergyintolerance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-a27376ce-fa12-458d-a2dc-f90e63de126b.html"
      }],
      "reference" : {
        "reference" : "Organization/a27376ce-fa12-458d-a2dc-f90e63de126b"
      },
      "name" : "UC 1.2: Spital",
      "description" : "Example for CH IPS Organization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-d646c888-7af0-4439-8aae-9fd490054583.html"
      }],
      "reference" : {
        "reference" : "Procedure/d646c888-7af0-4439-8aae-9fd490054583"
      },
      "name" : "UC 1.2: Stent Placement (26.04.2024)",
      "description" : "Example for Procedure",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-ad3ec07d-1814-4faf-86fd-1a8ebeecb5fe.html"
      }],
      "reference" : {
        "reference" : "Procedure/ad3ec07d-1814-4faf-86fd-1a8ebeecb5fe"
      },
      "name" : "UC 1.2: Stent Placement (27.09.2022)",
      "description" : "Example for Procedure",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-UC1-SwissIpsDocument2.html"
      }],
      "reference" : {
        "reference" : "Bundle/UC1-SwissIpsDocument2"
      },
      "name" : "UC 1.2: Swiss IPS Document - EPR conform",
      "description" : "Example for CH IPS Document (with required, some recommended and some optional sections) - using UUIDs for fullUrls/references",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-document-epr"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-93fe0d81-a547-494e-941c-113506108b76.html"
      }],
      "reference" : {
        "reference" : "Observation/93fe0d81-a547-494e-941c-113506108b76"
      },
      "name" : "UC 1.2: Tobacco Use",
      "description" : "Example for Observation (Tobacco Use)",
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
        "title" : "Document",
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
        "nameUrl" : "usecase-french.html",
        "title" : "Cas d’application",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "narrative-content.html",
        "title" : "Narrative Content",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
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
