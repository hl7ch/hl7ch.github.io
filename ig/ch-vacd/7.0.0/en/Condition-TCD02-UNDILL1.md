# Undergone Illness Chickenpox (Past Illnesses) (TCD02 1) - CH VACD (R4) v7.0.0

## Example Condition: Undergone Illness Chickenpox (Past Illnesses) (TCD02 1)

Profile: [CH VACD Past Illness](StructureDefinition-ch-vacd-pastillnesses.md)

**identifier**: `urn:oid:2.999.1.2.3.4`/e82fe9ba-40f5-4d3d-beb4-51853b90e980

**clinicalStatus**: Resolved

**verificationStatus**: Confirmed

**code**: Varicella (disorder)

**subject**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-TC-patient.md)

**onset**: 2015-05-30

**recordedDate**: 2015-05-30

**recorder**: [Gabriela Meier (urn:oid:2.51.1.3#GLN#7601999999998) at Praxis Dr. G. Meier (urn:oid:2.51.1.3#GLN#7601999999912)](PractitionerRole-TC-HCP2-ORG2-ROLE-author.md)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "TCD02-UNDILL1",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "e82fe9ba-40f5-4d3d-beb4-51853b90e980"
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
    "reference" : "PractitionerRole/TC-HCP2-ORG2-ROLE-author"
  }
}

```
