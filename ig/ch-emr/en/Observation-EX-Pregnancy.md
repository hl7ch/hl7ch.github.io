# EX-Pregnancy - CH EMR (R4) v1.0.0

## Example Observation: EX-Pregnancy

Profile: [Observation Pregnancy - Status (IPS)](http://hl7.org/fhir/uv/ips/2.0.1/StructureDefinition-Observation-pregnancy-status-uv-ips.html) version: 2.0.1

**status**: Final

**category**: Social History

**code**: Pregnancy status

**subject**: [Anna Schmidt Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)](Patient-EX-Patient.md)

**effective**: 2025-09-10 10:00:00+0200

**performer**: [Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)](Practitioner-EX-Practitioner.md)

**value**: Pregnant



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "EX-Pregnancy",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/uv/ips/StructureDefinition/Observation-pregnancy-status-uv-ips|2.0.1"]
  },
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
      "code" : "social-history"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "82810-3"
    }]
  },
  "subject" : {
    "reference" : "Patient/EX-Patient"
  },
  "effectiveDateTime" : "2025-09-10T10:00:00+02:00",
  "performer" : [{
    "reference" : "Practitioner/EX-Practitioner"
  }],
  "valueCodeableConcept" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "77386006",
      "display" : "Pregnant"
    }]
  }
}

```
