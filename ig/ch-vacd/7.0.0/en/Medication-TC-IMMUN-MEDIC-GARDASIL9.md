# TC Medication for Immunization (Gardasil) against HPV - CH VACD (R4) v7.0.0

## Example Medication: TC Medication for Immunization (Gardasil) against HPV

Profile: [CH VACD Medication For Immunization](StructureDefinition-ch-vacd-medication-for-immunization.md)

**identifier**: `urn:oid:2.999.1.2.3.4`/cdd3c568-516b-4dea-94b4-1a05683595fc

**code**: GARDASIL 9 Inj Susp Fertspr

**status**: Active

**manufacturer**: [MSD Merck Sharp & Dohme AG (urn:oid:2.51.1.3#GLN#7601001000674)](Organization-TC-ORG-MSD.md)

**form**: Suspension for injection

**amount**: 0.5 milliliter (Details: UCUM codemL = 'mL')/1 Syringe (unit of presentation) (Details: SNOMED CT code733020007 = 'Syringe')

### Ingredients

| | |
| :--- | :--- |
| - | **Item[x]** |
| * | Immunologic substance (substance) |

### Batches

| | |
| :--- | :--- |
| - | **LotNumber** |
| * | A69FE297A |



## Resource Content

```json
{
  "resourceType" : "Medication",
  "id" : "TC-IMMUN-MEDIC-GARDASIL9",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "cdd3c568-516b-4dea-94b4-1a05683595fc"
  }],
  "code" : {
    "coding" : [{
      "system" : "urn:oid:2.51.1.1",
      "code" : "7680653870019",
      "display" : "GARDASIL 9 Inj Susp Fertspr"
    }],
    "text" : "GARDASIL 9 Inj Susp Fertspr"
  },
  "status" : "active",
  "manufacturer" : {
    "reference" : "Organization/TC-ORG-MSD"
  },
  "form" : {
    "coding" : [{
      "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
      "code" : "11202000",
      "display" : "Suspension for injection"
    }]
  },
  "amount" : {
    "numerator" : {
      "value" : 0.5,
      "unit" : "milliliter",
      "system" : "http://unitsofmeasure.org",
      "code" : "mL"
    },
    "denominator" : {
      "value" : 1,
      "unit" : "Syringe (unit of presentation)",
      "system" : "http://snomed.info/sct",
      "code" : "733020007"
    }
  },
  "ingredient" : [{
    "itemCodeableConcept" : {
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "106181007",
        "display" : "Immunologic substance (substance)"
      }],
      "text" : "Immunologic substance (substance)"
    }
  }],
  "batch" : {
    "lotNumber" : "A69FE297A"
  }
}

```
