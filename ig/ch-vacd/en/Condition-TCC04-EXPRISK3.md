# Exposition Risk "Bat researcher or guard" canceling 3 - CH VACD (R4) v7.0.0

## Example Condition: Exposition Risk "Bat researcher or guard" canceling 3

Profile: [CH VACD Medical Problems](StructureDefinition-ch-vacd-medical-problems.md)

**identifier**: `urn:oid:2.999.1.2.3.4`/dc168f1f-967c-4ff2-95ef-f8c468d67b45

**clinicalStatus**: Inactive

**verificationStatus**: Refuted

**category**: Problem List Item

**code**: Animal health occupation (occupation)

**subject**: [Lea Knecht Female, DoB: 1992-05-14 ( Medical record number: 987654)](Patient-TC-patient2.md)

**onset**: 2021-08-20

**abatement**: 2021-09-10

**recordedDate**: 2021-09-10

**recorder**: [Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](PractitionerRole-TC-HCP1-ORG1-ROLE-author.md)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "TCC04-EXPRISK3",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "dc168f1f-967c-4ff2-95ef-f8c468d67b45"
  }],
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
      "code" : "inactive",
      "display" : "Inactive"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
      "code" : "refuted",
      "display" : "Refuted"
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
      "code" : "265940000",
      "display" : "Animal health occupation (occupation)"
    }]
  },
  "subject" : {
    "reference" : "Patient/TC-patient2"
  },
  "onsetDateTime" : "2021-08-20",
  "abatementDateTime" : "2021-09-10",
  "recordedDate" : "2021-09-10",
  "recorder" : {
    "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
  }
}

```
