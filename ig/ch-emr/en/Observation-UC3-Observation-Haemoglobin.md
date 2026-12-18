# UC3-Observation-Haemoglobin - CH EMR (R4) v1.0.0

## Example Observation: UC3-Observation-Haemoglobin

Profile: [Observation Results - Laboratory/Pathology (IPS)](http://hl7.org/fhir/uv/ips/2.0.1/StructureDefinition-Observation-results-laboratory-pathology-uv-ips.html)

**status**: Final

**category**: Laboratory

**code**: Hämoglobin

**subject**: [Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)](Patient-UC3-Patient-LaraKeller.md)

**effective**: 2026-05-26

**performer**: [UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057)](Practitioner-UC3-Practitioner-Hausarzt.md)

**value**: 90 g/L (Details: UCUM codeg/L = 'g/L')

**interpretation**: Low

### ReferenceRanges

| | | |
| :--- | :--- | :--- |
| - | **Low** | **High** |
| * | 120 g/L (Details: UCUM codeg/L = 'g/L') | 160 g/L (Details: UCUM codeg/L = 'g/L') |



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "UC3-Observation-Haemoglobin",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/uv/ips/StructureDefinition/Observation-results-laboratory-pathology-uv-ips"]
  },
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
      "code" : "laboratory"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "718-7",
      "display" : "Hemoglobin [Mass/volume] in Blood"
    }],
    "text" : "Hämoglobin"
  },
  "subject" : {
    "reference" : "Patient/UC3-Patient-LaraKeller"
  },
  "effectiveDateTime" : "2026-05-26",
  "performer" : [{
    "reference" : "Practitioner/UC3-Practitioner-Hausarzt"
  }],
  "valueQuantity" : {
    "value" : 90,
    "unit" : "g/L",
    "system" : "http://unitsofmeasure.org",
    "code" : "g/L"
  },
  "interpretation" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
      "code" : "L",
      "display" : "Low"
    }]
  }],
  "referenceRange" : [{
    "low" : {
      "value" : 120,
      "unit" : "g/L",
      "system" : "http://unitsofmeasure.org",
      "code" : "g/L"
    },
    "high" : {
      "value" : 160,
      "unit" : "g/L",
      "system" : "http://unitsofmeasure.org",
      "code" : "g/L"
    }
  }]
}

```
