# ALIS Diagnosis to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS Diagnosis to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirDiagnosis",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirDiagnosis",
  "version" : "1.0.0",
  "name" : "Alis2FhirDiagnosis",
  "title" : "ALIS Diagnosis to FHIR Mapping",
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
  "description" : "Mapping of the ALIS Diagnosis logical model to the FHIR Condition profile.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Diagnosis",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-condition",
    "element" : [{
      "code" : "Diagnosis.diagnosisCode",
      "target" : [{
        "code" : "Condition.code.coding.code",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Diagnosis.diagnosisSystem",
      "target" : [{
        "code" : "Condition.code.coding.system",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Diagnosis.diagnosisVersion",
      "target" : [{
        "code" : "Condition.code.coding.version",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Diagnosis.diagnosisConfidential",
      "target" : [{
        "code" : "Condition.extension:DiagnosisConfidential",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Diagnosis.onSetDateTime",
      "target" : [{
        "code" : "Condition.onset[x]:onsetDateTime",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Diagnosis.laterality",
      "target" : [{
        "code" : "Condition.bodySite",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
