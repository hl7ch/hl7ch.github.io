# Resource CH EMS (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-ems",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-ems/ImplementationGuide/ch.fhir.ig.ch-ems",
  "version" : "2.0.1",
  "name" : "CH_EMS",
  "title" : "CH EMS (R4)",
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
  "description" : "Implementation Guide for the Emergency Medical Service protocol",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-ems",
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
        "valueString" : "Coverage/*"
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
        "valueString" : "Encounter/*"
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
        "valueString" : "Location/*"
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
        "valueString" : "Procedure/*"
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
        "valueString" : "http://fhir.ch/ig/ch-ems/history.html"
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
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Alarm.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Alarm"
      },
      "name" : "1 Alarm",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Anamnese.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Anamnese"
      },
      "name" : "1 Anamnese",
      "description" : "Example for CH EMS Observation: Anamnesis Event",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-anamnesisevent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-ArrivalAtTarget.html"
      }],
      "reference" : {
        "reference" : "Observation/1-ArrivalAtTarget"
      },
      "name" : "1 Arrival at target",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-ArrivalOnScene.html"
      }],
      "reference" : {
        "reference" : "Observation/1-ArrivalOnScene"
      },
      "name" : "1 Arrival on scene",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-ArrivalPatient.html"
      }],
      "reference" : {
        "reference" : "Observation/1-ArrivalPatient"
      },
      "name" : "1 Arrival Patient",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-1-AspirinCardio.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/1-AspirinCardio"
      },
      "name" : "1 Aspirin Cardio",
      "description" : "Example for CH EMS MedicationStatement",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-1-AufbietendeOrganisation.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/1-AufbietendeOrganisation"
      },
      "name" : "1 Aufbietende Organisation",
      "description" : "Example for CH EMS ServiceRequest - SNZ as requesting organization (as contained organization resource)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-servicerequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-1-Baumpollen.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/1-Baumpollen"
      },
      "name" : "1 Baumpollen",
      "description" : "Example for CH EMS AllergyIntolerance - allergy to tree pollen",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-allergyintolerance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Blutdruck.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Blutdruck"
      },
      "name" : "1 Blutdruck",
      "description" : "Example for CH EMS Observation: Blood Pressure - with value and method/body site",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-bloodpressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-1-CoverageThomasMueller.html"
      }],
      "reference" : {
        "reference" : "Coverage/1-CoverageThomasMueller"
      },
      "name" : "1 Coverage Thomas Müller",
      "description" : "Example for CH EMS Coverage - with insurance (as contained organization) and insurance card number",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-DepartureFromScene.html"
      }],
      "reference" : {
        "reference" : "Observation/1-DepartureFromScene"
      },
      "name" : "1 Departure from scene",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Diagnose.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Diagnose"
      },
      "name" : "1 Diagnose",
      "description" : "Example for CH EMS Observation: Diagnosis - STEMI as probable diagnosis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-diagnosis"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Disposition.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Disposition"
      },
      "name" : "1 Disposition",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-1-Einsatz.html"
      }],
      "reference" : {
        "reference" : "Encounter/1-Einsatz"
      },
      "name" : "1 Einsatz",
      "description" : "Example for CH EMS Encounter - the mission with its details",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-encounter"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-1-Einsatzort.html"
      }],
      "reference" : {
        "reference" : "Location/1-Einsatzort"
      },
      "name" : "1 Einsatzort",
      "description" : "Example for CH EMS Location: Location and Destination - mission location with address and position (coordinates)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-location-locationdestination"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1-Einsatzprotokoll.html"
      }],
      "reference" : {
        "reference" : "Bundle/1-Einsatzprotokoll"
      },
      "name" : "1 Einsatzprotokoll",
      "description" : "Example for CH EMS Document - Use case 1 at patient handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-1-Einsatzprotokoll-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/1-Einsatzprotokoll-Composition"
      },
      "name" : "1 Einsatzprotokoll Composition",
      "description" : "Example for CH EMS Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-GCSBefund.html"
      }],
      "reference" : {
        "reference" : "Observation/1-GCSBefund"
      },
      "name" : "1 GCS Befund",
      "description" : "Example for CH EMS Observation: GCS - total score 15 (motor 6, verbal 5, eye opening 4)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-gcs"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-GCSUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/1-GCSUebergabe"
      },
      "name" : "1 GCS Uebergabe",
      "description" : "Example for CH EMS Observation: GCS - total score 15 (motor 6, verbal 5, eye opening 4)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-gcs"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationAdministration"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationAdministration-1-Infusion.html"
      }],
      "reference" : {
        "reference" : "MedicationAdministration/1-Infusion"
      },
      "name" : "1 Infusion",
      "description" : "Example for CH EMS MedicationAdministration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationadministration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-1-Medikamente.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/1-Medikamente"
      },
      "name" : "1 Medikamente",
      "description" : "Example for CH EMS AllergyIntolerance - intolerance to some medications",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-allergyintolerance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-NACAUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/1-NACAUebergabe"
      },
      "name" : "1 NACA Uebergabe",
      "description" : "Example for CH EMS Observation: NACA - III",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-naca"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1-NotarztPierreUrgentiste.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1-NotarztPierreUrgentiste"
      },
      "name" : "1 Notarzt",
      "description" : "Example for CH EMS Practitioner - emergency doctor with GLN",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-SaniInAusbildung.html"
      }],
      "reference" : {
        "reference" : "Practitioner/SaniInAusbildung"
      },
      "name" : "1 Practitioner Rettungssanitaeter in Ausbildung",
      "description" : "Example for CH EMS Practitioner - paramedic in training without GLN",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-1-NotarztPierreUrgentiste-PR.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/1-NotarztPierreUrgentiste-PR"
      },
      "name" : "1 PractitionerRole Notarzt",
      "description" : "Example for CH EMS PractitionerRole - emergency doctor with his role physician",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-1-SaniPetraMuster-PR.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/1-SaniPetraMuster-PR"
      },
      "name" : "1 PractitionerRole Rettungssanitaeterin",
      "description" : "Example for CH EMS PractitionerRole - paramedic with her role caregiver",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitionerrole"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1-Rettungsdienst.html"
      }],
      "reference" : {
        "reference" : "Organization/1-Rettungsdienst"
      },
      "name" : "1 Rettungsdienst",
      "description" : "Example for CH EMS Organization - SRZ as requested emergency service",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1-SaniPetraMuster.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1-SaniPetraMuster"
      },
      "name" : "1 Rettungssanitaeterin",
      "description" : "Example for CH EMS Practitioner - paramedic with GLN",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-1-Rettungswagen.html"
      }],
      "reference" : {
        "reference" : "Location/1-Rettungswagen"
      },
      "name" : "1 Rettungswagen",
      "description" : "Example for CH EMS Location: Ambulance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-location-ambulance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Rollout.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Rollout"
      },
      "name" : "1 Rollout",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1-InformationRecipientSpitalarzt.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1-InformationRecipientSpitalarzt"
      },
      "name" : "1 Spitalarzt as information recipient",
      "description" : "Example for CH EMS Practitioner - hospital doctor as information recipient at handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationAdministration"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationAdministration-1-Spray.html"
      }],
      "reference" : {
        "reference" : "MedicationAdministration/1-Spray"
      },
      "name" : "1 Spray",
      "description" : "Example for CH EMS MedicationAdministration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationadministration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-Symptome.html"
      }],
      "reference" : {
        "reference" : "Observation/1-Symptome"
      },
      "name" : "1 Symptom",
      "description" : "Example for CH EMS Observation: Anamnesis Symptom",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-anamnesissymptom"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1-TeamRettungsdienst.html"
      }],
      "reference" : {
        "reference" : "Organization/1-TeamRettungsdienst"
      },
      "name" : "1 Team Rettungsdienst",
      "description" : "Example for CH EMS Organization - SRZ as emergency service team",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1-TeamMemberHansTransportsanitaeter.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1-TeamMemberHansTransportsanitaeter"
      },
      "name" : "1 Teammitglied Hans Transportsanitäter",
      "description" : "Example for CH EMS Practitioner - transport paramedic with GLN as team member",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1-TeamMemberPetraMuster.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1-TeamMemberPetraMuster"
      },
      "name" : "1 Teammitglied Petra Muster",
      "description" : "Example for CH EMS Practitioner - paramedic with GLN as team member",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-1-TeamMemberPierreUrgentiste.html"
      }],
      "reference" : {
        "reference" : "Practitioner/1-TeamMemberPierreUrgentiste"
      },
      "name" : "1 Teammitglied Pierre Urgentiste",
      "description" : "Example for CH EMS Practitioner - emergency doctor with GLN as team member",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-1-ThomasMueller.html"
      }],
      "reference" : {
        "reference" : "Patient/1-ThomasMueller"
      },
      "name" : "1 Thomas Müller",
      "description" : "Example for CH EMS Patient - with detailed information and his wife as involved participant",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-1-Transport.html"
      }],
      "reference" : {
        "reference" : "Procedure/1-Transport"
      },
      "name" : "1 Transport",
      "description" : "Example for CH EMS Procedure: Transportation",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-transportation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-1-InformationRecipientUSZ.html"
      }],
      "reference" : {
        "reference" : "Organization/1-InformationRecipientUSZ"
      },
      "name" : "1 USZ as information recipient",
      "description" : "Example for CH EMS Organization - USZ as information recipient at handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-organization"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-1-Zielort.html"
      }],
      "reference" : {
        "reference" : "Location/1-Zielort"
      },
      "name" : "1 Zielort",
      "description" : "Example for CH EMS Location: Location and Destination - destination of the mission with address",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-location-locationdestination"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1-ZustandUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/1-ZustandUebergabe"
      },
      "name" : "1 Zustand Uebergabe",
      "description" : "Example for CH EMS Observation: Condition Change - improved at handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-conditionchange"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationBloodPressure12080.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationBloodPressure12080"
      },
      "name" : "120/80 mmHg",
      "description" : "Example for CH EMS Observation: Blood Pressure - with value and method",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-bloodpressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1b-DepartureFromTarget.html"
      }],
      "reference" : {
        "reference" : "Observation/1b-DepartureFromTarget"
      },
      "name" : "1b Departure from target",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-1b-Einsatzprotokoll.html"
      }],
      "reference" : {
        "reference" : "Bundle/1b-Einsatzprotokoll"
      },
      "name" : "1b Einsatzprotokoll",
      "description" : "Example for CH EMS Document - Use case 1 at operational readiness",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-1b-Einsatzprotokoll-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/1b-Einsatzprotokoll-Composition"
      },
      "name" : "1b Einsatzprotokoll Composition",
      "description" : "Example for CH EMS Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-1b-OperationalReadiness.html"
      }],
      "reference" : {
        "reference" : "Observation/1b-OperationalReadiness"
      },
      "name" : "1b Operational readiness",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-AirwaysBefund.html"
      }],
      "reference" : {
        "reference" : "Observation/2-AirwaysBefund"
      },
      "name" : "2 Airways Befund",
      "description" : "Example for CH EMS Observation: Airways - no finding",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-airways"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-Alarm.html"
      }],
      "reference" : {
        "reference" : "Observation/2-Alarm"
      },
      "name" : "2 Alarm",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-ArrivalAtTarget.html"
      }],
      "reference" : {
        "reference" : "Observation/2-ArrivalAtTarget"
      },
      "name" : "2 Arrival at target",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-ArrivalOnScene.html"
      }],
      "reference" : {
        "reference" : "Observation/2-ArrivalOnScene"
      },
      "name" : "2 Arrival on scene",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-ArrivalPatient.html"
      }],
      "reference" : {
        "reference" : "Observation/2-ArrivalPatient"
      },
      "name" : "2 Arrival Patient",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-2-AufbietendeOrganisation.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/2-AufbietendeOrganisation"
      },
      "name" : "2 Aufbietende Organisation",
      "description" : "Example for CH EMS ServiceRequest - SNZ as requesting organization (as contained organization resource)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-servicerequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-AVPUBefund.html"
      }],
      "reference" : {
        "reference" : "Observation/2-AVPUBefund"
      },
      "name" : "2 AVPU Befund",
      "description" : "Example for CH EMS Observation: AVPU - level of responsiveness (AVPU) = V",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-avpu"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-DepartureFromScene.html"
      }],
      "reference" : {
        "reference" : "Observation/2-DepartureFromScene"
      },
      "name" : "2 Departure from scene",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-Diagnose.html"
      }],
      "reference" : {
        "reference" : "Observation/2-Diagnose"
      },
      "name" : "2 Diagnose",
      "description" : "Example for CH EMS Observation: Diagnosis - stroke as probable diagnosis",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-diagnosis"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-Disposition.html"
      }],
      "reference" : {
        "reference" : "Observation/2-Disposition"
      },
      "name" : "2 Disposition",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-2-Einsatz.html"
      }],
      "reference" : {
        "reference" : "Encounter/2-Einsatz"
      },
      "name" : "2 Einsatz",
      "description" : "Example for CH EMS Encounter - the mission with its details",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-encounter"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-2-Einsatzort.html"
      }],
      "reference" : {
        "reference" : "Location/2-Einsatzort"
      },
      "name" : "2 Einsatzort",
      "description" : "Example for CH EMS Location: Location and Destination - mission location with address",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-location-locationdestination"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2-Einsatzprotokoll.html"
      }],
      "reference" : {
        "reference" : "Bundle/2-Einsatzprotokoll"
      },
      "name" : "2 Einsatzprotokoll",
      "description" : "Example for CH EMS Document - Use case 2 at patient handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2-Einsatzprotokoll-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2-Einsatzprotokoll-Composition"
      },
      "name" : "2 Einsatzprotokoll Composition",
      "description" : "Example for CH EMS Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-GCSBefund.html"
      }],
      "reference" : {
        "reference" : "Observation/2-GCSBefund"
      },
      "name" : "2 GCS Befund",
      "description" : "Example for CH EMS Observation: GCS - total score 9 (motor 3, verbal 3, eye opening 3)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-gcs"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-GCSUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/2-GCSUebergabe"
      },
      "name" : "2 GCS Uebergabe",
      "description" : "Example for CH EMS Observation: GCS - total score 10 (motor 3, verbal 4, eye opening 3)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-gcs"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-NACAUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/2-NACAUebergabe"
      },
      "name" : "2 NACA Uebergabe",
      "description" : "Example for CH EMS Observation: NACA - III",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-naca"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-2-PatientUnbekannt.html"
      }],
      "reference" : {
        "reference" : "Patient/2-PatientUnbekannt"
      },
      "name" : "2 Patient unbekannt",
      "description" : "Example for CH EMS Patient - unknown patient without name and date of birth",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-Rollout.html"
      }],
      "reference" : {
        "reference" : "Observation/2-Rollout"
      },
      "name" : "2 Rollout",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2-ZustandUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/2-ZustandUebergabe"
      },
      "name" : "2 Zustand Uebergabe",
      "description" : "Example for CH EMS Observation: Condition Change - improved at handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-conditionchange"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2b-DepartureFromTarget.html"
      }],
      "reference" : {
        "reference" : "Observation/2b-DepartureFromTarget"
      },
      "name" : "2b Departure from target",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-2b-Einsatzprotokoll.html"
      }],
      "reference" : {
        "reference" : "Bundle/2b-Einsatzprotokoll"
      },
      "name" : "2b Einsatzprotokoll",
      "description" : "Example for CH EMS Document - Use case 2 at operational readiness",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-2b-Einsatzprotokoll-Composition.html"
      }],
      "reference" : {
        "reference" : "Composition/2b-Einsatzprotokoll-Composition"
      },
      "name" : "2b Einsatzprotokoll Composition",
      "description" : "Example for CH EMS Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-2b-OperationalReadiness.html"
      }],
      "reference" : {
        "reference" : "Observation/2b-OperationalReadiness"
      },
      "name" : "2b Operational readiness",
      "description" : "Example for CH EMS Observation: Mission Time Status",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-missiontimestatus"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationAdministration"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationAdministration-MedAdminFentanyl.html"
      }],
      "reference" : {
        "reference" : "MedicationAdministration/MedAdminFentanyl"
      },
      "name" : "Administration Fentanyl",
      "description" : "Example for CH EMS MedicationAdministration",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationadministration"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "AllergyIntolerance-AllergyIntoleranceGrassPollen.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/AllergyIntoleranceGrassPollen"
      },
      "name" : "Allergy Grass Pollen",
      "description" : "Example for CH EMS AllergyIntolerance - allergy to grass pollen",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-allergyintolerance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationBloodPressure.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationBloodPressure"
      },
      "name" : "Blood Pressure without value",
      "description" : "Example for CH EMS Observation: Heart Rate - without value (data absent reason) and with method",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-bloodpressure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationHeartRateBradycardia.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationHeartRateBradycardia"
      },
      "name" : "Bradycardia",
      "description" : "Example for CH EMS Observation: Heart Rate - without value (data absent reason), with interpretation and method",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-heartrate"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-CardiacArrestBefund.html"
      }],
      "reference" : {
        "reference" : "Observation/CardiacArrestBefund"
      },
      "name" : "Cardiac Arrest Befund",
      "description" : "Example for CH EMS Observation: Cardiac Arrest - yes",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-cardiacarrest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-allergyintolerance.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-allergyintolerance"
      },
      "name" : "CH EMS AllergyIntolerance",
      "description" : "This profile constrains the AllergyIntolerance resource for representing the allergies and intolerances.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-codeableconcept.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-codeableconcept"
      },
      "name" : "CH EMS CodeableConcept",
      "description" : "This profile constrains the CodeableConcept data type.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-coding.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-coding"
      },
      "name" : "CH EMS Coding",
      "description" : "This profile constrains the Coding data type.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-composition"
      },
      "name" : "CH EMS Composition",
      "description" : "This profile constrains the Composition resource for representing the first entry in the CH EMS Document.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-coverage.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-coverage"
      },
      "name" : "CH EMS Coverage",
      "description" : "This profile constrains the Coverage resource for representing the insurance information of the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-device.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-device"
      },
      "name" : "CH EMS Device",
      "description" : "This profile constrains the Device resource for representing aids and their owner.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-document"
      },
      "name" : "CH EMS Document",
      "description" : "This profile constrains the Bundle resource for representing the emergency medical service protocol.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-encounter.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-encounter"
      },
      "name" : "CH EMS Encounter",
      "description" : "This profile constrains the Encounter resource for representing the mission with its details.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-disinfection.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-disinfection"
      },
      "name" : "CH EMS Extension: Disinfection",
      "description" : "Extension to define the disinfection of the ambulance.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-emergencydoctorsystem.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-emergencydoctorsystem"
      },
      "name" : "CH EMS Extension: Emergency Doctor System",
      "description" : "Extension to define the system (residential, pick-up, rendez-vous) with the emergency doctor.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-identification.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-identification"
      },
      "name" : "CH EMS Extension: Identification",
      "description" : "Extension to define the medium and the source for the identification of the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-laterality.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-laterality"
      },
      "name" : "CH EMS Extension: Laterality",
      "description" : "Extension to define the side of the affected body region.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-owner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-owner"
      },
      "name" : "CH EMS Extension: Owner",
      "description" : "Extension to define the owner of a device (e.g. aid).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-performer-qualification.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-performer-qualification"
      },
      "name" : "CH EMS Extension: Performer Qualification",
      "description" : "Extension to define the qualification of the person(s) who performed the pretreatment before the arrival of the emergency medical service, e.g. a layperson, a first responder or a healthcare professional. The qualification is coded from the IVR Pretreatment value set. This extension does not duplicate Procedure.performer: Procedure.performer references the concrete actor (e.g. Practitioner, Organization), whereas this extension only classifies the performer by qualification, as the individual performer is usually not known or not documented in the EMS protocol.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-personrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-personrole"
      },
      "name" : "CH EMS Extension: Person Role",
      "description" : "Extension to define the role of the involved participant.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-teamrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-teamrole"
      },
      "name" : "CH EMS Extension: Team Role",
      "description" : "Extension to define the role of the team member.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-urgencyadequate.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-urgencyadequate"
      },
      "name" : "CH EMS Extension: Urgency Adequate",
      "description" : "Extension to define if the urgency (of SNZ) was adequate.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-valuablespatient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-valuablespatient"
      },
      "name" : "CH EMS Extension: Valuables Patient",
      "description" : "Extension to define the valuables of a patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-ext-violence.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-ext-violence"
      },
      "name" : "CH EMS Extension: Violence",
      "description" : "Extension to define possible violence against emergency services team.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-location-ambulance.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-location-ambulance"
      },
      "name" : "CH EMS Location: Ambulance",
      "description" : "This profile constrains the Location resource for representing the ambulance with its type.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-location-locationdestination.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-location-locationdestination"
      },
      "name" : "CH EMS Location: Location and Destination",
      "description" : "This profile constrains the Location resource for representing the location and the destination of the mission, either as physical location (address) or geographic location (position).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-medication.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-medication"
      },
      "name" : "CH EMS Medication",
      "description" : "This profile constrains the Medication resource for representing the medication for the purpose of making statements about use and administering.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-medicationadministration.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-medicationadministration"
      },
      "name" : "CH EMS MedicationAdministration",
      "description" : "This profile constrains the MedicationAdministration resource for representing an administration of a medication to a patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-medicationstatement.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-medicationstatement"
      },
      "name" : "CH EMS MedicationStatement",
      "description" : "This profile constrains the MedicationStatement resource for representing a record of a medication that is being consumed by a patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource:abstract"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation"
      },
      "name" : "CH EMS Observation (Base)",
      "description" : "This abstract profile constrains the Observation resource to define the requirements for all specialized CH EMS Observation profiles. It is not intended to be instantiated directly.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-airways.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-airways"
      },
      "name" : "CH EMS Observation: Airways",
      "description" : "This profile constrains the Observation resource for representing the findings of the airways.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-anamnesisevent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-anamnesisevent"
      },
      "name" : "CH EMS Observation: Anamnesis Event",
      "description" : "This profile constrains the Observation resource for representing the anamnestic event description.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-anamnesissymptom.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-anamnesissymptom"
      },
      "name" : "CH EMS Observation: Anamnesis Symptom",
      "description" : "This profile constrains the Observation resource for representing the anamnestic symptom description.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-avpu.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-avpu"
      },
      "name" : "CH EMS Observation: AVPU",
      "description" : "This profile constrains the Observation resource for representing the level of responsiveness according to the AVPU (alert, voice, pain, unresponsive) scheme.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-bloodpressure.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-bloodpressure"
      },
      "name" : "CH EMS Observation: Blood Pressure",
      "description" : "This profile constrains the Observation resource for representing the blood pressure (systolic and diastolic), incl. method.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-breathing.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-breathing"
      },
      "name" : "CH EMS Observation: Breathing",
      "description" : "This profile constrains the Observation resource for representing the findings of the breathing.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-cardiacarrest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-cardiacarrest"
      },
      "name" : "CH EMS Observation: Cardiac Arrest",
      "description" : "This profile constrains the Observation resource for representing or a cardiac arrest.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-coldexposure.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-coldexposure"
      },
      "name" : "CH EMS Observation: Cold Exposure",
      "description" : "This profile constrains the Observation resource for representing the degree of frostbite through cold exposure.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-conditionchange.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-conditionchange"
      },
      "name" : "CH EMS Observation: Condition Change",
      "description" : "This profile constrains the Observation resource for representing the change of condition when the patient is handed over.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-deathmanner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-deathmanner"
      },
      "name" : "CH EMS Observation: Death Manner",
      "description" : "This profile constrains the Observation resource for representing the manner of death.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-diagnosis.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-diagnosis"
      },
      "name" : "CH EMS Observation: Diagnosis",
      "description" : "This profile constrains the Observation resource for representing the diagnosis; as a probable diagnosis, differential diagnosis, etc. The diagnosis is coded according to the IVR diagnosis list and/or with an ICD-10 code. For an injury, the body region is recorded in `bodySite`, with the side of the body as extension; an injury of several body regions is represented by one Observation per body region.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-gcs.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-gcs"
      },
      "name" : "CH EMS Observation: GCS",
      "description" : "This profile constrains the Observation resource for representing the GCS (Glasgow Coma Scale).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-heartrate.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-heartrate"
      },
      "name" : "CH EMS Observation: Heart Rate",
      "description" : "This profile constrains the Observation resource for representing the heart rate, incl. interpretation and method.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-heatexposure.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-heatexposure"
      },
      "name" : "CH EMS Observation: Heat Exposure",
      "description" : "This profile constrains the Observation resource for representing the degree of burn through heat exposure.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-missiontimestatus.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-missiontimestatus"
      },
      "name" : "CH EMS Observation: Mission Time Status",
      "description" : "This profile constrains the Observation resource for representing the various mission times with their specific status, e.g. alarm, arrival at patient, handover patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-naca.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-naca"
      },
      "name" : "CH EMS Observation: NACA",
      "description" : "This profile constrains the Observation resource for representing the injury severity using the NACA score.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-pupilshape.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-pupilshape"
      },
      "name" : "CH EMS Observation: Pupil Shape",
      "description" : "This profile constrains the Observation resource for representing the pupil shape.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-pupilsize.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-pupilsize"
      },
      "name" : "CH EMS Observation: Pupil Size",
      "description" : "This profile constrains the Observation resource for representing the size of the pupil.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-statuspriority.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-statuspriority"
      },
      "name" : "CH EMS Observation: Status Priority",
      "description" : "This profile constrains the Observation resource for representing the status of the priority (green, yellow, red).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-observation-stroke-fast.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-observation-stroke-fast"
      },
      "name" : "CH EMS Observation: Stroke/FAST",
      "description" : "This profile constrains the Observation resource for representing the FAST (face, arm, speech, time) test in the context of a stroke examination.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-organization.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-organization"
      },
      "name" : "CH EMS Organization",
      "description" : "This profile constrains the Organization resource for representing organizations involved in the emergency chain, e.g. emergency services.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-patient.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-patient"
      },
      "name" : "CH EMS Patient",
      "description" : "This profile constrains the Patient resource for representing patient information and information about any participants involved.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-practitioner.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-practitioner"
      },
      "name" : "CH EMS Practitioner",
      "description" : "This profile constrains the Practitioner resource for representing practitioners involved in the emergency chain, e.g. paramedic (in training), transport paramedic, emergency doctor.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-practitionerrole.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-practitionerrole"
      },
      "name" : "CH EMS PractitionerRole",
      "description" : "This profile constrains the PractitionerRole resource for representing practitioners involved with the roles they perform, e.g. physician, caregiver.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure"
      },
      "name" : "CH EMS Procedure (Base)",
      "description" : "This profile constrains the Procedure resource to define the requirements for all specialized CH EMS Procedure profiles.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure-airways.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure-airways"
      },
      "name" : "CH EMS Procedure: Airways",
      "description" : "This profile constrains the Procedure resource for representing the airways procedures.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure-breathing.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure-breathing"
      },
      "name" : "CH EMS Procedure: Breathing",
      "description" : "This profile constrains the Procedure resource for representing the breathing procedures.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure-precautionsinfection.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure-precautionsinfection"
      },
      "name" : "CH EMS Procedure: Precautions Infection",
      "description" : "This profile constrains the Procedure resource for representing the precautions personnel when infectious mission/transport.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure-pretreatment.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure-pretreatment"
      },
      "name" : "CH EMS Procedure: Pretreatment",
      "description" : "This profile constrains the Procedure resource for representing the pretreatment procedures.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure-transportation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure-transportation"
      },
      "name" : "CH EMS Procedure: Transportation",
      "description" : "This profile constrains the Procedure resource for representing the details of patient positioning and the used recovery aids.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-procedure-woundtreatment.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-procedure-woundtreatment"
      },
      "name" : "CH EMS Procedure: Wound Treatment",
      "description" : "This profile constrains the Procedure resource for representing the treatment of a wound.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:complex-type"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-quantity.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-quantity"
      },
      "name" : "CH EMS Quantity",
      "description" : "This profile constrains the Quantity data type.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-ems-servicerequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-ems-servicerequest"
      },
      "name" : "CH EMS ServiceRequest",
      "description" : "This profile constrains the ServiceRequest resource for representing the requesting organization and further mission details. The requesting organization can either be contained in the ServiceRequest or be a separate entry in the document Bundle.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-DiagnoseFraktur.html"
      }],
      "reference" : {
        "reference" : "Observation/DiagnoseFraktur"
      },
      "name" : "Diagnose Fraktur",
      "description" : "Example for CH EMS Observation: Diagnosis - closed fracture of the left forearm as working diagnosis, with the body region and the side of the injury",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-diagnosis"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationBreathingDyspnea.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationBreathingDyspnea"
      },
      "name" : "Dyspnea",
      "description" : "Example for CH EMS Observation: Breathing",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-breathing"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsAdministrative2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsAdministrative2Fhir"
      },
      "name" : "EMS Administrative to FHIR Mapping",
      "description" : "This map shows how the administrative section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsAnamnesis2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsAnamnesis2Fhir"
      },
      "name" : "EMS Anamnesis to FHIR Mapping",
      "description" : "This map shows how the anamnesis section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsAnnotation2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsAnnotation2Fhir"
      },
      "name" : "EMS Annotation to FHIR Mapping",
      "description" : "This map shows how the mission section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsDiagnosis2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsDiagnosis2Fhir"
      },
      "name" : "EMS Diagnosis to FHIR Mapping",
      "description" : "This map shows how the diagnosis section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsEventOfDeath2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsEventOfDeath2Fhir"
      },
      "name" : "EMS Event of Death to FHIR Mapping",
      "description" : "This map shows how the event of death section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsFindings2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsFindings2Fhir"
      },
      "name" : "EMS Findings to FHIR Mapping",
      "description" : "This map shows how the findings section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsHandover2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsHandover2Fhir"
      },
      "name" : "EMS Handover to FHIR Mapping",
      "description" : "This map shows how the handover section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsMission2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsMission2Fhir"
      },
      "name" : "EMS Mission to FHIR Mapping",
      "description" : "This map shows how the mission section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsPatient2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsPatient2Fhir"
      },
      "name" : "EMS Patient to FHIR Mapping",
      "description" : "This map shows how the patient section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsPretreatment2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsPretreatment2Fhir"
      },
      "name" : "EMS Pretreatment to FHIR Mapping",
      "description" : "This map shows how the pretreatment section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsProcedures2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsProcedures2Fhir"
      },
      "name" : "EMS Procedures to FHIR Mapping",
      "description" : "This map shows how the procedures section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:logical"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-logicalmodel-ems-protocol.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/logicalmodel-ems-protocol"
      },
      "name" : "EMS Protocol",
      "description" : "The logical model represents the Emergency Medical Service protocol as an abstract data model. The data elements defined in this model are mapped to the FHIR document structure.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ConceptMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ConceptMap-EmsTransport2Fhir.html"
      }],
      "reference" : {
        "reference" : "ConceptMap/EmsTransport2Fhir"
      },
      "name" : "EMS Transport to FHIR Mapping",
      "description" : "This map shows how the transport section from the EMS Protocol is represented using FHIR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-EncounterExample.html"
      }],
      "reference" : {
        "reference" : "Encounter/EncounterExample"
      },
      "name" : "Example Encounter",
      "description" : "Example for CH EMS Encounter - the mission (primary mission) with its details (e.g. pick-up emergency doctor, with siren (but not adequate/necessary), valuables patient, violence)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-encounter"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-PatientExample.html"
      }],
      "reference" : {
        "reference" : "Patient/PatientExample"
      },
      "name" : "Example Patient",
      "description" : "Example for CH EMS Patient",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-LocationAmbulance.html"
      }],
      "reference" : {
        "reference" : "Location/LocationAmbulance"
      },
      "name" : "Helicopter Ambulance",
      "description" : "Example for CH EMS Location: Ambulance",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-location-ambulance"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-ProcedureAirwaysIntubation.html"
      }],
      "reference" : {
        "reference" : "Procedure/ProcedureAirwaysIntubation"
      },
      "name" : "Intubation",
      "description" : "Example for CH EMS Procedure: Airways",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-airways"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-ambulanceType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-ambulanceType"
      },
      "name" : "IVR Ambulance Type",
      "description" : "List of possible rescue devices.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-pressureMethod.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-pressureMethod"
      },
      "name" : "IVR Blood Pressure Method",
      "description" : "List of methods for measuring the blood pressure.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-bodyRegion.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-bodyRegion"
      },
      "name" : "IVR Body Region",
      "description" : "List of the body regions of the IVR diagnosis list. The body region is recorded in addition to a traumatological diagnosis (type of injury), e.g. closed fracture of the forearm. Where a SNOMED CT body structure fits, the body region is coded with SNOMED CT; otherwise it is an IVR code.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-IVR.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/IVR"
      },
      "name" : "IVR Codes",
      "description" : "Code system containing concepts defined by IVR.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-coldExposure.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-coldExposure"
      },
      "name" : "IVR Cold Exposure",
      "description" : "List of possible degrees of frostbite.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-deathManner.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-deathManner"
      },
      "name" : "IVR Death Manner",
      "description" : "List of possible causes of death.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-diagnosis.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-diagnosis"
      },
      "name" : "IVR Diagnosis",
      "description" : "List of the IVR diagnoses (working diagnoses of the emergency medical service), as a parallel possibility to the ICD-10 code. Where a SNOMED CT concept fits, the diagnosis is coded with SNOMED CT; otherwise it is an IVR code. The IVR list groups the diagnoses in four levels (type, localisation, IVR-IAS grouping, leading symptom and working diagnosis); this value set contains the diagnoses of level 4. The body region of an injury is not part of the diagnosis, it is recorded separately with the value set IVR Body Region.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-diagType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-diagType"
      },
      "name" : "IVR Diagnosis Type",
      "description" : "List of types of diagnosis.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-emergDoctSystem.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-emergDoctSystem"
      },
      "name" : "IVR Emergency Doctor System",
      "description" : "List of types of emergency doctor systems.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-event.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-event"
      },
      "name" : "IVR Event",
      "description" : "List of types of emergency events.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-eyeForm.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-eyeForm"
      },
      "name" : "IVR Eye Form",
      "description" : "List of shapes of the pupils.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-findingsAirway.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-findingsAirway"
      },
      "name" : "IVR Findings Airway",
      "description" : "List of findings on the condition of the airways.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-formation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-formation"
      },
      "name" : "IVR Formation",
      "description" : "List of the formation of rescue personnel.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-gcs-augenoeffnung.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-gcs-augenoeffnung"
      },
      "name" : "IVR GCS Eye Opening",
      "description" : "List of GCS observations of the eye opening.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-gcsMotoric.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-gcsMotoric"
      },
      "name" : "IVR GCS Motoric Response",
      "description" : "List of GCS observations of the motoric response.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-gcsVerbal.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-gcsVerbal"
      },
      "name" : "IVR GCS Verbal Response",
      "description" : "List of GCS observations of the verbal response.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-heatExposure.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-heatExposure"
      },
      "name" : "IVR Heat Exposure",
      "description" : "List of degrees of burning.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-hospitalPriority.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-hospitalPriority"
      },
      "name" : "IVR Hospital Priority",
      "description" : "List of priorities for hospital admission.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-idMedium.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-idMedium"
      },
      "name" : "IVR Identification Medium",
      "description" : "List of identification medium.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-idSource.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-idSource"
      },
      "name" : "IVR Identification Source",
      "description" : "List of persons who identified the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-InfectPersPrecaution.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-InfectPersPrecaution"
      },
      "name" : "IVR Infection Transport Precaution Personnel",
      "description" : "List of precautions to be taken by staff when transporting infected persons.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-intensity.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-intensity"
      },
      "name" : "IVR Intensity",
      "description" : "List of pulse strengths.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-laterality.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-laterality"
      },
      "name" : "IVR Laterality",
      "description" : "List of laterality codes",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-locationType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-locationType"
      },
      "name" : "IVR Location Type",
      "description" : "List of types of event locations.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-missionTimeRole.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-missionTimeRole"
      },
      "name" : "IVR Mission Time Role",
      "description" : "List of defined status times.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-missionType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-missionType"
      },
      "name" : "IVR Mission Type",
      "description" : "List of types of the missions.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-NACA.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-NACA"
      },
      "name" : "IVR NACA",
      "description" : "List of NACA score states.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-offender.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-offender"
      },
      "name" : "IVR Offender",
      "description" : "List of types of attackers on the rescue staff.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-actRespiOwner.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-actRespiOwner"
      },
      "name" : "IVR Owner",
      "description" : "List of owners of tools.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-personRole.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-personRole"
      },
      "name" : "IVR Person Role",
      "description" : "List of roles of other persons involved in the event or in connection with the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-preTreatment.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-preTreatment"
      },
      "name" : "IVR Pretreatment",
      "description" : "List of types of persons who performed pretreatment.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-preTreatType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-preTreatType"
      },
      "name" : "IVR Pretreatment Type",
      "description" : "List of types of pretreatment.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-procAirType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-procAirType"
      },
      "name" : "IVR Procedure Airway Type",
      "description" : "List of procedures for securing the airway.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-pulseMethod.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-pulseMethod"
      },
      "name" : "IVR Pulse Method",
      "description" : "List of methods for assessing heart function.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-pulesResult.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-pulesResult"
      },
      "name" : "IVR Pulse Result",
      "description" : "List of pulse findings.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-actRecovAid.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-actRecovAid"
      },
      "name" : "IVR Recovery Aid",
      "description" : "List of tools used during the rescue and transportation of the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-respirationObservation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-respirationObservation"
      },
      "name" : "IVR Respiration Observation",
      "description" : "List of findings in the assessment of breathing.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-result.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-result"
      },
      "name" : "IVR Result",
      "description" : "List of effects of procedures on the patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-size.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-size"
      },
      "name" : "IVR Size",
      "description" : "List of the size of an object compared to normal.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-IVR-sct-supplement.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/IVR-sct-supplement"
      },
      "name" : "IVR SNOMED CT Translations",
      "description" : "Code system supplement with the German, French and Italian terms of the SNOMED CT concepts used in the IVR value sets. It contains the terms that the SNOMED CT Swiss Edition does not provide: the concept has no term in the language yet, or the IVR term differs from the preferred term of the Swiss Edition. For all other concepts and languages the preferred term of the Swiss Edition applies.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-symptom.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-symptom"
      },
      "name" : "IVR Symptom",
      "description" : "List of symptoms of a patient.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-teamRole.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-teamRole"
      },
      "name" : "IVR Team Role",
      "description" : "List of the crew member's role.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-bedding.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-bedding"
      },
      "name" : "IVR Transport Bedding",
      "description" : "List of possible positions of the patient during the mission.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-transReason.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-transReason"
      },
      "name" : "IVR Transport Reason",
      "description" : "List of triggers for a mission.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-transDisinfection.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-transDisinfection"
      },
      "name" : "IVR Transport Unit Disinfection",
      "description" : "List of methods for cleaning and disinfecting the rescue device.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-urgency.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-urgency"
      },
      "name" : "IVR Urgency",
      "description" : "List of the mission's priorities.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-urgency-adequate.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-urgency-adequate"
      },
      "name" : "IVR Urgency Adequate",
      "description" : "List of assessments of the priority of the mission set by the emergency call center.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-valType.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-valType"
      },
      "name" : "IVR Valuables Type",
      "description" : "List of types of the patient's valuables.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-ventilation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-ventilation"
      },
      "name" : "IVR Ventilation",
      "description" : "List of types of artificial respiration.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-vigilanzAvpu.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-vigilanzAvpu"
      },
      "name" : "IVR Vigilanz (AVPU)",
      "description" : "List of the states of vigilance of a patient (AVPU).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-violenceForm.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-violenceForm"
      },
      "name" : "IVR Violence Form",
      "description" : "List of types of violence against ambulance personnel.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-violenceResult.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-violenceResult"
      },
      "name" : "IVR Violence Result",
      "description" : "List of the consequences of violence against emergency service personnel.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-woundTreat.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-woundTreat"
      },
      "name" : "IVR Wound Treatment",
      "description" : "List of wound treatment types.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-IVR-VS-yesNoUnknown.html"
      }],
      "reference" : {
        "reference" : "ValueSet/IVR-VS-yesNoUnknown"
      },
      "name" : "IVR Yes/No/Unknown",
      "description" : "List of answers (yes/no/unknown).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationDeathManner.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationDeathManner"
      },
      "name" : "Natural Death",
      "description" : "Example for CH EMS Observation: Death Manner",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-deathmanner"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationPupilSizeNormal.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationPupilSizeNormal"
      },
      "name" : "Normal Pupil Size",
      "description" : "Example for CH EMS Observation: Pupil Size",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-pupilsize"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-ProcedureWoundTreatment.html"
      }],
      "reference" : {
        "reference" : "Procedure/ProcedureWoundTreatment"
      },
      "name" : "Patch",
      "description" : "Example for CH EMS Procedure: Wound Treatment",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-woundtreatment"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationPupilShapeRound.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationPupilShapeRound"
      },
      "name" : "Pupil Round",
      "description" : "Example for CH EMS Observation: Pupil Shape",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-pupilshape"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationSecondDegreeBurn.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationSecondDegreeBurn"
      },
      "name" : "Second-degree Burn",
      "description" : "Example for CH EMS Observation: Heat Exposure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-heatexposure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationSecondDegreeFrostbite.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationSecondDegreeFrostbite"
      },
      "name" : "Second-degree Frostbite",
      "description" : "Example for CH EMS Observation: Cold Exposure",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-coldexposure"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-StatusPrioUebergabe.html"
      }],
      "reference" : {
        "reference" : "Observation/StatusPrioUebergabe"
      },
      "name" : "Status Priorität Übergabe",
      "description" : "Example for CH EMS Observation: Status Priority - yellow at handover",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-statuspriority"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-StrokeBefund.html"
      }],
      "reference" : {
        "reference" : "Observation/StrokeBefund"
      },
      "name" : "Stroke Befund",
      "description" : "Example for CH EMS Observation: Stroke/FAST - face drooping right, arm weakness no, speech unknown at 12:25 on 10th December 2016",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-stroke-fast"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-ProcedurePrecautionsInfectionMask.html"
      }],
      "reference" : {
        "reference" : "Procedure/ProcedurePrecautionsInfectionMask"
      },
      "name" : "Surgical Face Mask",
      "description" : "Example for CH EMS Procedure: Precautions Infection",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-precautionsinfection"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Observation-ObservationHeartRateTachycardia.html"
      }],
      "reference" : {
        "reference" : "Observation/ObservationHeartRateTachycardia"
      },
      "name" : "Tachycardia",
      "description" : "Example for CH EMS Observation: Heart Rate - with value, interpretation and method",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-heartrate"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationStatement"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "MedicationStatement-MedStatTriatec.html"
      }],
      "reference" : {
        "reference" : "MedicationStatement/MedStatTriatec"
      },
      "name" : "Taking Triatec",
      "description" : "Example for CH EMS MedicationStatement",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationstatement"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-ProcedureTransportation.html"
      }],
      "reference" : {
        "reference" : "Procedure/ProcedureTransportation"
      },
      "name" : "Transportation",
      "description" : "Example for CH EMS Procedure: Transportation - laying with spine board and vacuum pillow",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-transportation"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-ProcedureBreathingVentilated.html"
      }],
      "reference" : {
        "reference" : "Procedure/ProcedureBreathingVentilated"
      },
      "name" : "Ventilated",
      "description" : "Example for CH EMS Procedure: Breathing",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-breathing"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Device"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Device-Device.html"
      }],
      "reference" : {
        "reference" : "Device/Device"
      },
      "name" : "Ventilator",
      "description" : "Example for CH EMS Device",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-device"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Procedure-Vorbehandlung.html"
      }],
      "reference" : {
        "reference" : "Procedure/Vorbehandlung"
      },
      "name" : "Vorbehandlung",
      "description" : "Example for CH EMS Procedure: Pretreatment",
      "exampleCanonical" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-pretreatment"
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
        "nameUrl" : "index-german.html",
        "title" : "Home (DE)",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "index-french.html",
        "title" : "Home (FR)",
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
        "nameUrl" : "logicalmodel.html",
        "title" : "Logical Model",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "document.html",
        "title" : "FHIR Document (Bundle)",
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
