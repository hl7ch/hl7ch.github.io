# CH Core ImmunizationRecommendation Example - CH Core (R4) v7.0.0

## Example ImmunizationRecommendation: CH Core ImmunizationRecommendation Example

Profile: [CH Core Immunization Recommendation](StructureDefinition-ch-core-immunization-recommendation.md)

**patient**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-ImmunizationPatientExample.md)

**date**: 2021-06-01 00:00:00+0200

**authority**: [Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)](Organization-ImmunizationOrganizationExample.md)

> **recommendation****Indication Code**: 12345.01**vaccineCode**: Administration of vaccine product containing only Hepatitis A virus antigen (procedure)**targetDisease**: Viral hepatitis, type A (disorder)**forecastStatus**: Due**forecastReason**: Empfohlene Impfungen für Risikogruppen

### DateCriterions

| | | |
| :--- | :--- | :--- |
| - | **Code** | **Value** |
| * | Date vaccine due | 2021-06-01 00:00:00+0200 |




## Resource Content

```json
{
  "resourceType" : "ImmunizationRecommendation",
  "id" : "CHCoreImmunizationRecommendationExample",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-immunization-recommendation"]
  },
  "patient" : {
    "reference" : "Patient/ImmunizationPatientExample"
  },
  "date" : "2021-06-01T00:00:00+02:00",
  "authority" : {
    "reference" : "Organization/ImmunizationOrganizationExample"
  },
  "recommendation" : [{
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-epl-regulated-authorization-limitation-indication-code",
      "valueString" : "12345.01"
    }],
    "vaccineCode" : [{
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "243789007",
        "display" : "Administration of vaccine product containing only Hepatitis A virus antigen (procedure)"
      }]
    }],
    "targetDisease" : {
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "40468003",
        "display" : "Viral hepatitis, type A (disorder)"
      }]
    },
    "forecastStatus" : {
      "coding" : [{
        "system" : "http://terminology.hl7.org/CodeSystem/immunization-recommendation-status",
        "code" : "due"
      }]
    },
    "forecastReason" : [{
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-recommendation-categories-cs",
        "code" : "41503",
        "display" : "Empfohlene Impfungen für Risikogruppen"
      }]
    }],
    "dateCriterion" : [{
      "code" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "30980-7",
          "display" : "Date vaccine due"
        }]
      },
      "value" : "2021-06-01T00:00:00+02:00"
    }]
  }]
}

```
