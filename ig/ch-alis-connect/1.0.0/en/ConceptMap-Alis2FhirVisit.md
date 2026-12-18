# ALIS Visit to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS Visit to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirVisit",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirVisit",
  "version" : "1.0.0",
  "name" : "Alis2FhirVisit",
  "title" : "ALIS Visit to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "Mapping of the ALIS Visit logical model to the FHIR Encounter, Patient and ChargeItem profiles.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-encounter",
    "element" : [{
      "code" : "Visit",
      "target" : [{
        "code" : "Encounter",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.visitNumber",
      "target" : [{
        "code" : "Encounter.identifier.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.terminationVisit",
      "target" : [{
        "code" : "Encounter.extension:Termination",
        "equivalence" : "wider"
      }]
    },
    {
      "code" : "Visit.terminationReason",
      "target" : [{
        "code" : "Encounter.extension:Termination",
        "equivalence" : "wider"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-patient",
    "element" : [{
      "code" : "Visit.patientID",
      "target" : [{
        "code" : "Patient.identifier:LocalPid.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.patientName",
      "target" : [{
        "code" : "Patient.name.family",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.patientGivenName",
      "target" : [{
        "code" : "Patient.name.given",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.patientGender",
      "target" : [{
        "code" : "Patient.gender",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.patientBirthDate",
      "target" : [{
        "code" : "Patient.birthDate",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem",
    "element" : [{
      "code" : "Visit.service",
      "target" : [{
        "code" : "ChargeItem",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-termination",
    "element" : [{
      "code" : "Visit.terminationVisit",
      "target" : [{
        "code" : "Extension.extension:TerminationVisit.value[x]:valueDate",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Visit.terminationReason",
      "target" : [{
        "code" : "Extension.extension:TerminationReason.value[x]:valueString",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
