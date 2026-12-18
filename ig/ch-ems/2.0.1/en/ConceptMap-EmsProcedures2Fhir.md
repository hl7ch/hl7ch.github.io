# EMS Procedures to FHIR Mapping - CH EMS (R4) v2.0.1

## ConceptMap: EMS Procedures to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsProcedures2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsProcedures2Fhir",
  "version" : "2.0.1",
  "name" : "EmsProcedures2Fhir",
  "title" : "EMS Procedures to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:46:58+00:00",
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
  "description" : "This map shows how the procedures section from the EMS Protocol is represented using FHIR.",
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
      "code" : "EMSProtocol.procedures",
      "target" : [{
        "code" : "Composition.section:procedures",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medicationadministration",
    "element" : [{
      "code" : "EMSProtocol.procedures.medicationAdministration.medication",
      "target" : [{
        "code" : "MedicationAdministration.medication[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.dose",
      "target" : [{
        "code" : "MedicationAdministration.dosage.dose",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.timing.time",
      "target" : [{
        "code" : "MedicationAdministration.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.timing.period",
      "target" : [{
        "code" : "MedicationAdministration.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.routeOfAdministration",
      "target" : [{
        "code" : "MedicationAdministration.dosage.route",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.methodOfAdministration",
      "target" : [{
        "code" : "MedicationAdministration.dosage.method",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.reason",
      "target" : [{
        "code" : "MedicationAdministration.reasonCode.text",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-medication",
    "element" : [{
      "code" : "EMSProtocol.procedures.medicationAdministration.medication.product.gtin",
      "target" : [{
        "code" : "Medication.code.coding:GTIN",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.medication.product.atc",
      "target" : [{
        "code" : "Medication.code.coding:ATC",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.medication.product.freeText",
      "target" : [{
        "code" : "Medication.code.text",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.medication.ingredient",
      "target" : [{
        "code" : "Medication.ingredient.item[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.medication.galenicForm",
      "target" : [{
        "code" : "Medication.form",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.procedures.medicationAdministration.medication.packageSize",
      "target" : [{
        "code" : "Medication.amount",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-woundtreatment",
    "element" : [{
      "code" : "EMSProtocol.procedures.woundTreatment",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-airways",
    "element" : [{
      "code" : "EMSProtocol.procedures.airway.intervention",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-breathing",
    "element" : [{
      "code" : "EMSProtocol.procedures.breathing.intervention",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure",
    "element" : [{
      "code" : "EMSProtocol.procedures.circulation.intervention",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure",
    "element" : [{
      "code" : "EMSProtocol.procedures.disability.intervention",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure",
    "element" : [{
      "code" : "EMSProtocol.procedures.exposure.intervention",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
