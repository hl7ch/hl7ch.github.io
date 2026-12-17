# Resource CH Core (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-core",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-core/ImplementationGuide/ch.fhir.ig.ch-core",
  "version" : "7.0.0",
  "name" : "CH_Core",
  "title" : "CH Core (R4)",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-17",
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
  "description" : "FHIR implementation guide CH Core",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-core",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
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
        "valueString" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-ext-substitution"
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
        "valueString" : "http://fhir.ch/ig/ch-emed/StructureDefinition/ch-emed-ext-treatmentreason"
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
        "valueString" : "http://hl7.org/fhir/StructureDefinition/elementdefinition-suppress"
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
        "valueString" : "http://fhir.ch/ig/ch-core/history.html"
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
      "description" : "Example for MedicationStatement (one dosage element)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationstatement"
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
      "description" : "Example for MedicationDispense (two dosage elements)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationdispense"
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
      "description" : "Example for MedicationRequest (with substitution)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationrequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-address-ech-11-placeofbirth.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-address-ech-11-placeofbirth"
      },
      "name" : "Address for Place of Birth",
      "description" : "PlaceOfBirth for ech-11",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-address-ech-11-placeoforigin.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-address-ech-11-placeoforigin"
      },
      "name" : "Address for Place of Origin",
      "description" : "Place of Origin for eCH-0011",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-10-linetype.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-10-linetype"
      },
      "name" : "Address Line Type",
      "description" : "eCH-0010: Extension to define line types for addresses",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-AgparMarc.html"
      }],
      "reference" : {
        "reference" : "Practitioner/AgparMarc"
      },
      "name" : "Agpar Marc",
      "description" : "Practitioner with GLN and name",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-ahvn13-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-ahvn13-identifier"
      },
      "name" : "AHVN13 / NAVS13 Identifier",
      "description" : "Identifier holding a 13 digit social security number. The number shall have exactly 13 digits and shall not contain point characters for separation.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-AllergyToCatDander.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/AllergyToCatDander"
      },
      "name" : "AllergyToCatDander",
      "description" : "Example for AllergyIntolerance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-allergyintolerance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-AllzeitBereit.html"
      }],
      "reference" : {
        "reference" : "Practitioner/AllzeitBereit"
      },
      "name" : "Allzeit Bereit",
      "description" : "Practitioner EPR with name with prefixes (salutation, academic title, legal status) and suffix (‘Facharzt für Allgemeine Medizin’)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-ImmunizationAuthorExample.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ImmunizationAuthorExample"
      },
      "name" : "Author example for immunization",
      "description" : "Example of Practitioner resource for use in Swiss specific immunization use cases.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-author.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-author"
      },
      "name" : "Author of the content",
      "description" : "Extension to reference the person (and her/his organization) who is responsible for the content \n    (e.g. an author of an eMedication document or a recorder of an immunization). \n    This extension is used to differentiate on entry level between the author of the content (represented with this extension) and \n    the author of the medical decision or the performer of an event (represented e.g. with Resource.performer/informationSource).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-ber-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-ber-identifier"
      },
      "name" : "BER Identifier",
      "description" : "Identifier holding a number for BER (Business and Enterprise Register), BUR (Betriebs- und Unternehmensregister), REE (Registre des entreprises et des établissements), RIS (Registro delle imprese e degli stabilimenti)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-bfs-ms-admitrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-bfs-ms-admitrole"
      },
      "name" : "BFS Extension Medical Statistic: Admit Role for Encounter",
      "description" : "BFS Extension Admit Role for Encounter",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-bfs-ms-dischargedestination.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-bfs-ms-dischargedestination"
      },
      "name" : "BFS Extension Medical Statistic: Discharge Destination for Encounter",
      "description" : "BFS Extension Discharge Destination for Encounter",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-bfs-ms-dischargedecision.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-bfs-ms-dischargedecision"
      },
      "name" : "BFS Extension Medical Statistic: Discharge Décision for Encounter",
      "description" : "BFS Extension Discharge Décision for Encounter",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-bfs-ms-encountertype.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-bfs-ms-encountertype"
      },
      "name" : "BFS Extension Medical Statistic: Encounter Type (Class) for Encounter",
      "description" : "BFS Extension Encounter Type (Class) for Encounter",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-biller.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-biller"
      },
      "name" : "Biller",
      "description" : "Extension to reference the biller in the case of a professional service or product provided.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-BiologicalFather.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/BiologicalFather"
      },
      "name" : "Biological Father",
      "description" : "Example for RelatedPerson",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-relatedperson"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-address.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-address"
      },
      "name" : "CH Core Address",
      "description" : "address incorporating eCH-0010 postal address extensions",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-allergyintolerance.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-allergyintolerance"
      },
      "name" : "CH Core AllergyIntolerance",
      "description" : "Base definition of the AllergyIntolerance resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-claim.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-claim"
      },
      "name" : "CH Core Claim",
      "description" : "Base definition of the claim resource for the representation of a list of professional services (e.g. doctor's visit) and products (e.g. medication) that have been or are to be provided for a patient. The profile defines general basic elements that can occur in Swiss use cases. In Switzerland, the content of invoices between service providers and payers is defined by the XML standards of the Forum Datenaustausch; a mapping to the 'Generelle Rechnung 5.0' (generalInvoice 5.0) is provided (see Mappings).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-composition"
      },
      "name" : "CH Core Composition",
      "description" : "Base definition of the Composition resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-composition-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-composition-epr"
      },
      "name" : "CH Core Composition EPR",
      "description" : "Definition of the Composition resource for use in the context of the electronic patient record (EPR).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-condition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-condition"
      },
      "name" : "CH Core Condition",
      "description" : "Base definition of the Condition resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-CHCoreConsent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/CHCoreConsent"
      },
      "name" : "CH Core Consent",
      "description" : "Base definition of the Consent resource for use in Swiss specific use cases. Uses the cross-version profile from hl7.fhir.uv.xver-r5.r4 to expose R5 Consent fields (grantor, manager, controller, decision, ...) as extensions on R4 Consent. Warning: the use of the R5 decision extension on R4 is under discussion (FHIR-59913, https://github.com/hl7ch/ch-core/issues/490) and may change in a future version.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-contactpoint-ech-46-email.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-contactpoint-ech-46-email"
      },
      "name" : "CH Core ContactPoint eCH-0046 Email",
      "description" : "E-mail address as contact point of a person or organization according to eCH-0046",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-contactpoint-ech-46-internet.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-contactpoint-ech-46-internet"
      },
      "name" : "CH Core ContactPoint eCH-0046 Internet",
      "description" : "Internet address as contact point of a person or organization according to eCH-0046",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-contactpoint-ech-46-phone.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-contactpoint-ech-46-phone"
      },
      "name" : "CH Core ContactPoint eCH-0046 Phone",
      "description" : "Phone number as contact point of a person or organization according to eCH-0046",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-coverage.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-coverage"
      },
      "name" : "CH Core Coverage",
      "description" : "Base definition of the Coverage resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-document"
      },
      "name" : "CH Core Document",
      "description" : "Base definition of the Bundle resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-document-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-document-epr"
      },
      "name" : "CH Core Document EPR",
      "description" : "Definition of the Bundle resource for use in the context of the electronic patient record (EPR).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-documentreference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-documentreference"
      },
      "name" : "CH Core DocumentReference",
      "description" : "Base definition of the DocumentReference resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-dosage.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-dosage"
      },
      "name" : "CH Core Dosage",
      "description" : "Dosage for medication use cases",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-encounter.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-encounter"
      },
      "name" : "CH Core Encounter",
      "description" : "Base definition of the Encounter resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-epr-consent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-epr-consent"
      },
      "name" : "CH Core EPR-Consent",
      "description" : "Definition of the Consent resource to document in an external system (outside the EPR) that a patient has an electronic patient record (EPR) in Switzerland. \nThis profile is used by healthcare organizations to track which patients have an EPR. Optionally, specific encounters can be excluded from EPR publication by referencing them in the provision element, documenting the patient's request that certain information should not be published to their EPR. Each excluded encounter is expressed as a nested provision (provision.provision) with type deny.\n\nNote: This profile is NOT used to manage actual consent conditions within the EPR itself - those are managed through proper PPQ Consents (see CH EPR FHIR IG).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-CHCoreGeneralConsent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/CHCoreGeneralConsent"
      },
      "name" : "CH Core General Consent",
      "description" : "Specialization of CHCoreConsent for the Unimedsuisse Generalkonsent (GC). Warning: the use of the R5 decision extension on R4 is under discussion (FHIR-59913, https://github.com/hl7ch/ch-core/issues/490) and may change in a future version.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-CHCoreGeneralConsentStateVS.html"
      }],
      "reference" : {
        "reference" : "ValueSet/CHCoreGeneralConsentStateVS"
      },
      "name" : "CH Core General Consent State",
      "description" : "Allowed status values for CH Core General Consent: only active and inactive.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-immunization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-immunization"
      },
      "name" : "CH Core Immunization",
      "description" : "Base definition of the Immunization resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-CHCoreImmunizationExample.html"
      }],
      "reference" : {
        "reference" : "Immunization/CHCoreImmunizationExample"
      },
      "name" : "CH Core Immunization Example",
      "description" : "Example of Immunization resource for use in Swiss specific use cases.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-CHCoreImmunizationExampleNUVA.html"
      }],
      "reference" : {
        "reference" : "Immunization/CHCoreImmunizationExampleNUVA"
      },
      "name" : "CH Core Immunization Example NUVA",
      "description" : "Example of Immunization resource with NUVA vaccineCode.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-immunization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-immunization-recommendation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-immunization-recommendation"
      },
      "name" : "CH Core Immunization Recommendation",
      "description" : "Base definition of the ImmunizationRecommendation resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ImmunizationRecommendation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ImmunizationRecommendation-CHCoreImmunizationRecommendationExample.html"
      }],
      "reference" : {
        "reference" : "ImmunizationRecommendation/CHCoreImmunizationRecommendationExample"
      },
      "name" : "CH Core ImmunizationRecommendation Example",
      "description" : "Example of ImmunizationRecommendation resource for use in Swiss specific use cases.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-immunization-recommendation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-location.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-location"
      },
      "name" : "CH Core Location",
      "description" : "Base definition of the Location resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-medication.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-medication"
      },
      "name" : "CH Core Medication",
      "description" : "Base definition of the Medication resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-medicationadministration.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-medicationadministration"
      },
      "name" : "CH Core MedicationAdministration",
      "description" : "Base definition of the MedicationAdministration resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-medicationdispense.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-medicationdispense"
      },
      "name" : "CH Core MedicationDispense",
      "description" : "Base definition of the MedicationDispense resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-medicationrequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-medicationrequest"
      },
      "name" : "CH Core MedicationRequest",
      "description" : "Base definition of the MedicationRequest resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-medicationstatement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-medicationstatement"
      },
      "name" : "CH Core MedicationStatement",
      "description" : "Base definition of the MedicationStatement resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-organization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-organization"
      },
      "name" : "CH Core Organization",
      "description" : "Base definition of the Organization resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-organization-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-organization-epr"
      },
      "name" : "CH Core Organization EPR",
      "description" : "Definition of the Organization resource for use in the context of the electronic patient record (EPR).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-patient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-patient"
      },
      "name" : "CH Core Patient",
      "description" : "Base definition of the Patient resource for use in Swiss specific use cases. Relevant are definitions by the eCH-0010 V7.0 data standard mailing address and eCH-0011 V8.1 data standard personal data.\nThe CH Core Patient is based upon the core FHIR Patient Resource and designed to meet the applicable patient demographic data elements in Switzerland. \nSee also [BFS](https://www.bfs.admin.ch/bfs/de/home/register/personenregister/registerharmonisierung/nomenklaturen.html) for further information",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-patient-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-patient-epr"
      },
      "name" : "CH Core Patient EPR",
      "description" : "Definition of the Patient resource for use in the context of the electronic patient record (EPR). It is used to include the patient in an EPR document (referenced in Composition/DocumentReference).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-address-ech-10.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-address-ech-10"
      },
      "name" : "CH Core Postal Address",
      "description" : "Postal address according to eCH-0010",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-practitioner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-practitioner"
      },
      "name" : "CH Core Practitioner",
      "description" : "Base definition of the Practitioner resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-practitioner-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-practitioner-epr"
      },
      "name" : "CH Core Practitioner EPR",
      "description" : "Definition of the Practitioner resource for use in the context of the electronic patient record (EPR).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-practitionerrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-practitionerrole"
      },
      "name" : "CH Core PractitionerRole",
      "description" : "Base definition of the PractitionerRole resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-practitionerrole-epr.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-practitionerrole-epr"
      },
      "name" : "CH Core PractitionerRole EPR",
      "description" : "Definition of the PractitionerRole resource for use in the context of the electronic patient record (EPR).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-quantity-with-emed-units.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-quantity-with-emed-units"
      },
      "name" : "CH Core Quantity with EMED Units",
      "description" : "A quantity with defined units",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-range-with-emed-units.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-range-with-emed-units"
      },
      "name" : "CH Core Range with EMED Units",
      "description" : "A range with defined quantity/units",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-relatedperson.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-relatedperson"
      },
      "name" : "CH Core RelatedPerson",
      "description" : "Base definition of the RelatedPerson resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-servicerequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-servicerequest"
      },
      "name" : "CH Core ServiceRequest",
      "description" : "Base definition of the ServiceRequest resource for use in Swiss specific use cases.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ratio-with-emed-units.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ratio-with-emed-units"
      },
      "name" : "CH EMED Ratio with EMED Units",
      "description" : "A ratio with defined units",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Claim"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Claim-ClaimInpatientTreatmentPsychiatry.html"
      }],
      "reference" : {
        "reference" : "Claim/ClaimInpatientTreatmentPsychiatry"
      },
      "name" : "Claim Inpatient Treatment Psychiatry",
      "description" : "Example for CH Core Claim",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-claim"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "HealthcareService"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "HealthcareService-healthcareService-DemoCIS.html"
      }],
      "reference" : {
        "reference" : "HealthcareService/healthcareService-DemoCIS"
      },
      "name" : "Clinical Information System",
      "description" : "Example of a Clinical Information System used in CH Core Consent profile",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-PatPortalParticipation-accepted.html"
      }],
      "reference" : {
        "reference" : "Consent/PatPortalParticipation-accepted"
      },
      "name" : "Consent for participation in a Patient Portal",
      "description" : "Example of a Consent for participation in a Patient Portal accepted by the patient",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/CHCoreConsent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-PatientHasEpr.html"
      }],
      "reference" : {
        "reference" : "Consent/PatientHasEpr"
      },
      "name" : "Consent for Swiss EPR",
      "description" : "Consent that Patient has a Swiss EPR",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-epr-consent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-EncounterExcludedForEpr.html"
      }],
      "reference" : {
        "reference" : "Consent/EncounterExcludedForEpr"
      },
      "name" : "Consent for Swiss EPR with Encounter exclusions",
      "description" : "Consent that Patient has a Swiss EPR but exclude it for a specific Encounter",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-epr-consent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ConsentCategoriesVS.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ConsentCategoriesVS"
      },
      "name" : "ConsentCategoriesVS",
      "description" : "ValueSet of all used codes for the Consent.category",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ConsentProvisionCodesCS.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ConsentProvisionCodesCS"
      },
      "name" : "ConsentProvisionCodesCS",
      "description" : "Code System for Consents that are specifically used in Switzerland",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "SearchParameter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "SearchParameter-ConsentProvisionCodeSearch.html"
      }],
      "reference" : {
        "reference" : "SearchParameter/ConsentProvisionCodeSearch"
      },
      "name" : "ConsentProvisionCodeSearch",
      "description" : "Enables the search for Consent.provision.code.coding",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ConsentProvisionCodesVS.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ConsentProvisionCodesVS"
      },
      "name" : "ConsentProvisionCodesVS",
      "description" : "ValueSet of all used codes for Consent.provision.code",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-CoverageBroennimann.html"
      }],
      "reference" : {
        "reference" : "Coverage/CoverageBroennimann"
      },
      "name" : "Coverage Broennimann",
      "description" : "Coverage with Mrs. Broenimann as beneficiary and the health insurance Sanitas as issuer of the policy (represented as contained resource)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-Docu.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/Docu"
      },
      "name" : "DocumentReference to a PDF",
      "description" : "DocumentReference with metadata about the document and the referenced document (PDF) as Base64 attachment",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-documentreference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-ResourceCrossReferencesDokument.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-ResourceCrossReferencesDokument"
      },
      "name" : "Dokument Eintrag referenz zu anderem Eintrag in einem anderen Dokument",
      "description" : "Ein Beispieldokument mit einem Eintrag welcher die Extension zur kreuzreferenzierung auf einen anderen Eintrag in einem anderen Dokument enthält.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-7-municipalityid.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-7-municipalityid"
      },
      "name" : "eCH-0007 Municipality Id – BFS Gemeindenummer",
      "description" : "eCH-0007: Extension to define a BFS Number for a municipality",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-46-emailcategory.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-46-emailcategory"
      },
      "name" : "eCH-0046 Email Category",
      "description" : "Extension to define the e-mail category according to eCH-0046",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-46-internetcategory.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-46-internetcategory"
      },
      "name" : "eCH-0046 Internet Category",
      "description" : "Extension to define the internet category according to eCH-0046",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-46-phonecategory.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-46-phonecategory"
      },
      "name" : "eCH-0046 Phone Category",
      "description" : "Extension to define the phone category according to eCH-0046",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-ElisabethBroennimannByBFH.html"
      }],
      "reference" : {
        "reference" : "Patient/ElisabethBroennimannByBFH"
      },
      "name" : "Elisabeth Broennimann by BFH",
      "description" : "Patient with insurance card number as identifier, contact details, marital status (eCH & FHIR) and reference to the general practitioner (GP)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-EncounterAccidentBroennimann.html"
      }],
      "reference" : {
        "reference" : "Encounter/EncounterAccidentBroennimann"
      },
      "name" : "Encounter Accident Broennimann",
      "description" : "Inpatient Encounter of Mrs. Broennimann which is flagged as an accident",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-encounter"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-EncounterAmbulantBroennimann.html"
      }],
      "reference" : {
        "reference" : "Encounter/EncounterAmbulantBroennimann"
      },
      "name" : "Encounter Ambulant Broennimann",
      "description" : "Ambulant Encounter of Mrs. Broennimann, representing the visit number (Fallnummer) and the BFS variables",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-encounter"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-encounter-susp-readmission.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-encounter-susp-readmission"
      },
      "name" : "Encounter, Suspected Readmission",
      "description" : "Encounter Extension for suspected readmission",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-ext-entry-resource-cross-references.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-ext-entry-resource-cross-references"
      },
      "name" : "Entry Resource Cross References",
      "description" : "Extension to make a reference beween resources as entries in i.e. document bundles.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-epr-confidentialitycode.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-epr-confidentialitycode"
      },
      "name" : "EPR Confidentiality Code",
      "description" : "Extension for the confidentiality code according to the Swiss EPR regulation",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-epr-dataenterer.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-epr-dataenterer"
      },
      "name" : "EPR Data Enterer",
      "description" : "Extension to define the information about the person and organization that entered data and the time of the data input. **Note:** This extension has its origin from CDA and is deprecated. It will be removed in a future version.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-epr-informationrecipient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-epr-informationrecipient"
      },
      "name" : "EPR Information Recipient",
      "description" : "Extension for a recipient of this document (corresponds to the addressee of a letter - person or organization). **DEPRECATED**: This extension has CDA origins and will be removed in a future version.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-epr-time.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-epr-time"
      },
      "name" : "EPR Time",
      "description" : "Additional timestamp for the author or other elements. **Note:** This extension has its origin from CDA and is deprecated. It will be removed in a future version.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-epr-spid-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-epr-spid-identifier"
      },
      "name" : "EPR-SPID Identifier",
      "description" : "EPR-SPID Identifier (https://www.fedlex.admin.ch/eli/cc/2017/205/de)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-11-firstname.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-11-firstname"
      },
      "name" : "First Name",
      "description" : "eCH-0011: Extension to define first name type",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-FranzMuster.html"
      }],
      "reference" : {
        "reference" : "Patient/FranzMuster"
      },
      "name" : "Franz Muster",
      "description" : "Patient with place of birth, place of origin (Heimatort), religion, local PID and language of correspondence",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-GC-accepted.html"
      }],
      "reference" : {
        "reference" : "Consent/GC-accepted"
      },
      "name" : "General Consent accepted",
      "description" : "Example of a General Consent accepted by the patient: decision deny by default, the provision permits healthcare research (HRESCH)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/CHCoreGeneralConsent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-GC-denied.html"
      }],
      "reference" : {
        "reference" : "Consent/GC-denied"
      },
      "name" : "General Consent denied",
      "description" : "Example of a General Consent denied by a legal representative: decision permit by default, the provision denies healthcare research (HRESCH)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/CHCoreGeneralConsent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-gln-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-gln-identifier"
      },
      "name" : "GLN Identifier",
      "description" : "Identifier holding a 13 digit GLN",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-GruppenpraxisCH.html"
      }],
      "reference" : {
        "reference" : "Organization/GruppenpraxisCH"
      },
      "name" : "Gruppenpraxis CH",
      "description" : "Organization EPR with GLN, different contact details (e.g. phone, email) and address",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-HPWengerRole.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/HPWengerRole"
      },
      "name" : "Hanspeter Wenger @ Spital Seeblick",
      "description" : "PractitionerRole EPR with profession (role) and specialisation",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole-epr"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-HanspeterWengerByBFH.html"
      }],
      "reference" : {
        "reference" : "Practitioner/HanspeterWengerByBFH"
      },
      "name" : "Hanspeter Wenger by BFH",
      "description" : "Practitioner with GLN and ZSR, name with prefixes, gender and birth date",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-humanname.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-humanname"
      },
      "name" : "Human Name",
      "description" : "Name with extensions for ech-11",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-accident.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-accident"
      },
      "name" : "If an encounter is caused by an accident",
      "description" : "Extension to define an encounter that is caused by an accident and at which time the accident happened",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Immunization-ImmunizationEntry.html"
      }],
      "reference" : {
        "reference" : "Immunization/ImmunizationEntry"
      },
      "name" : "Immunization example for Immunization Administration",
      "description" : "An Immunization example with extension for cross dokument referencing.",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-epl-regulated-authorization-limitation-indication-code.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-epl-regulated-authorization-limitation-indication-code"
      },
      "name" : "Indication Code",
      "description" : "Indication Code, as defined by the [FOPH list of healthcare benefits](https://fhir.ch/ig/ch-epl/index.html) to be conveyed when referring to prescription/dispense/billing of medicinal products subject to a price model as defined by the FOPH.\n\n**Background:** This extension was introduced in CH Core because the indication code of the FOPH Specialities List (SL) has to be conveyed in billing and medication workflows:\n* **Billing:** The XML standard [generalInvoice 5.0](https://www.forum-datenaustausch.ch/xml-standards/rechnung) of Forum Datenaustausch conveys the SL indication code for drug records (tariff type 402) as `xtra_service` with the token `SLIndication` (e.g. `SLIndication='21316.01'`), see the documentation [generalInvoiceRequest500.chm](https://www.forum-datenaustausch.ch/download_file/a9603080-9f90-49c2-ad0d-f1f48f410f12/412) (chapter xtra_service). [CH ALIS Connect](https://fhir.ch/ig/ch-alis-connect/) maps the ALIS parameter `SLIndicationCode` to this extension in its [ChargeItem profile](https://fhir.ch/ig/ch-alis-connect/StructureDefinition-ch-alis-connect-chargeitem.html), so that the code can be conveyed from the clinical system to the invoice.\n\n**Regulation:** Since 1 July 2026 the indication code has to be stated on every prescription and invoice in the ambulatory sector for medicinal products subject to a price model (mark \"MP\" in the SL). From 1 January 2027 insurers may return invoices without the indication code. For medicinal products without a price model, and for DRG case flat rates and supplementary remunerations, the indication code is recommended but optional. See the FOPH [circular of 19 February 2026](https://www.bag.admin.ch/dam/fr/sd-web/PtwrsnPGN-1j/Circulaire%20de%20l%27OFSP%20sur%20la%20transmission%20du%20code%20d%27indication%20du%2019%20f%C3%A9vrier%202026.pdf) and [information letter of 9 July 2026](https://www.bag.admin.ch/dam/fr/sd-web/jSVgsQjjcLZY/Lettre%20d%60information%20sur%20la%20transmission%20du%20code%20d%E2%80%99indication%20du%209%20juillet%202026.pdf), legal basis Art. 42 para. 3 KVG and Art. 59 para. 1 KVV.\n\n**Usage:** The extension is optional in the CH Core profiles, derived implementation guides (e.g. CH ALIS Connect) define where it is required to fulfil the regulation above.\n\n**Code list:** The indication codes are assigned and maintained by the FOPH as part of the SL and are published together with the SL (see [CH EPL](https://fhir.ch/ig/ch-epl/StructureDefinition-regulatedAuthorization-limitation.html), indicationCode). Since 1 August 2026 the ePL generates the indication code automatically for newly entered limitations. CH Core does not define or maintain this code list, updates follow the publication of the SL by the FOPH.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-veka-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-veka-identifier"
      },
      "name" : "Insurance Card Number (Identifier)",
      "description" : "Identifier in 20-digit format. The number shall have exactly 20 digits and start with 807560.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-ClaimBiller.html"
      }],
      "reference" : {
        "reference" : "Organization/ClaimBiller"
      },
      "name" : "Klinik für Psychiatrie (Biller)",
      "description" : "Example of a organization used in the claim example",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-ClaimProvider.html"
      }],
      "reference" : {
        "reference" : "Organization/ClaimProvider"
      },
      "name" : "Klinik für Psychiatrie (Provider)",
      "description" : "Example of a organization used in the claim example",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-ClaimCoverage.html"
      }],
      "reference" : {
        "reference" : "Coverage/ClaimCoverage"
      },
      "name" : "Krankenkasse AG",
      "description" : "Example of a coverage used in the claim example",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-LabOrder.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/LabOrder"
      },
      "name" : "Laboratory Order",
      "description" : "Example for ServiceRequest",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-ManuelaMuster.html"
      }],
      "reference" : {
        "reference" : "Patient/ManuelaMuster"
      },
      "name" : "Manuela Muster",
      "description" : "Patient with EPR-SPID ending on 0",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-11-maritaldata-separation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-11-maritaldata-separation"
      },
      "name" : "Marital Data - Separation Type",
      "description" : "eCH-0011: Extension to define the separation type. For married but separated persons and for persons in a registered partnership but living separately.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-MarvinMuster.html"
      }],
      "reference" : {
        "reference" : "Patient/MarvinMuster"
      },
      "name" : "Marvin Muster",
      "description" : "Patient with AHVN13/NAVS13 as identifier",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-MaxMuster.html"
      }],
      "reference" : {
        "reference" : "Patient/MaxMuster"
      },
      "name" : "Max Muster",
      "description" : "Patient EPR with eCH-0011 family & and given name, eCH-0046 contact points and reference to the organization that is the custodian of the patient record",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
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
      "description" : "Example for MedicationAdministration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationadministration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationDispense-MedDisAbirateron.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/MedDisAbirateron"
      },
      "name" : "Medication dispense of Abirateron",
      "description" : "Instance of a medication dispense of Abirateron, which is a drug subject to the FOPH price model and exemplifies the usage of the indication code extension.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationdispense"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationRequest-MedReqAbirateron.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/MedReqAbirateron"
      },
      "name" : "MedicationRequest with Abirateron",
      "description" : "Instance of a medication request with Abirateron, which is a drug subject to the FOPH price model and exemplifies the usage of the indication code extension.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationrequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedicationStatementAbirateron.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedicationStatementAbirateron"
      },
      "name" : "MedicationStatement with Abirateron",
      "description" : "Instance of a medication statement with Abirateron, which is a drug subject to the FOPH price model and exemplifies the usage of the indication code extension.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-ech-11-name.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-ech-11-name"
      },
      "name" : "Name",
      "description" : "eCH-0011: Extension to define name type",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-ImmunizationOrganizationExample.html"
      }],
      "reference" : {
        "reference" : "Organization/ImmunizationOrganizationExample"
      },
      "name" : "Organization example for immunization",
      "description" : "Example of Organization resource for use in Swiss specific immunization use cases.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-ResourceCrossReferencesDokumentComposition.html"
      }],
      "reference" : {
        "reference" : "Composition/ResourceCrossReferencesDokumentComposition"
      },
      "name" : "Patient Document 1 Stammgemeinschaft Composition",
      "description" : "Example for Composition Immunization Administration",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-ImmunizationPatientExample.html"
      }],
      "reference" : {
        "reference" : "Patient/ImmunizationPatientExample"
      },
      "name" : "Patient example for immunization",
      "description" : "Example of Patient resource for use in Swiss specific immunization use cases.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "HealthcareService"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "HealthcareService-healthcareService-DemoPatientPortal.html"
      }],
      "reference" : {
        "reference" : "HealthcareService/healthcareService-DemoPatientPortal"
      },
      "name" : "Patient Portal",
      "description" : "Example of a Patient Portal used in CH Core Consent profile",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-PersonEch011.html"
      }],
      "reference" : {
        "reference" : "Patient/PersonEch011"
      },
      "name" : "Person eCH-011",
      "description" : "Patient eCH-011 with names, marital status and separation type, delivery address if it is not the address of the patient (detailed explanation in narrative)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-ClaimPatient.html"
      }],
      "reference" : {
        "reference" : "Patient/ClaimPatient"
      },
      "name" : "Peter Muster",
      "description" : "Example of a patient used in the claim example",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-PhysiotherapieCH.html"
      }],
      "reference" : {
        "reference" : "Organization/PhysiotherapieCH"
      },
      "name" : "Physiotherapie CH",
      "description" : "Organization with GLN (ending on 0), UIDB, BER",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-patient-ech-11-placeofbirth.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-patient-ech-11-placeofbirth"
      },
      "name" : "Place of Birth according to eCH-0011",
      "description" : "The registered place of birth of the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-patient-ech-11-placeoforigin.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-patient-ech-11-placeoforigin"
      },
      "name" : "Place of Origin according to eCH-0011",
      "description" : "The place of origin of the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-ImmunizationPractitionerRoleExample.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/ImmunizationPractitionerRoleExample"
      },
      "name" : "PractitionerRole example for immunization",
      "description" : "Example of PractitionerRole resource for use in Swiss specific immunization use cases.",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Radiologieinstitut.html"
      }],
      "reference" : {
        "reference" : "Organization/Radiologieinstitut"
      },
      "name" : "Radiologieinstitut",
      "description" : "Organization EPR with specified healthcare facility type (Diagnostic institution)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ext-responsible.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ext-responsible"
      },
      "name" : "Responsible",
      "description" : "Extension to reference the responsible for a professional service or product provided.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-SchreibKraft.html"
      }],
      "reference" : {
        "reference" : "Practitioner/SchreibKraft"
      },
      "name" : "Schreib Kraft",
      "description" : "Practitioner (physician assistants) with local identifier (neither GLN nor ZSR)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-SchreibKraftAtGruppenpraxisCH.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/SchreibKraftAtGruppenpraxisCH"
      },
      "name" : "Schreib Kraft @ Gruppenpraxis CH",
      "description" : "PractitionerRole with referenced practitioner and organization",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-SpitalSeeblick.html"
      }],
      "reference" : {
        "reference" : "Organization/SpitalSeeblick"
      },
      "name" : "Spital Seeblick",
      "description" : "Organization with specified healthcare facility type (Hospital)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-substitution.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-substitution"
      },
      "name" : "Substitution",
      "description" : "This extension is used to indicate whether the medication can be substituted for this patient, i.e. whether it is allowed. \n                        (For a prescription, MedicationRequest.substitution is used to record whether a substitution is allowed or not. \n                        When dispensing, a performed substitution is recorded in MedicationDispense.substitution.)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-DocumentContainingOriginalRepresentationAsPdfA.html"
      }],
      "reference" : {
        "reference" : "Bundle/DocumentContainingOriginalRepresentationAsPdfA"
      },
      "name" : "Transfer note for radiological diagnostics",
      "description" : "EPR Document containing original representation as PDF-A (fullUrls of entries with ‘urn:uuid:’)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-emed-ext-treatmentreason.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-emed-ext-treatmentreason"
      },
      "name" : "Treatment Reason",
      "description" : "Extension to represent the treatment reason",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-uidb-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-uidb-identifier"
      },
      "name" : "UIDB Identifier",
      "description" : "Identifier holding a number for UIDB (Unique Identification Business), UID (Verwendung der Unternehmens-Identifikationsnummer), IDE (Utilisation du numéro d'identification des entreprises), IDI (Utilizzo del numero d'identificazione delle imprese)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-UpiEprTestKrcmarevic.html"
      }],
      "reference" : {
        "reference" : "Patient/UpiEprTestKrcmarevic"
      },
      "name" : "UPI EPR Test Krcmarevic",
      "description" : "Test Patient from UPI for Swiss EPR Projectathon",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Condition-Urticaria.html"
      }],
      "reference" : {
        "reference" : "Condition/Urticaria"
      },
      "name" : "Urticaria",
      "description" : "Example for Condition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-condition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-core-zsr-identifier.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-core-zsr-identifier"
      },
      "name" : "ZSR Identifier",
      "description" : "Identifier holding a number for ZSR (Zahlstellenregister), RCC (Registre des codes-créanciers), RCC (Registro dei codici creditori)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-ZuweisungZurRadiologischenDiagnostik-FHIR.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-ZuweisungZurRadiologischenDiagnostik-FHIR"
      },
      "name" : "Zuweisung zur radiologischen Diagnostik",
      "description" : "Document EPR (fullUrls of entries with ‘http’)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-ZuweisungZurRadiologischenDiagnostik.html"
      }],
      "reference" : {
        "reference" : "Composition/ZuweisungZurRadiologischenDiagnostik"
      },
      "name" : "Zuweisung zur radiologischen Diagnostik (Composition)",
      "description" : "Composition EPR with the information about the transfer in different sections",
      "exampleCanonical" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-composition"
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
        "nameUrl" : "usage-swiss-core-artifacts.html",
        "title" : "Usage of Swiss Core Artifacts",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "sct-swiss-ext.html",
        "title" : "SNOMED CT Swiss Extension",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "readable-representation-epr-docs.html",
        "title" : "Readable Representation of EPR Documents",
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
