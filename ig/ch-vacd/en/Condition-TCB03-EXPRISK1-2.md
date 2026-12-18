# Exposition Risk Worker in Healthcare (Condition) TCB03 1-2 - CH VACD (R4) v7.0.0

## Example Condition: Exposition Risk Worker in Healthcare (Condition) TCB03 1-2

Profile: [CH VACD Medical Problems](StructureDefinition-ch-vacd-medical-problems.md)

> **CH VACD Extension Merging Conflict Entry Reference**
* entry: [Condition Healthcare professional (occupation)](Condition-TCD02-EXPRISK1-2.md)
* conflict: duplicate

**identifier**: `urn:oid:2.999.1.2.3.4`/30327ea1-6893-4c65-896e-c32c394f1ec6

**clinicalStatus**: Active

**verificationStatus**: Confirmed

**category**: Problem List Item

**code**: Healthcare professional (occupation)

**subject**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-TC-patient.md)

**onset**: 2021-10-01

**recordedDate**: 2021-10-20

**recorder**: [Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](PractitionerRole-TC-HCP1-ORG1-ROLE-author.md)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "TCB03-EXPRISK1-2",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"]
  },
  "extension" : [{
    "extension" : [{
      "url" : "entry",
      "valueReference" : {
        "reference" : "Condition/TCD02-EXPRISK1-2"
      }
    },
    {
      "url" : "conflict",
      "valueCode" : "duplicate"
    }],
    "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-ext-merging-conflict-entry-reference"
  }],
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "30327ea1-6893-4c65-896e-c32c394f1ec6"
  }],
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
      "code" : "active",
      "display" : "Active"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
      "code" : "confirmed",
      "display" : "Confirmed"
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
      "code" : "223366009",
      "display" : "Healthcare professional (occupation)"
    }]
  },
  "subject" : {
    "reference" : "Patient/TC-patient"
  },
  "onsetDateTime" : "2021-10-01",
  "recordedDate" : "2021-10-20",
  "recorder" : {
    "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
  }
}

```
