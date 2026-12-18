# 8.6 Condition (Medical Problems for Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example Condition: 8.6 Condition (Medical Problems for Recommendation Request/Response)

Profile: [CH VACD Medical Problems](StructureDefinition-ch-vacd-medical-problems.md)

**identifier**: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/7.2.0/NamingSystem-uri.html)/urn:uuid:634c70b8-6a73-4a06-8858-0a6ad0f2f5c9

**clinicalStatus**: Active

**verificationStatus**: Confirmed

**category**: Problem List Item

**code**: Disorder of liver (disorder)

**subject**: [Monika Wegmueller Female, DoB: 1967-03-10 ( Medical record number: 12345678)](Patient-3-2-Patient.md)

**recordedDate**: 2019-04-01 00:00:00+0200

**recorder**: [Max Muster (urn:oid:2.51.1.3#GLN#7601013000013) at CDSS Requesting Org (urn:oid:2.51.1.3#GLN#7601023000119)](PractitionerRole-6-4-PractitionerRole.md)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "8-6-Condition",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"]
  },
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:634c70b8-6a73-4a06-8858-0a6ad0f2f5c9"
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
      "code" : "235856003",
      "display" : "Disorder of liver (disorder)"
    }]
  },
  "subject" : {
    "reference" : "Patient/3-2-Patient"
  },
  "recordedDate" : "2019-04-01T00:00:00+02:00",
  "recorder" : {
    "reference" : "PractitionerRole/6-4-PractitionerRole"
  }
}

```
