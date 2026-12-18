# Resource CH VACD (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-vacd",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-vacd/ImplementationGuide/ch.fhir.ig.ch-vacd",
  "version" : "7.0.0",
  "name" : "CH_VACD",
  "title" : "CH VACD (R4)",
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
    },
    {
      "system" : "email",
      "value" : "tc@hl7.ch",
      "use" : "work"
    }]
  }],
  "description" : "Implementation Guide CH VACD",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-vacd",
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
    "id" : "ch_fhir_ig_ch_core",
    "uri" : "http://fhir.ch/ig/ch-core/ImplementationGuide/ch.fhir.ig.ch-core",
    "packageId" : "ch.fhir.ig.ch-core",
    "version" : "7.0.0"
  },
  {
    "id" : "ch_fhir_ig_ch_ips",
    "uri" : "http://fhir.ch/ig/ch-ips/ImplementationGuide/ch.fhir.ig.ch-ips",
    "packageId" : "ch.fhir.ig.ch-ips",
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
        "valueString" : "urn:oid:0.4.0.127.0.16.1.1.2.1"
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
        "valueString" : "urn:oid:2.51.1.1"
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
        "valueString" : "http://fhir.ch/ig/ch-vacd/history.html"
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
        "valueUri" : "Bundle-1-1-ImmunizationAdministration.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-1-ImmunizationAdministration"
      },
      "name" : "1.1 Immunization Administration",
      "description" : "Example for Bundle Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-3-VaccinationRecord.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-3-VaccinationRecord"
      },
      "name" : "1.3 Vaccination Record",
      "description" : "Example for Bundle Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-4-ImmunizationRecommendationRequest.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-4-ImmunizationRecommendationRequest"
      },
      "name" : "1.4 Immunization Recommendation Request",
      "description" : "Example for Bundle Immunization Recommendation Request",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-recommendation-request-message"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-5-ImmunizationRecommendationResponse.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-5-ImmunizationRecommendationResponse"
      },
      "name" : "1.5 Immunization Recommendation Response",
      "description" : "Example for Bundle Immunization Recommendation Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-recommendation-response-message"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImmunizationRecommendation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImmunizationRecommendation-10-1-ImmunizationRecommendation.html"
      }],
      "reference" : {
        "reference" : "ImmunizationRecommendation/10-1-ImmunizationRecommendation"
      },
      "name" : "10.1 ImmunizationRecommendation",
      "description" : "Example ImmunizationRecommendation",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization-recommendation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImmunizationRecommendation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImmunizationRecommendation-10-2-ImmunizationRecommendation.html"
      }],
      "reference" : {
        "reference" : "ImmunizationRecommendation/10-2-ImmunizationRecommendation"
      },
      "name" : "10.2 ImmunizationRecommendation",
      "description" : "Example ImmunizationRecommendation",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization-recommendation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImmunizationRecommendation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImmunizationRecommendation-10-3-ImmunizationRecommendation.html"
      }],
      "reference" : {
        "reference" : "ImmunizationRecommendation/10-3-ImmunizationRecommendation"
      },
      "name" : "10.3 ImmunizationRecommendation (Recommendation Request/Response)",
      "description" : "Example ImmunizationRecommendation for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization-recommendation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImmunizationRecommendation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImmunizationRecommendation-10-4-ImmunizationRecommendation.html"
      }],
      "reference" : {
        "reference" : "ImmunizationRecommendation/10-4-ImmunizationRecommendation"
      },
      "name" : "10.4 ImmunizationRecommendation (Recommendation Request/Response)",
      "description" : "Example ImmunizationRecommendation for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization-recommendation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-11-1-AllergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/11-1-AllergyIntolerance"
      },
      "name" : "11.1 AllergyIntolerance",
      "description" : "Example AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-11-2-AllergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/11-2-AllergyIntolerance"
      },
      "name" : "11.2 AllergyIntolerance",
      "description" : "Example AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-11-3-AllergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/11-3-AllergyIntolerance"
      },
      "name" : "11.3 AllergyIntolerance (Recommendation Request/Response)",
      "description" : "Example AllergyIntolerance for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-11-4-AllergyIntolerance.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/11-4-AllergyIntolerance"
      },
      "name" : "11.4 AllergyIntolerance (Recommendation Request/Response)",
      "description" : "Example AllergyIntolerance for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-1-1-ImmunizationAdministration-Binary.html"
      }],
      "reference" : {
        "reference" : "Binary/1-1-ImmunizationAdministration-Binary"
      },
      "name" : "13.1 Binary Original Representation (Immunization Certificate)",
      "description" : "Example Binary for original represenation in section immunization certificate.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-1-ImmunizationAdministrationComposition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-1-ImmunizationAdministrationComposition"
      },
      "name" : "2.1 Composition Immunization Administration",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-3-VaccinationRecordComposition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-3-VaccinationRecordComposition"
      },
      "name" : "2.3 Composition Vaccination Record",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MessageHeader"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MessageHeader-2-4-ImmunizationRecommendationRequestMessageHeader.html"
      }],
      "reference" : {
        "reference" : "MessageHeader/2-4-ImmunizationRecommendationRequestMessageHeader"
      },
      "name" : "2.4 Immunization Recommendation Request MessageHeader",
      "description" : "Example for Bundle Immunization Recommendation Request MessageHeader",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-recommendation-request-messageheader"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MessageHeader"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MessageHeader-2-5-ImmunizationRecommendationResponseMessageHeader.html"
      }],
      "reference" : {
        "reference" : "MessageHeader/2-5-ImmunizationRecommendationResponseMessageHeader"
      },
      "name" : "2.4 Immunization Recommendation Response MessageHeader",
      "description" : "Example for Bundle Immunization Recommendation Response MessageHeader",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-recommendation-response-messageheader"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-3-1-Patient.html"
      }],
      "reference" : {
        "reference" : "Patient/3-1-Patient"
      },
      "name" : "3.1 Patient",
      "description" : "Example for Patient for all document except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-3-2-Patient.html"
      }],
      "reference" : {
        "reference" : "Patient/3-2-Patient"
      },
      "name" : "3.2 Patient",
      "description" : "Example for Patient in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4-1-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4-1-Practitioner"
      },
      "name" : "4.1 Practitioner",
      "description" : "Example for Practitioner for all documents except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4-2-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4-2-Practitioner"
      },
      "name" : "4.2 Practitioner",
      "description" : "Example for Practitioner for all documents except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4-3-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4-3-Practitioner"
      },
      "name" : "4.3 Practitioner",
      "description" : "Example for Practitioner for all documents except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4-4-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4-4-Practitioner"
      },
      "name" : "4.4 Practitioner (Recommendation Request/Response)",
      "description" : "Example for Practitioner in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4-5-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4-5-Practitioner"
      },
      "name" : "4.5 Practitioner (Recommendation Request/Response)",
      "description" : "Example for Practitioner in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-4-6-Practitioner.html"
      }],
      "reference" : {
        "reference" : "Practitioner/4-6-Practitioner"
      },
      "name" : "4.6 Practitioner (Recommendation Request/Response)",
      "description" : "Example for Practitioner in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-5-1-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/5-1-Organization"
      },
      "name" : "5.1 Organization",
      "description" : "Example for Organization for all documents except  Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-5-2-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/5-2-Organization"
      },
      "name" : "5.2 Organization",
      "description" : "Example for Organization for all documents except  Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-5-3-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/5-3-Organization"
      },
      "name" : "5.3 Organization",
      "description" : "Example for Organization for all documents except  Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-5-4-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/5-4-Organization"
      },
      "name" : "5.4 Organization (Recommendation Request/Response)",
      "description" : "Example for Organization in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-5-5-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/5-5-Organization"
      },
      "name" : "5.5 Organization (Recommendation Request/Response)",
      "description" : "Example for Organization in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-5-6-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/5-6-Organization"
      },
      "name" : "5.6 Organization (Recommendation Request/Response)",
      "description" : "Example for Organization in Immunization Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-6-1-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/6-1-PractitionerRole"
      },
      "name" : "6.1 Practitioner Role",
      "description" : "Example for Practitioner Role for all documents except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-6-2-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/6-2-PractitionerRole"
      },
      "name" : "6.2 Practitioner Role",
      "description" : "Example for Practitioner Role for all documents except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-6-3-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/6-3-PractitionerRole"
      },
      "name" : "6.3 Practitioner Role",
      "description" : "Example for Practitioner Role for all documents except Recommendation Request/Response",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-6-4-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/6-4-PractitionerRole"
      },
      "name" : "6.4 Practitioner Role (Recommendation Request/Response)",
      "description" : "Example for Practitioner Role in Immunization Recommendation Request",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-6-5-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/6-5-PractitionerRole"
      },
      "name" : "6.5 Practitioner Role (Recommendation Request/Response)",
      "description" : "Example for Practitioner Role in Immunization Recommendation Request",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-6-6-PractitionerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/6-6-PractitionerRole"
      },
      "name" : "6.6 Practitioner Role (Recommendation Request/Response)",
      "description" : "Example for Practitioner Role in Immunization Recommendation Request",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-1-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-1-Immunization"
      },
      "name" : "7.1 Immunization",
      "description" : "Example for Immunization for all documents except Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-1-Immunization2.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-1-Immunization2"
      },
      "name" : "7.1 Immunization 2",
      "description" : "Example for Immunization with absent reason",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-10-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-10-Immunization"
      },
      "name" : "7.10 Immunization (Recommendation Request/Response)",
      "description" : "Example for Immunization for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-11-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-11-Immunization"
      },
      "name" : "7.11 Immunization (Recommendation Request/Response)",
      "description" : "Example for Immunization for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-12-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-12-Immunization"
      },
      "name" : "7.12 Immunization",
      "description" : "Example for Immunization for occurrenceString",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-2-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-2-Immunization"
      },
      "name" : "7.2 Immunization",
      "description" : "Example for Immunization for all documents except Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-3-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-3-Immunization"
      },
      "name" : "7.3 Immunization",
      "description" : "Example for Immunization for all documents except Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-4-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-4-Immunization"
      },
      "name" : "7.4 Immunization",
      "description" : "Example for Immunization for all documents except Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-5-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-5-Immunization"
      },
      "name" : "7.5 Immunization",
      "description" : "Example for Immunization for all documents except Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-6-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-6-Immunization"
      },
      "name" : "7.6 Immunization",
      "description" : "Example for Immunization for all documents except Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-7-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-7-Immunization"
      },
      "name" : "7.7 Immunization (Recommendation Request/Response)",
      "description" : "Example for Immunization for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-8-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-8-Immunization"
      },
      "name" : "7.8 Immunization (Recommendation Request/Response)",
      "description" : "Example for Immunization for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-7-9-Immunization.html"
      }],
      "reference" : {
        "reference" : "Immunization/7-9-Immunization"
      },
      "name" : "7.9 Immunization (Recommendation Request/Response)",
      "description" : "Example for Immunization for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-10-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-10-Condition"
      },
      "name" : "8.10 Condition (TravelInformation)",
      "description" : "Example Condition for travel information",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-information"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-8-10-Condition-Travel-Location.html"
      }],
      "reference" : {
        "reference" : "Location/8-10-Condition-Travel-Location"
      },
      "name" : "8.10 Travel Location (TravelInformation)",
      "description" : "Example for travel location",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-location"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-2-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-2-Condition"
      },
      "name" : "8.2 Condition (Medical Problems)",
      "description" : "Example Condition for medical problems",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-3-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-3-Condition"
      },
      "name" : "8.3 Condition (Medical Problems)",
      "description" : "Example Condition for medical problems",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-4-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-4-Condition"
      },
      "name" : "8.4 Condition (Past Illnesses)",
      "description" : "Example Condition for past illnesses",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-6-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-6-Condition"
      },
      "name" : "8.6 Condition (Medical Problems for Recommendation Request/Response)",
      "description" : "Example Condition for medical problems for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-7-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-7-Condition"
      },
      "name" : "8.7 Condition (Medical Problems for Recommendation Request/Response)",
      "description" : "Example Condition for medical problems for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-8-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-8-Condition"
      },
      "name" : "8.8 Condition (Past Illnesses for Recommendation Request/Response)",
      "description" : "Example Condition for past illnesses for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-8-9-Condition.html"
      }],
      "reference" : {
        "reference" : "Condition/8-9-Condition"
      },
      "name" : "8.9 Condition (Past Illnesses)",
      "description" : "Example Condition for past illnesses",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-9-1-Observation.html"
      }],
      "reference" : {
        "reference" : "Observation/9-1-Observation"
      },
      "name" : "9.1 Observation (Labor and Serology)",
      "description" : "Example Observation for labor and serology",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-laboratory-serology"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-9-2-Observation.html"
      }],
      "reference" : {
        "reference" : "Observation/9-2-Observation"
      },
      "name" : "9.2 Observation (Labor and Serology for Recommendation Request/Response)",
      "description" : "Example Observation for labor and serology for Recommendation Request/Response",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-laboratory-serology"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-B-D1-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/B-D1-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition B-D1-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-B-D2-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/B-D2-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition B-D2-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-B-D3-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/B-D3-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition B-D3-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-B-D4-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/B-D4-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition B-D4-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-B-D5-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/B-D5-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition B-D5-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-B-D6-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/B-D6-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition B-D6-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D3-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D3-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition C-D3-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D6-P-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D6-P-C1-Composition"
      },
      "name" : "Administration Document Composition C-D6-P-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D7-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D7-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition C-D7-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D1-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D1-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition D-D1-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D2-HCP2-C2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D2-HCP2-C2-Composition"
      },
      "name" : "Administration Document Composition D-D2-HCP2-C2",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D3-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D3-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition D-D3-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D4-HCP2-C2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D4-HCP2-C2-Composition"
      },
      "name" : "Administration Document Composition D-D4-HCP2-C2",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D5-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D5-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition D-D5-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D6-HCP2-C2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D6-HCP2-C2-Composition"
      },
      "name" : "Administration Document Composition D-D6-HCP2-C2",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-D-D7-HCP3-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/D-D7-HCP3-C1-Composition"
      },
      "name" : "Administration Document Composition D-D7-HCP3-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-E-D1-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/E-D1-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition E-D1-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-E-D2-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/E-D2-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition E-D2-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-F-D5-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/F-D5-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition F-D5-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-F-D6-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/F-D6-HCP1-C1-Composition"
      },
      "name" : "Administration Document Composition F-D6-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA01-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA01-Composition"
      },
      "name" : "Aggregated Document Composition RDA01",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA01-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA01-Composition-b"
      },
      "name" : "Aggregated Document Composition RDA01b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA02-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA02-Composition"
      },
      "name" : "Aggregated Document Composition RDA02",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA02-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA02-Composition-b"
      },
      "name" : "Aggregated Document Composition RDA02b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA03-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA03-Composition"
      },
      "name" : "Aggregated Document Composition RDA03",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA03-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA03-Composition-b"
      },
      "name" : "Aggregated Document Composition RDA03b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA04-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA04-Composition"
      },
      "name" : "Aggregated Document Composition RDA04",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDA04-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDA04-Composition-b"
      },
      "name" : "Aggregated Document Composition RDA04b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB01-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB01-Composition"
      },
      "name" : "Aggregated Document Composition RDB01",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB01-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB01-Composition-b"
      },
      "name" : "Aggregated Document Composition RDB01b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB02-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB02-Composition"
      },
      "name" : "Aggregated Document Composition RDB02",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB02-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB02-Composition-b"
      },
      "name" : "Aggregated Document Composition RDB02b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB03-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB03-Composition"
      },
      "name" : "Aggregated Document Composition RDB03",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB03-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB03-Composition-b"
      },
      "name" : "Aggregated Document Composition RDB03b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB04-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB04-Composition"
      },
      "name" : "Aggregated Document Composition RDB04",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB04-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB04-Composition-b"
      },
      "name" : "Aggregated Document Composition RDB04b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB05-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB05-Composition"
      },
      "name" : "Aggregated Document Composition RDB05",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDB05-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDB05-Composition-b"
      },
      "name" : "Aggregated Document Composition RDB05b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC01-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC01-Composition"
      },
      "name" : "Aggregated Document Composition RDC01",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC01-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC01-Composition-b"
      },
      "name" : "Aggregated Document Composition RDC01b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC02-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC02-Composition"
      },
      "name" : "Aggregated Document Composition RDC02",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC02-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC02-Composition-b"
      },
      "name" : "Aggregated Document Composition RDC02b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC03-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC03-Composition"
      },
      "name" : "Aggregated Document Composition RDC03",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC03-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC03-Composition-b"
      },
      "name" : "Aggregated Document Composition RDC03b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC04-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC04-Composition"
      },
      "name" : "Aggregated Document Composition RDC04",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC04-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC04-Composition-b"
      },
      "name" : "Aggregated Document Composition RDC04b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC05-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC05-Composition"
      },
      "name" : "Aggregated Document Composition RDC05",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDC05-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDC05-Composition-b"
      },
      "name" : "Aggregated Document Composition RDC05b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDD01-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDD01-Composition"
      },
      "name" : "Aggregated Document Composition RDD01",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDD01-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDD01-Composition-b"
      },
      "name" : "Aggregated Document Composition RDD01b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDD02-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDD02-Composition"
      },
      "name" : "Aggregated Document Composition RDD02",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDD02-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDD02-Composition-b"
      },
      "name" : "Aggregated Document Composition RDD02b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDD03-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDD03-Composition"
      },
      "name" : "Aggregated Document Composition RDD03",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDD03-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDD03-Composition-b"
      },
      "name" : "Aggregated Document Composition RDD03b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDE01-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDE01-Composition"
      },
      "name" : "Aggregated Document Composition RDE01",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDE01-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDE01-Composition-b"
      },
      "name" : "Aggregated Document Composition RDE01b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDF01-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDF01-Composition"
      },
      "name" : "Aggregated Document Composition RDF01",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDF01-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDF01-Composition-b"
      },
      "name" : "Aggregated Document Composition RDF01b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDF02-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDF02-Composition"
      },
      "name" : "Aggregated Document Composition RDF02",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDF02-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDF02-Composition-b"
      },
      "name" : "Aggregated Document Composition RDF02b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDF03-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/RDF03-Composition"
      },
      "name" : "Aggregated Document Composition RDF03",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-RDF03-Composition-b.html"
      }],
      "reference" : {
        "reference" : "Composition/RDF03-Composition-b"
      },
      "name" : "Aggregated Document Composition RDF03b",
      "description" : "Example for Composition Vaccination Record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-immunization-allergyintolerances-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-immunization-allergyintolerances-vs"
      },
      "name" : "Allergies and Intolerance values for Immunization",
      "description" : "The allergies and adverse reactions which have an influence on the immunization recommendations.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-basic-immunization-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-basic-immunization-vs"
      },
      "name" : "Basic Immunization Codes",
      "description" : "The codes for declaring basic immunization.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-vacd-basic-immunization-cs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-vacd-basic-immunization-cs"
      },
      "name" : "Basic Immunization codes",
      "description" : "Clinical Decision Support Event",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-vacd-clinical-decision-support-event-cs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-vacd-clinical-decision-support-event-cs"
      },
      "name" : "CDS Event",
      "description" : "Clinical Decision Support Event",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-CDSS-Organization.html"
      }],
      "reference" : {
        "reference" : "Organization/CDSS-Organization"
      },
      "name" : "CDSS Organization",
      "description" : "Example for Organization for CDS Service",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-allergyintolerances.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-allergyintolerances"
      },
      "name" : "CH VACD AllergyIntolerance",
      "description" : "Definition of the AllergyIntolerance part for vaccination record documents.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-basic-immunization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-basic-immunization"
      },
      "name" : "CH VACD Basic Immunization",
      "description" : "Condition to declare Basic Immunization done by one single condition for the declared vaccinations according to the ValueSet [Basic Immunization Codes](ValueSet-ch-vacd-basic-immunization-vs.html).  \nThis is for cases the patient does not have a vaccination certificate to declare, but knows that it is done.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource:abstract"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-condition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-condition"
      },
      "name" : "CH VACD Condition Profile",
      "description" : "Generic definition (abstract profile) of the condition for all documents except recommendation request or response.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-ext-immunization-medication-reference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-ext-immunization-medication-reference"
      },
      "name" : "CH VACD Extension Immunization Medication Reference",
      "description" : "Extension to make a reference to the medication for the immunization.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-ext-merging-conflict-entry-reference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-ext-merging-conflict-entry-reference"
      },
      "name" : "CH VACD Extension Merging Conflict Entry Reference",
      "description" : "Extension to make a reference to an entry conflicting with other entries.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-ext-verification-status.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-ext-verification-status"
      },
      "name" : "CH VACD Extension verificationStatus",
      "description" : "Extension to define the verificationStatus on resources not defining this field like Immunization and Observation.  \nWith the verificationStatus, practitioners can express that they verified the data added by a patient or related person.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CapabilityStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CapabilityStatement-ch-vacd-api-capstmt-srv.html"
      }],
      "reference" : {
        "reference" : "CapabilityStatement/ch-vacd-api-capstmt-srv"
      },
      "name" : "CH VACD FHIR API CapabilityStatement for server",
      "description" : "CapabilityStatement for CH VACD API (server).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-immunization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-immunization"
      },
      "name" : "CH VACD Immunization",
      "description" : "Definition of the immunization part for all documents.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-composition-immunization-administration.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-composition-immunization-administration"
      },
      "name" : "CH VACD Immunization Administration Composition",
      "description" : "Definition of the composition for the  immunization administration document.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-document-immunization-administration.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-document-immunization-administration"
      },
      "name" : "CH VACD Immunization Administration Document",
      "description" : "Definition of the bundle for the immunization administration document. This document is allowed to be used in context of the Swiss EPR but can also used in context of data exchange next to the Swiss EPR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-recommendation-request-messageheader.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-recommendation-request-messageheader"
      },
      "name" : "CH VACD Immunization Recommendation Request MessageHeader",
      "description" : "Definition of the MessageHeader for the immunization recommendation request.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-recommendation-response-messageheader.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-recommendation-response-messageheader"
      },
      "name" : "CH VACD Immunization Recommendation Response MessageHeader",
      "description" : "Definition of the MessageHeader for the immunization recommendation response.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-immunization-recommendation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-immunization-recommendation"
      },
      "name" : "CH VACD Immunization Recommendations",
      "description" : "Definition of the immunization recommendation part for all documents.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-laboratory-serology.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-laboratory-serology"
      },
      "name" : "CH VACD Laboratory And Serology",
      "description" : "Definition of the laboratory and serology part for all documents.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-medical-problems.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-medical-problems"
      },
      "name" : "CH VACD Medical Problems",
      "description" : "Definition of the medical problems part for all documents.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-medication-for-immunization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-medication-for-immunization"
      },
      "name" : "CH VACD Medication For Immunization",
      "description" : "Definition of the medication for immunization.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-recommendation-request-message.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-recommendation-request-message"
      },
      "name" : "CH VACD Message Immunization Recommendation Request",
      "description" : "Definition of the bundle for the immunization recommendation request.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-recommendation-response-message.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-recommendation-response-message"
      },
      "name" : "CH VACD Message Immunization Recommendation Response",
      "description" : "Definition of the bundle for the immunization recommendation response.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-pastillnesses.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-pastillnesses"
      },
      "name" : "CH VACD Past Illness",
      "description" : "Definition of the past illness part for all documents.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-quantity.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-quantity"
      },
      "name" : "CH VACD Quantity",
      "description" : "This profile constrains the Quantity data type to use UCUM for units.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-travel-information.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-travel-information"
      },
      "name" : "CH VACD Travel Information",
      "description" : "Travel Information for ImmunizationRecommendation for travel vaccinations.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-travel-code-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-travel-code-vs"
      },
      "name" : "CH VACD Travel Information Code",
      "description" : "The code for travel information code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-travel-location.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-travel-location"
      },
      "name" : "CH VACD Travel Location",
      "description" : "Travel Location for ImmunizationRecommendation for travel vaccinations.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-travel-location-address.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-travel-location-address"
      },
      "name" : "CH VACD Travel Location Address",
      "description" : "Datatype for travel location address",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-document-vaccination-record.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-document-vaccination-record"
      },
      "name" : "CH VACD Vaccination Record Document",
      "description" : "Definition of the bundle for the vaccination record document. This document is allowed to be used in context of the Swiss EPR but can also used in context of data exchange next to the Swiss EPR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-vacd-composition-vaccination-record.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-vacd-composition-vaccination-record"
      },
      "name" : "CH VACD VaccinationRecord Composition",
      "description" : "Definition of the composition for the vaccination record document.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-F-D1-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/F-D1-HCP1-C1-Composition"
      },
      "name" : "Document 1 GFP Gemeinschaft Composition F-D1-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-F-D2-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/F-D2-HCP1-C1-Composition"
      },
      "name" : "Document 1 GFP Gemeinschaft Composition F-D2-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-F-D3-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/F-D3-HCP1-C1-Composition"
      },
      "name" : "Document 1 GFP Gemeinschaft Composition F-D3-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-F-D4-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/F-D4-HCP1-C1-Composition"
      },
      "name" : "Document 1 GFP Gemeinschaft Composition F-D4-HCP1-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-A-D2-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/A-D2-HCP1-C1-Composition"
      },
      "name" : "Document 2 GFP Gemeinschaft Composition",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D2-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D2-HCP1-C1-Composition"
      },
      "name" : "Document 2 HCP1 Community 1 Composition",
      "description" : "Example for Composition Immunization Administration to fix Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-A-D3-HCP2-C2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/A-D3-HCP2-C2-Composition"
      },
      "name" : "Document 3 GFP Gemeinschaft 2 Composition",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-A-D4-HCP2-C2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/A-D4-HCP2-C2-Composition"
      },
      "name" : "Document 4 GFP Gemeinschaft 2 Composition A-D4-HCP2-C2",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D4-HCP2-C2-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D4-HCP2-C2-Composition"
      },
      "name" : "Document 4 GFP Gemeinschaft 2 Composition C-D4-HCP2-C2",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-vacd-entry-conflict-cs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-vacd-entry-conflict-cs"
      },
      "name" : "Entry Conflict Code System",
      "description" : "The entry conflict codesystem",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-entry-conflict-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-entry-conflict-vs"
      },
      "name" : "Entry Conflict Codes",
      "description" : "The codes for declaring document entry conflicts",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-patient-export-operation-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-patient-export-operation-vs"
      },
      "name" : "Export document type",
      "description" : "The codes to be used in export operation to declare which document type has to be composed and exported",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC04-EXPRISK1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC04-EXPRISK1"
      },
      "name" : "Exposition Risk \"Bat researcher or guard\" 1",
      "description" : "Example Condition for expositionrisk \"Bat researcher or guard\"",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC04-EXPRISK2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC04-EXPRISK2"
      },
      "name" : "Exposition Risk \"Bat researcher or guard\" canceling 2",
      "description" : "Example Condition for canceling expositionrisk \"FLEDERMAUSFORSCHER_UND_SCHUETZER'\"",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC04-EXPRISK3.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC04-EXPRISK3"
      },
      "name" : "Exposition Risk \"Bat researcher or guard\" canceling 3",
      "description" : "Example Condition for canceling expositionrisk \"Bat researcher or guard\"",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD03-EXPRISK1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD03-EXPRISK1"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) 1",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD03-EXPRISK1-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD03-EXPRISK1-2"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) 1-2",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD03-EXPRISK2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD03-EXPRISK2"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) 2",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD03-EXPRISK2-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD03-EXPRISK2-2"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) 2-2",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD03-EXPRISK3.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD03-EXPRISK3"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) 3",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD03-EXPRISK3-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD03-EXPRISK3-2"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) 3-2",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCB03-EXPRISK1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCB03-EXPRISK1"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) TCB03 1",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCB03-EXPRISK1-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCB03-EXPRISK1-2"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) TCB03 1-2",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC03-EXPRISK1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC03-EXPRISK1"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) TCC03 1",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD02-EXPRISK1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD02-EXPRISK1"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) TCD02 1",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD02-EXPRISK1-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD02-EXPRISK1-2"
      },
      "name" : "Exposition Risk Worker in Healthcare (Condition) TCD02 1-2",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "OperationDefinition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "OperationDefinition-ch-vacd-patient-export-operation.html"
      }],
      "reference" : {
        "reference" : "OperationDefinition/ch-vacd-patient-export-operation"
      },
      "name" : "Generate export document",
      "description" : "Generate export document according to the selected export type",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-A-D6-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/A-D6-HCP1-C1-Composition"
      },
      "name" : "GFP Document 6 Stammgemeinschaft Composition",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-TCB04-LABRES1.html"
      }],
      "reference" : {
        "reference" : "Observation/TCB04-LABRES1"
      },
      "name" : "Laboratory And Serology Labresult",
      "description" : "Example Observation for Hepatitis B virus surface Ab",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-laboratory-serology"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-laboratory-serology-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-laboratory-serology-vs"
      },
      "name" : "Laboratory Serology for Immunization",
      "description" : "Laboratory Serology for immunization",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-TC-ORG-GSK.html"
      }],
      "reference" : {
        "reference" : "Organization/TC-ORG-GSK"
      },
      "name" : "Manufacturer GlaxoSmithKline AG",
      "description" : "Manufacturer GlaxoSmithKline AG",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-TC-ORG-PFIZER.html"
      }],
      "reference" : {
        "reference" : "Organization/TC-ORG-PFIZER"
      },
      "name" : "Manufacturer Pfizer AG",
      "description" : "Manufacturer Pfizer AG",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCB05-EXPRISK2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCB05-EXPRISK2"
      },
      "name" : "Medical Risk Pregnancy (Condition)",
      "description" : "Example Condition for expositionrisk Worker in Healthcare",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-TC-ORG-MSD.html"
      }],
      "reference" : {
        "reference" : "Organization/TC-ORG-MSD"
      },
      "name" : "MSD Merck Sharp & Dohme AG",
      "description" : "MSD Merck Sharp & Dohme AG",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Binary"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Binary-originalRepresentation1.html"
      }],
      "reference" : {
        "reference" : "Binary/originalRepresentation1"
      },
      "name" : "Original Representation (Immunization Certificate)",
      "description" : "Example Binary for original represenation in section immunization certificate.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-A-D1-P-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/A-D1-P-C1-Composition"
      },
      "name" : "Patient Document 1 Stammgemeinschaft Composition A-D1-P-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D1-P-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D1-P-C1-Composition"
      },
      "name" : "Patient Document 1 Stammgemeinschaft Composition C-D1-P-C1",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-A-D5-P-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/A-D5-P-C1-Composition"
      },
      "name" : "Patient Document 5 Stammgemeinschaft Composition",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-vacd-exposure-risks-cs.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-vacd-exposure-risks-cs"
      },
      "name" : "Swiss Exposure Risks Codesystem",
      "description" : "Exposure risks codes available in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-risks-medical-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-risks-medical-vs"
      },
      "name" : "Swiss Medical Risks For Immunizations",
      "description" : "The medical risks used in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-risks-occupation-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-risks-occupation-vs"
      },
      "name" : "Swiss Occupation Risks For Immunizations",
      "description" : "The occupation exposition risks used in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-risks-preillness-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-risks-preillness-vs"
      },
      "name" : "Swiss Preillness Risks For Immunizations",
      "description" : "The preillness risks used in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-risks-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-risks-vs"
      },
      "name" : "Swiss Risks For Immunizations",
      "description" : "The medical and exposition risks used in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-risks-social-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-risks-social-vs"
      },
      "name" : "Swiss Social Risks For Immunizations",
      "description" : "The social exposition risks used in Switzerland.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-TC-Device-Aggregator.html"
      }],
      "reference" : {
        "reference" : "Device/TC-Device-Aggregator"
      },
      "name" : "TC Device Aggregator",
      "description" : "A Device example representing am aggregation service",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-TC-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Practitioner/TC-HCP1-C1"
      },
      "name" : "TC HCP1 C1",
      "description" : "Testcase practitioner HCP1 of C1",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-TC-HCP1-ORG1-ROLE-author.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
      },
      "name" : "TC HCP1 ORG1 Role Author in C1",
      "description" : "Testcase practitionerole HCP1 ORG1 as author",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-TC-HCP1-ORG1-ROLE-performer.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-performer"
      },
      "name" : "TC HCP1 ORG1 Role Performer",
      "description" : "Testcase practitionerole HCP1 ORG1 as performer in C1",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-TC-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Practitioner/TC-HCP2-C2"
      },
      "name" : "TC HCP2 G2",
      "description" : "Testcase practitione HCP2 of C2",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-TC-HCP2-ORG2-ROLE-author.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/TC-HCP2-ORG2-ROLE-author"
      },
      "name" : "TC HCP2 G2 ORG2 Role Author",
      "description" : "Testcase practitionerole HCP2 ORG2 as author in G2",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-TC-HCP2-ORG2-ROLE-performer.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/TC-HCP2-ORG2-ROLE-performer"
      },
      "name" : "TC HCP2 ORG2 Role Performer",
      "description" : "Testcase practitionerole HCP2 ORG2 as performer",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-TC-HCP3-C1.html"
      }],
      "reference" : {
        "reference" : "Practitioner/TC-HCP3-C1"
      },
      "name" : "TC HCP3 C1",
      "description" : "Testcase practitioner HCP3 of C1",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-TC-HCP3-ORG1-ROLE-author.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/TC-HCP3-ORG1-ROLE-author"
      },
      "name" : "TC HCP3 ORG1 Role Author in C1",
      "description" : "Testcase practitionerole HCP3 ORG1 as author",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-TC-HCP3-ORG1-ROLE-performer.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/TC-HCP3-ORG1-ROLE-performer"
      },
      "name" : "TC HCP3 ORG1 Role Performer",
      "description" : "Testcase practitionerole HCP3 ORG1 as performer in C1",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-TC-ORG3.html"
      }],
      "reference" : {
        "reference" : "Organization/TC-ORG3"
      },
      "name" : "TC Labor Organization",
      "description" : "Testcase labor organization for lab results",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TC-IMMUN-MEDIC-BOOSTRIX.html"
      }],
      "reference" : {
        "reference" : "Medication/TC-IMMUN-MEDIC-BOOSTRIX"
      },
      "name" : "TC Medication for Immunization (Boostrix)",
      "description" : "Testcase  example of medication for immunization extension Boostrix",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TC-IMMUN-MEDIC-GARDASIL9.html"
      }],
      "reference" : {
        "reference" : "Medication/TC-IMMUN-MEDIC-GARDASIL9"
      },
      "name" : "TC Medication for Immunization (Gardasil) against HPV",
      "description" : "Testcase  example of medication for immunization extension Gardasil® 9",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TC-IMMUN-MEDIC-PRIORIX.html"
      }],
      "reference" : {
        "reference" : "Medication/TC-IMMUN-MEDIC-PRIORIX"
      },
      "name" : "TC Medication for Immunization (Priorix) against MMR",
      "description" : "Testcase  example of medication for immunization extension Priorix",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-TC-ORG1.html"
      }],
      "reference" : {
        "reference" : "Organization/TC-ORG1"
      },
      "name" : "TC Organization 1",
      "description" : "Testcase organization of HCP1",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-TC-ORG2.html"
      }],
      "reference" : {
        "reference" : "Organization/TC-ORG2"
      },
      "name" : "TC Organization 2",
      "description" : "Testcase organization of HCP2 in C2",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-TC-patient.html"
      }],
      "reference" : {
        "reference" : "Patient/TC-patient"
      },
      "name" : "TC patient 1",
      "description" : "Testcase: Example of patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-TC-patient2.html"
      }],
      "reference" : {
        "reference" : "Patient/TC-patient2"
      },
      "name" : "TC patient 2",
      "description" : "Testcase: Example of patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCA02-IMMUN4-HCP2-ORG2-ROLE.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCA02-IMMUN4-HCP2-ORG2-ROLE"
      },
      "name" : "TC02 Immunization by GFP",
      "description" : "Testcase 2 example of immunization from GFP for second dose hepatite A",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCA01-IMMUN2-HCP1-ORG1-ROLE.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCA01-IMMUN2-HCP1-ORG1-ROLE"
      },
      "name" : "TC1 Immunization by HCP1 TCA01",
      "description" : "Testcase 1 example of immunization from HCP1",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCB01-IMMUN1.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCB01-IMMUN1"
      },
      "name" : "TC1 Immunization by HCP1 TCB01 1",
      "description" : "Testcase D01 example of immunization against Central European encephalitis (disorder)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCB01-IMMUN2.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCB01-IMMUN2"
      },
      "name" : "TC1 Immunization by HCP1 TCB01 2",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCB05-IMMUN1.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCB05-IMMUN1"
      },
      "name" : "TC1 Immunization by HCP1 TCB05 1",
      "description" : "Testcase D01 example of immunization against Central European encephalitis (disorder)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCB05-IMMUN2.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCB05-IMMUN2"
      },
      "name" : "TC1 Immunization by HCP1 TCB05 2",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN1.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN1"
      },
      "name" : "TC1 Immunization by HCP1 TCD01 1",
      "description" : "Testcase D01 example of immunization against Central European encephalitis (disorder)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN2.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN2"
      },
      "name" : "TC1 Immunization by HCP1 TCD01 2",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN2-2.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN2-2"
      },
      "name" : "TC1 Immunization by HCP1 TCD01 3",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCE01-IMMUN1-de.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCE01-IMMUN1-de"
      },
      "name" : "TC1 Immunization by HCP1 TCE01 1de",
      "description" : "Testcase D01 example of immunization against Central European encephalitis (disorder)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCE01-IMMUN1-fr.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCE01-IMMUN1-fr"
      },
      "name" : "TC1 Immunization by HCP1 TCE01 1fr",
      "description" : "Testcase D01 example of immunization against Central European encephalitis (disorder)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCE01-IMMUN2-de.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCE01-IMMUN2-de"
      },
      "name" : "TC1 Immunization by HCP1 TCE01 2de",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCE01-IMMUN2-fr.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCE01-IMMUN2-fr"
      },
      "name" : "TC1 Immunization by HCP1 TCE01 2fr",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCA01-IMMUN3-HCP2-ORG2-ROLE.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCA01-IMMUN3-HCP2-ORG2-ROLE"
      },
      "name" : "TC1 Immunization by HCP2 TCA01",
      "description" : "Testcase 1 example of immunization from HCP2",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN3.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN3"
      },
      "name" : "TC1 Immunization by HCP2 TCD01 3",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN3-2.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN3-2"
      },
      "name" : "TC1 Immunization by HCP2 TCD01 3-2",
      "description" : "Testcase D01 example of immunization against Tetanus, Pertussis, Diphtheria",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN4.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN4"
      },
      "name" : "TC1 Immunization by HCP2 TCD01 4",
      "description" : "Testcase D01 example of immunization against MMR",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCD01-IMMUN5.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCD01-IMMUN5"
      },
      "name" : "TC1 Immunization by HCP2 TCD01 5",
      "description" : "Testcase D01 example of immunization against HPV",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCA03-IMMUN5-patient.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCA03-IMMUN5-patient"
      },
      "name" : "TC1 Immunization by Patient TCA03 5",
      "description" : "Testcase 3 example of immunization against Central European encephalitis (disorder) from patient",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCA04-IMMUN5-patient-val-gfp.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCA04-IMMUN5-patient-val-gfp"
      },
      "name" : "TC1 Immunization by Patient TCA04 5",
      "description" : "Testcase 3 example of immunization against Central European encephalitis (disorder) from patient",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TC-IMMUN-MEDIC-HAVRIX1440.html"
      }],
      "reference" : {
        "reference" : "Medication/TC-IMMUN-MEDIC-HAVRIX1440"
      },
      "name" : "TC1 Medication for Immunization by patient 1",
      "description" : "Testcase 1 example of medication for immunization extension",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Medication-TC-IMMUN-MEDIC-FSMEIMMCC.html"
      }],
      "reference" : {
        "reference" : "Medication/TC-IMMUN-MEDIC-FSMEIMMCC"
      },
      "name" : "TC1 Medication for Immunization by patient 2",
      "description" : "Testcase 1 example of medication for immunization extension",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCA01-IMMUN1-patient.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCA01-IMMUN1-patient"
      },
      "name" : "TCA1 Immunization by patient",
      "description" : "Testcase A 1 example of immunization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-TCB01-ALLINTO1.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/TCB01-ALLINTO1"
      },
      "name" : "TCB01 AllergyIntolerance",
      "description" : "Testcase B 1 example of allergyintolerance to typhoid vaccine.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCC02-IMMUN3-HCP1-ORG1-ROLE.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCC02-IMMUN3-HCP1-ORG1-ROLE"
      },
      "name" : "TCC1 Immunization by HCP2 corrected by HCP1 1",
      "description" : "Testcase C 02 example of correction of immunization of HCP2 by HCP1",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCC02-IMMUN4-HCP1-ORG1-ROLE.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCC02-IMMUN4-HCP1-ORG1-ROLE"
      },
      "name" : "TCC1 Immunization by HCP2 corrected by HCP1 2",
      "description" : "Testcase C 02 example of correction of immunization of HCP2 by HCP1",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCC01-IMMUN1-patient.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCC01-IMMUN1-patient"
      },
      "name" : "TCC1 Immunization by patient 1",
      "description" : "Testcase C 1 example of immunization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCC01-IMMUN2-patient.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCC01-IMMUN2-patient"
      },
      "name" : "TCC1 Immunization by patient 2",
      "description" : "Testcase C 1 example of immunization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-TCF02-ALLINTO1.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/TCF02-ALLINTO1"
      },
      "name" : "TCF02 AllergyIntolerance 1",
      "description" : "Testcase F2: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-TCF02-ALLINTO2.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/TCF02-ALLINTO2"
      },
      "name" : "TCF02 AllergyIntolerance 2",
      "description" : "Testcase F 2: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-TCF02-ALLINTO3.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/TCF02-ALLINTO3"
      },
      "name" : "TCF02 AllergyIntolerance 3",
      "description" : "Testcase F 2: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCF01-IMMUN1.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCF01-IMMUN1"
      },
      "name" : "TCF1 Immunization 1",
      "description" : "Testcase F 1 example of immunization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCF01-IMMUN2.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCF01-IMMUN2"
      },
      "name" : "TCF1 Immunization 2",
      "description" : "Testcase F 1 example of immunization with added note",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-TCF01-IMMUN3.html"
      }],
      "reference" : {
        "reference" : "Immunization/TCF01-IMMUN3"
      },
      "name" : "TCF1 Immunization 3",
      "description" : "Testcase F 1 example of immunization with added note",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-TC-Device-Aggregator-Location.html"
      }],
      "reference" : {
        "reference" : "Location/TC-Device-Aggregator-Location"
      },
      "name" : "TC_Device Aggregator Location",
      "description" : "The location of the device.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA01.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA01"
      },
      "name" : "Test Case A 01: Aggregated Dokument (RDA01)",
      "description" : "Test Case A 01: Patient hat drei Impfdokumente in zwei unterschiedlichen Gemeinschaften (eines davon vom Patient selbst erfasst). Dies ist das vom Patienten erstellte Dokument",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA01b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA01b"
      },
      "name" : "Test Case A 01: Aggregated Dokument (RDA01b)",
      "description" : "Test Case A 01: Patient hat drei Impfdokumente in zwei unterschiedlichen Gemeinschaften (eines davon vom Patient selbst erfasst). Dies ist das vom Patienten erstellte Dokument",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-A-D2-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/A-D2-HCP1-C1"
      },
      "name" : "Test Case A 01: GFP Dokument (A_D2_HCP1_C1)",
      "description" : "Test Case A 01: Patient hat drei Impfdokumente in zwei unterschiedlichen Gemeinschaften (eines davon vom Patient selbst erfasst). Dies ist das vom Patienten erstellte Dokument",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-A-D3-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Bundle/A-D3-HCP2-C2"
      },
      "name" : "Test Case A 01: GFP Dokument (A_D3_HCP2_C2)",
      "description" : "Test Case A 01: Patient hat drei Impfdokumente in zwei unterschiedlichen Gemeinschaften (eines davon vom Patient selbst erfasst). Dies ist das vom Patienten erstellte Dokument",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-A-D1-P-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/A-D1-P-C1"
      },
      "name" : "Test Case A 01: Patient Dokument (A-D1-P_C1)",
      "description" : "Test Case A 01: Patient hat drei Impfdokumente in zwei unterschiedlichen Gemeinschaften (eines davon vom Patient selbst erfasst). Dies ist das vom Patienten erstellte Dokument",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA02.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA02"
      },
      "name" : "Test Case A 02: Aggregated Dokument (RDA02)",
      "description" : "Test Case A 02: GFP trägt zweite Dosis einer Impfung (Hepatitis A) ein",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA02b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA02b"
      },
      "name" : "Test Case A 02: Aggregated Dokument (RDA02b)",
      "description" : "Test Case A 02: GFP trägt zweite Dosis einer Impfung (Hepatitis A) ein",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-A-D4-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Bundle/A-D4-HCP2-C2"
      },
      "name" : "Test Case A 02: GFP aus andere Gemeinschaft trägt zweite Dosis einer Impfung (Hepatitis A) ein",
      "description" : "Test Case A 02: GFP trägt zweite Dosis einer Impfung (Hepatitis A) ein.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA03.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA03"
      },
      "name" : "Test Case A 03: Aggregated Dokument (RDA03)",
      "description" : "Test Case A 03:  Patient trägt zweite Dosis einer Impfung (FSME) ein.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA03b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA03b"
      },
      "name" : "Test Case A 03: Aggregated Dokument (RDA03b)",
      "description" : "Test Case A 03:  Patient trägt zweite Dosis einer Impfung (FSME) ein.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-A-D5-P-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/A-D5-P-C1"
      },
      "name" : "Test Case A 03: Patient Dokument 5 (D5_P_C1)",
      "description" : "Test Case A 03: Patient trägt zweite Dosis einer Impfung (FSME) ein",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA04.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA04"
      },
      "name" : "Test Case A 04: Aggregated Dokument (RDA04)",
      "description" : "Test Case A 04: GFP validiert die Impfung (FSME)(Dok6) welche vom Patienten eingetragen wurde (Dok5)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDA04b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDA04b"
      },
      "name" : "Test Case A 04: Aggregated Dokument (RDA04b)",
      "description" : "Test Case A 04: GFP validiert die Impfung (FSME)(Dok6) welche vom Patienten eingetragen wurde (Dok5)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-A-D6-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/A-D6-HCP1-C1"
      },
      "name" : "Test Case A 04: GFP Dokument (A_D6_HCP1_C1)",
      "description" : "Test Case A 04: GFP validiert die Impfung (FSME)(Dok6) welche vom Patienten eingetragen wurde (Dok5)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-B-D2-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/B-D2-HCP1-C1"
      },
      "name" : "Test Case B 01: Document HCP1 with AllergyIntolerance Entry",
      "description" : "Test Case B 01: ImmunizationAdministration document created by HCP1 for Patient with AllergyIntolerance entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-B-D1-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/B-D1-HCP1-C1"
      },
      "name" : "Test Case B 01: Document HCP1 with Immunization Entries",
      "description" : "Test Case B 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB01.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB01"
      },
      "name" : "Test Case B 01: Resulting Document TC B 1 (RDB01)",
      "description" : "Test Case B 01: VaccinationRecord document created as merging result with immunization and allergyintolerance entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB01b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB01b"
      },
      "name" : "Test Case B 01: Resulting Document TC B 1 (RDB01b)",
      "description" : "Test Case B 01: VaccinationRecord document created as merging result with immunization and allergyintolerance entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-B-D3-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/B-D3-HCP1-C1"
      },
      "name" : "Test Case B 02: Document HCP1 with Past Illness Entries",
      "description" : "Test Case B 02: ImmunizationAdministration document created by HCP1 for patient with past illness entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB02.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB02"
      },
      "name" : "Test Case B 02: Resulting Document TC B 2 (RDB02)",
      "description" : "Test Case B 02: VaccinationRecord document created as merging result with immunization and past illness entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB02b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB02b"
      },
      "name" : "Test Case B 02: Resulting Document TC B 2 (RDB02b)",
      "description" : "Test Case B 02: VaccinationRecord document created as merging result with immunization and past illness entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-B-D4-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/B-D4-HCP1-C1"
      },
      "name" : "Test Case B 03: Document HCP1 with Medical Problem Entries",
      "description" : "Test Case B 03: ImmunizationAdministration document created by HCP1 for patient with medical problem entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB03.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB03"
      },
      "name" : "Test Case B 03: Resulting Document TC B 3 (RDB03)",
      "description" : "Test Case B 03: VaccinationRecord document created as merging result with immunization and exposition risk entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB03b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB03b"
      },
      "name" : "Test Case B 03: Resulting Document TC B 3 (RDB03b)",
      "description" : "Test Case B 03: VaccinationRecord document created as merging result with immunization and exposition risk entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-B-D5-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/B-D5-HCP1-C1"
      },
      "name" : "Test Case B 04: Document HCP1 with Laboratory Entries",
      "description" : "Test Case B 04: ImmunizationAdministration document created by HCP1 for patient with laboratory entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB04.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB04"
      },
      "name" : "Test Case B 04: Resulting Document TC B 4 (RDB04)",
      "description" : "Test Case B 04: VaccinationRecord document created as merging result with immunization and laboratory entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB04b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB04b"
      },
      "name" : "Test Case B 04: Resulting Document TC B 4 (RDB04b)",
      "description" : "Test Case B 04: VaccinationRecord document created as merging result with immunization and laboratory entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-B-D6-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/B-D6-HCP1-C1"
      },
      "name" : "Test Case B 05: Document HCP1 with Medical Problem and Pregnancy Entries",
      "description" : "Test Case B 05: ImmunizationAdministration document created by HCP1 for patient with medical problem entry and pregnancy.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB05.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB05"
      },
      "name" : "Test Case B 05: Resulting Document TC B 4 (RDB05)",
      "description" : "Test Case B 05: VaccinationRecord document created as merging result with immunization, medical problem and pregnancy entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDB05b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDB05b"
      },
      "name" : "Test Case B 05: Resulting Document TC B 4 (RDB05b)",
      "description" : "Test Case B 05: VaccinationRecord document created as merging result with immunization, medical problem and pregnancy entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC01.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC01"
      },
      "name" : "Test Case C 01: Aggregated Dokument (RDC01)",
      "description" : "Test Case C 01: Correction of own Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC01b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC01b"
      },
      "name" : "Test Case C 01: Aggregated Dokument (RDC01b)",
      "description" : "Test Case C 01: Correction of own Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D1-P-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D1-P-C1"
      },
      "name" : "Test Case C 01: Patient Dokument (C_D1_P_C1)",
      "description" : "Test Case C 01: patient corrects an entry of its own document",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC02.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC02"
      },
      "name" : "Test Case C 02: Aggregated Dokument (RDC02)",
      "description" : "Test Case C 02: Correction of foreign Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC02b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC02b"
      },
      "name" : "Test Case C 02: Aggregated Dokument (RDC02b)",
      "description" : "Test Case C 02: Correction of foreign Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D2-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D2-HCP1-C1"
      },
      "name" : "Test Case C 02: GFP Dokument (C_D2_HCP1_C1)",
      "description" : "Test Case C 02: Example for Document Immunization Administration to fix Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D3-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D3-HCP1-C1"
      },
      "name" : "Test Case C 03: Document HCP1 with Medical Problem Entries",
      "description" : "Test Case C 03: ImmunizationAdministration document created by HCP1 for patient with medical problem entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC03.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC03"
      },
      "name" : "Test Case C 03: Resulting Document TC B 3 (RDC03)",
      "description" : "Test Case C 03: VaccinationRecord document created as merging result with immunization and exposition risk entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC03b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC03b"
      },
      "name" : "Test Case C 03: Resulting Document TC B 3 (RDC03b)",
      "description" : "Test Case C 03: VaccinationRecord document created as merging result with immunization and exposition risk entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-C-D5-HCP1-C1-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/C-D5-HCP1-C1-Composition"
      },
      "name" : "Test Case C 04: Document 4 HCP Community 2 Composition",
      "description" : "Example for Composition Immunization Administration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D4-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D4-HCP2-C2"
      },
      "name" : "Test Case C 04: Medical Problem \"Bat researcher or guard\" (C-D4-HCP2-C2)",
      "description" : "Test Case C 04: HCP2 enters medical problem (exposition risk) \"Bat researcher or guard\"",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D5-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D5-HCP1-C1"
      },
      "name" : "Test Case C 04: Medical Problem \"Bat researcher or guard\" (C-D5-HCP1-C1)",
      "description" : "Test Case C 04: HCP2 enters medical problem (exposition risk) \"Bat researcher or guard\"",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC04.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC04"
      },
      "name" : "Test Case C 04: Resulting Document TC C 4 (RDC04)",
      "description" : "Test Case C 04: VaccinationRecord document created as merging result with  exposition risk entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC04b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC04b"
      },
      "name" : "Test Case C 04: Resulting Document TC C 4 (RDC04b)",
      "description" : "Test Case C 04: VaccinationRecord document created as merging result with  exposition risk entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D7-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D7-HCP1-C1"
      },
      "name" : "Test Case C 05: Document by HCP1 with Past Illness Entries",
      "description" : "Test Case C 05: ImmunizationAdministration document created by HCP1 with past illness entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-C-D6-P-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/C-D6-P-C1"
      },
      "name" : "Test Case C 05: Document Patient with Past Illness Entries",
      "description" : "Test Case C 05: ImmunizationAdministration document created by Patient with past illness entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC05.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC05"
      },
      "name" : "Test Case C 05: Resulting Document TC C 5 (RDC05)",
      "description" : "Test Case C 05: VaccinationRecord document created as merging result with past illness entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDC05b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDC05b"
      },
      "name" : "Test Case C 05: Resulting Document TC C 5 (RDC05b)",
      "description" : "Test Case C 05: VaccinationRecord document created as merging result with past illness entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDD01.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDD01"
      },
      "name" : "Test Case D 01: Aggregated Dokument (RDD01)",
      "description" : "Test Case D 01: Error aggregating documents due to dupplicated Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDD01b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDD01b"
      },
      "name" : "Test Case D 01: Aggregated Dokument (RDD01b)",
      "description" : "Test Case D 01: Error aggregating documents due to dupplicated Immunization entry.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D1-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D1-HCP1-C1"
      },
      "name" : "Test Case D 01: Document HCP1 with Immunization Entries (D-D1-HCP1-C1)",
      "description" : "Test Case D 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D2-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D2-HCP2-C2"
      },
      "name" : "Test Case D 01: Document HCP1 with Immunization Entries (D-D2-HCP2-C2)",
      "description" : "Test Case D 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D3-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D3-HCP1-C1"
      },
      "name" : "Test Case D 01: Document HCP1 with Immunization Entries (D-D3-HCP1-C1)",
      "description" : "Test Case D 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D4-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D4-HCP2-C2"
      },
      "name" : "Test Case D 01: Document HCP1 with Immunization Entries (D-D4-HCP2-C2)",
      "description" : "Test Case D 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDD02.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDD02"
      },
      "name" : "Test Case D 02: Aggregated Dokument (RDD02)",
      "description" : "Test Case D 01: Error aggregating documents due to dupplicated entries for immunization and medical risks.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDD02b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDD02b"
      },
      "name" : "Test Case D 02: Aggregated Dokument (RDD02b)",
      "description" : "Test Case D 01: Error aggregating documents due to dupplicated entries for immunization and medical risks.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDD03.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDD03"
      },
      "name" : "Test Case D 03: Aggregated Dokument (RDD03)",
      "description" : "Test Case D 03: Error aggregating documents due to dupplicated entries for medical risks.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDD03b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDD03b"
      },
      "name" : "Test Case D 03: Aggregated Dokument (RDD03b)",
      "description" : "Test Case D 03: Error aggregating documents due to dupplicated entries for medical risks.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D5-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D5-HCP1-C1"
      },
      "name" : "Test Case D 03: Document HCP1 with MedicalProblem Entries (D-D5-HCP1-C1)",
      "description" : "Test Case D 03: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D6-HCP2-C2.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D6-HCP2-C2"
      },
      "name" : "Test Case D 03: Document HCP1 with MedicalProblem Entries (D-D6-HCP2-C2)",
      "description" : "Test Case D 03: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-D-D7-HCP3-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/D-D7-HCP3-C1"
      },
      "name" : "Test Case D 03: Document HCP1 with MedicalProblem Entries (D-D7-HCP3-C1)",
      "description" : "Test Case D 03: ImmunizationAdministration document created by HCP1 for Patient with Immunization Entries.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDE01.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDE01"
      },
      "name" : "Test Case E 01: Aggregated Dokument (RDE01)",
      "description" : "Test Case E 01: Aggregating documents with different languages merge to document in german language.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDE01b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDE01b"
      },
      "name" : "Test Case E 01: Aggregated Dokument (RDE01b)",
      "description" : "Test Case E 01: Aggregating documents with different languages merge to document in german language.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-E-D2-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/E-D2-HCP1-C1"
      },
      "name" : "Test Case E 01: Document HCP1 with Immunization Entries English",
      "description" : "Test Case E 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization entries in english language",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-E-D1-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/E-D1-HCP1-C1"
      },
      "name" : "Test Case E 01: Document HCP1 with Immunization Entries French",
      "description" : "Test Case E 01: ImmunizationAdministration document created by HCP1 for Patient with Immunization entries in french language",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-F-D3-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/F-D3-HCP1-C1"
      },
      "name" : "Test Case F 01: Add comment (note) to an existing AllergyIntolerance (F-D3-HCP1-C1)",
      "description" : "Test Case F 01: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-F-D4-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/F-D4-HCP1-C1"
      },
      "name" : "Test Case F 01: Add comment (note) to an existing AllergyIntolerance (F-D4-HCP1-C1)",
      "description" : "Test Case F 01: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-F-D1-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/F-D1-HCP1-C1"
      },
      "name" : "Test Case F 01: Add comment (note) to an existing Immunization (F-D1-HCP1-C1)",
      "description" : "Test Case F 01: Patient hat ein Impfdokumente mit einer Impfung Havrix 1440.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-F-D2-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/F-D2-HCP1-C1"
      },
      "name" : "Test Case F 01: Add comment (note) to an existing Immunization (F-D2-HCP1-C1)",
      "description" : "Test Case F 01: Arzt fügt ein Kommentar (note) zur impfung hinzu.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDF01.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDF01"
      },
      "name" : "Test Case F 01: Add comment (note) to an existing Immunization (RDF01)",
      "description" : "Test Case F 01: Arzt fügt ein Kommentar (note) zur impfung hinzu.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDF01b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDF01b"
      },
      "name" : "Test Case F 01: Add comment (note) to an existing Immunization (RDF01b)",
      "description" : "Test Case F 01: Arzt fügt ein Kommentar (note) zur impfung hinzu.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDF02.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDF02"
      },
      "name" : "Test Case F 02: Add comment (note) to an existing AllergyIntoleranc (RDF02)",
      "description" : "Test Case F 02: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDF02b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDF02b"
      },
      "name" : "Test Case F 02: Add comment (note) to an existing AllergyIntolerance (RDF02b)",
      "description" : "Test Case F 02: Add comment (note) to an existing AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-F-D5-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/F-D5-HCP1-C1"
      },
      "name" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness) (F-D5-HCP1-C1)",
      "description" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-F-D6-HCP1-C1.html"
      }],
      "reference" : {
        "reference" : "Bundle/F-D6-HCP1-C1"
      },
      "name" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness) (F-D6-HCP1-C1)",
      "description" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDF03.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDF03"
      },
      "name" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness) (RDF03)",
      "description" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-RDF03b.html"
      }],
      "reference" : {
        "reference" : "Bundle/RDF03b"
      },
      "name" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness) (RDF03b)",
      "description" : "Test Case F 03: Add comment (note) to an existing Condition(PastIllness)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC05-UNDILL3.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC05-UNDILL3"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses (TCC05-UNDILL3)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCF03-UNDILL1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCF03-UNDILL1"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (CF03 1)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCB02-UNDILL1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCB02-UNDILL1"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCB02 1)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCB02-UNDILL1-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCB02-UNDILL1-2"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCB02 1-2)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC05-UNDILL1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC05-UNDILL1"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCC05 1)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCC05-UNDILL2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCC05-UNDILL2"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCC05 2)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD02-UNDILL1.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD02-UNDILL1"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCD02 1)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCD02-UNDILL1-2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCD02-UNDILL1-2"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCD02 1-2)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCE01-UNDILL1-de.html"
      }],
      "reference" : {
        "reference" : "Condition/TCE01-UNDILL1-de"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCE01 1)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCF03-UNDILL2.html"
      }],
      "reference" : {
        "reference" : "Condition/TCF03-UNDILL2"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCF03 2)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-TCF03-UNDILL3.html"
      }],
      "reference" : {
        "reference" : "Condition/TCF03-UNDILL3"
      },
      "name" : "Undergone Illness Chickenpox (Past Illnesses) (TCF03 3)",
      "description" : "Example Condition for past illnesses chickenpox",
      "exampleCanonical" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-vacd-verification-status-vs.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-vacd-verification-status-vs"
      },
      "name" : "Verification Status Codes",
      "description" : "Definition the verification status codes for the extension ch-vacd-ext-verification-status.",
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
        "nameUrl" : "aggregator.html",
        "title" : "Aggregator",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "CDS-immunization-recommendation.html",
        "title" : "CDS Immunization Recommendation",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "changelog.html",
        "title" : "Changelog",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "documents.html",
        "title" : "Documents",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "extensions.html",
        "title" : "Extensions",
        "generation" : "html"
      },
      {
        "nameUrl" : "generatenarrativetext.html",
        "title" : "Generatenarrativetext",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "immunization-administration-document.html",
        "title" : "Immunization Administration Document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "immunization-recommendation-request-message.html",
        "title" : "Immunization Recommendation Request Message",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "immunization-recommendation-response-message.html",
        "title" : "Immunization Recommendation Response Message",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "IPS-mappings.html",
        "title" : "IPS Mappings",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "REST-API.html",
        "title" : "REST API",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_A01.html",
        "title" : "TC A 01",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_A02.html",
        "title" : "TC A 02",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_A03.html",
        "title" : "TC A 03",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_A04.html",
        "title" : "TC A 04",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_B01.html",
        "title" : "TC B 01",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_B02.html",
        "title" : "TC B 02",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_B03.html",
        "title" : "TC B 03",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_B04.html",
        "title" : "TC B 04",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_B05.html",
        "title" : "TC B 05",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_C01.html",
        "title" : "TC C 01",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_C02.html",
        "title" : "TC C 02",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_C03.html",
        "title" : "TC C 03",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_C04.html",
        "title" : "TC C 04",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_C05.html",
        "title" : "TC C 05",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_D01.html",
        "title" : "TC D 01",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_D02.html",
        "title" : "TC D 02",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_D03.html",
        "title" : "TC D 03",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_E01.html",
        "title" : "TC E 01",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_F01.html",
        "title" : "TC F 01",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_F02.html",
        "title" : "TC F 02",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TC_F03.html",
        "title" : "TC F 03",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "terminology.html",
        "title" : "Terminology",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "TestCases.html",
        "title" : "Test Cases",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-1-Consulter-les-donnees-de-vaccination.html",
        "title" : "Use Case 1 Consulter Les Donnees De Vaccination",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-1-Impfdokumentation-sichten.html",
        "title" : "Use Case 1 Impfdokumentation Sichten",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-14-Impfcheck-ausfuehren.html",
        "title" : "Use Case 14 Impfcheck Ausfuehren",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-14-Proceder-au-controle-des-vaccins.html",
        "title" : "Use Case 14 Proceder Au Controle Des Vaccins",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-2-Documenter-la-vaccination.html",
        "title" : "Use Case 2 Documenter La Vaccination",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-2-Impfung-dokumentieren.html",
        "title" : "Use Case 2 Impfung Dokumentieren",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-3-Impfdossier-verifizieren-und-aktualisieren.html",
        "title" : "Use Case 3 Impfdossier Verifizieren Und Aktualisieren",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-3-Verifier-la-documentation-de-vaccination.html",
        "title" : "Use Case 3 Verifier La Documentation De Vaccination",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-4-Impfcheck-ausfuehren.html",
        "title" : "Use Case 4 Impfcheck Ausfuehren",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-4-Proceder-au-controle-des-vaccins.html",
        "title" : "Use Case 4 Proceder Au Controle Des Vaccins",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-5-Etablir-un-certificat-verifiable.html",
        "title" : "Use Case 5 Etablir Un Certificat Verifiable",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Case-5-Verifizierbares-Zertifikat-erstellen.html",
        "title" : "Use Case 5 Verifizierbares Zertifikat Erstellen",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Cases.html",
        "title" : "Use Cases",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Cases-Deutsch.html",
        "title" : "Use Cases Deutsch",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "Use-Cases-Francais.html",
        "title" : "Use Cases Francais",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_1_cda_de.html",
        "title" : "Usecase 1 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_1_cda_fr.html",
        "title" : "Usecase 1 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_2_cda_de.html",
        "title" : "Usecase 2 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_2_cda_fr.html",
        "title" : "Usecase 2 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_3_cda_de.html",
        "title" : "Usecase 3 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_3_cda_fr.html",
        "title" : "Usecase 3 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_4_cda_de.html",
        "title" : "Usecase 4 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_4_cda_fr.html",
        "title" : "Usecase 4 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_5_cda_de.html",
        "title" : "Usecase 5 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_5_cda_fr.html",
        "title" : "Usecase 5 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_6_cda_de.html",
        "title" : "Usecase 6 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_6_cda_fr.html",
        "title" : "Usecase 6 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_7_cda_de.html",
        "title" : "Usecase 7 Cda De",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase_7_cda_fr.html",
        "title" : "Usecase 7 Cda Fr",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecases_cda.html",
        "title" : "Usecases Cda",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "vaccination-record-document.html",
        "title" : "Vaccination Record Document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "verification-status.html",
        "title" : "Verification Status",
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
