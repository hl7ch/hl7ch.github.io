# Undergone Illness Chickenpox (Past Illnesses) (TCF03 3) - CH VACD (R4) v7.0.0

## Example Condition: Undergone Illness Chickenpox (Past Illnesses) (TCF03 3)

Profile: [CH VACD Past Illness](StructureDefinition-ch-vacd-pastillnesses.md)

**identifier**: `urn:oid:2.999.1.2.3.4`/61358f4e-7121-4dd3-903a-caa5bf26d87c

**clinicalStatus**: Resolved

**verificationStatus**: Confirmed

**code**: Varicella (disorder)

**subject**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-TC-patient.md)

**onset**: 2015-05-30

**recordedDate**: 2015-05-30

**recorder**: [Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](PractitionerRole-TC-HCP1-ORG1-ROLE-author.md)

**note**: By Practitioner/TC-HCP1-C1 @2017-01-20

> 

Der Patient hatte einen milden Verlauf der Windpockenerkrankung




## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "TCF03-UNDILL3",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "61358f4e-7121-4dd3-903a-caa5bf26d87c"
  }],
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
      "code" : "resolved",
      "display" : "Resolved"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
      "code" : "confirmed",
      "display" : "Confirmed"
    }]
  },
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "38907003",
      "display" : "Varicella (disorder)"
    }]
  },
  "subject" : {
    "reference" : "Patient/TC-patient"
  },
  "onsetDateTime" : "2015-05-30",
  "recordedDate" : "2015-05-30",
  "recorder" : {
    "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
  },
  "note" : [{
    "authorReference" : {
      "reference" : "Practitioner/TC-HCP1-C1"
    },
    "time" : "2017-01-20",
    "text" : "Der Patient hatte einen milden Verlauf der Windpockenerkrankung"
  }]
}

```
