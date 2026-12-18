# EMS Anamnesis to FHIR Mapping - CH EMS (R4) v2.0.0

## ConceptMap: EMS Anamnesis to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsAnamnesis2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsAnamnesis2Fhir",
  "version" : "2.0.0",
  "name" : "EmsAnamnesis2Fhir",
  "title" : "EMS Anamnesis to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:45:43+00:00",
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
  "description" : "This map shows how the anamnesis section from the EMS Protocol is represented using FHIR.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-composition",
    "element" : [{
      "code" : "EMSProtocol.anamnesis",
      "target" : [{
        "code" : "Composition.section:anamnesis",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-anamnesisevent",
    "element" : [{
      "code" : "EMSProtocol.anamnesis.event",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.event.code",
      "target" : [{
        "code" : "Observation.value[x].coding",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.event.freeText",
      "target" : [{
        "code" : "Observation.value[x].text",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-anamnesissymptom",
    "element" : [{
      "code" : "EMSProtocol.anamnesis.symptom",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.symptom.code",
      "target" : [{
        "code" : "Observation.value[x].coding",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.symptom.freeText",
      "target" : [{
        "code" : "Observation.value[x].text",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-allergyintolerance",
    "element" : [{
      "code" : "EMSProtocol.anamnesis.allergyIntolerance.type",
      "target" : [{
        "code" : "AllergyIntolerance.type",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.allergyIntolerance.code",
      "target" : [{
        "code" : "AllergyIntolerance.code",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationstatement",
    "element" : [{
      "code" : "EMSProtocol.anamnesis.medicationStatement.medication",
      "target" : [{
        "code" : "MedicationStatement.medication[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.dosePerUnit",
      "target" : [{
        "code" : "MedicationStatement.dosage.doseAndRate.dose[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.dosage.scheme",
      "target" : [{
        "code" : "MedicationStatement.dosage.timing.repeat.when",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.dosage.freeText",
      "target" : [{
        "code" : "MedicationStatement.dosage.patientInstruction",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.asNeeded",
      "target" : [{
        "code" : "MedicationStatement.dosage.asNeeded[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.reason",
      "target" : [{
        "code" : "MedicationStatement.reasonCode.text",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medication",
    "element" : [{
      "code" : "EMSProtocol.anamnesis.medicationStatement.medication.product.gtin",
      "target" : [{
        "code" : "Medication.code.coding:GTIN",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.medication.product.atc",
      "target" : [{
        "code" : "Medication.code.coding:ATC",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.medication.product.freeText",
      "target" : [{
        "code" : "Medication.code.text",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.anamnesis.medicationStatement.medication.ingredient",
      "target" : [{
        "code" : "Medication.ingredient.item[x]",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
