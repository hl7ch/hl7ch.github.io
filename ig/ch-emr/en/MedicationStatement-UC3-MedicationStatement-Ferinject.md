# UC3-MedicationStatement-Ferinject - CH EMR (R4) v1.0.0

## Example MedicationStatement: UC3-MedicationStatement-Ferinject

Profile: [CH Emergency Record Medication Statement](StructureDefinition-ch-emr-medicationstatement.md)

**status**: Completed

**medication**: [Medication Ferinject 500 mg/10 ml (Eisencarboxymaltose)](Medication-UC3-Medication-Ferinject.md)

**subject**: [Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)](Patient-UC3-Patient-LaraKeller.md)

**effective**: 2026-05-26

**reasonReference**: [Condition Iron deficiency anemia](Condition-UC3-Condition-Eisenmangelanaemie.md)

> **dosage****text**: Einmalige Infusion von 500 mg intravenös.**route**: intravenös

### DoseAndRates

| | |
| :--- | :--- |
| - | **Dose[x]** |
| * | 500 milligram (Details: UCUM codemg = 'mg') |




## Resource Content

```json
{
  "resourceType" : "MedicationStatement",
  "id" : "UC3-MedicationStatement-Ferinject",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"]
  },
  "status" : "completed",
  "medicationReference" : {
    "reference" : "Medication/UC3-Medication-Ferinject"
  },
  "subject" : {
    "reference" : "Patient/UC3-Patient-LaraKeller"
  },
  "effectiveDateTime" : "2026-05-26",
  "reasonReference" : [{
    "reference" : "Condition/UC3-Condition-Eisenmangelanaemie"
  }],
  "dosage" : [{
    "text" : "Einmalige Infusion von 500 mg intravenös.",
    "route" : {
      "coding" : [{
        "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
        "code" : "20045000"
      }],
      "text" : "intravenös"
    },
    "doseAndRate" : [{
      "doseQuantity" : {
        "value" : 500,
        "unit" : "milligram",
        "system" : "http://unitsofmeasure.org",
        "code" : "mg"
      }
    }]
  }]
}

```
