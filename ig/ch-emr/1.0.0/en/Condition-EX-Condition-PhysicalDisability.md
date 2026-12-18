# EX-Condition-PhysicalDisability - CH EMR (R4) v1.0.0

## Example Condition: EX-Condition-PhysicalDisability

Profile: [CH IPS Condition](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-condition.html)

**clinicalStatus**: Active

**verificationStatus**: Confirmed

**category**: Problem List Item

**code**: Walking disability

**subject**: [Anna Schmidt Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)](Patient-EX-Patient.md)

**onset**: 2025-10-08

**recorder**: [Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)](Practitioner-EX-Practitioner.md)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "EX-Condition-PhysicalDisability",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"]
  },
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
      "code" : "active"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
      "code" : "confirmed"
    }]
  },
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
      "code" : "problem-list-item",
      "display" : "Problem List Item"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "228158008"
    }]
  },
  "subject" : {
    "reference" : "Patient/EX-Patient"
  },
  "onsetDateTime" : "2025-10-08",
  "recorder" : {
    "reference" : "Practitioner/EX-Practitioner"
  }
}

```
