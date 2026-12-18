# Exposition Risk Worker in Healthcare (Condition) TCC03 1 - CH VACD (R4) v7.0.0

## Example Condition: Exposition Risk Worker in Healthcare (Condition) TCC03 1

Language: en-US

Profile: [CH VACD Medical Problems](StructureDefinition-ch-vacd-medical-problems.md)

> **Entry Resource Cross References**
* entry: Identifier: `urn:oid:2.999.1.2.3.4`/30327ea1-6893-4c65-896e-c32c394f1ec6
* container: Identifier: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/6.2.0/NamingSystem-uri.html)/urn:uuid:ddd50da7-3358-4d36-85cf-569ba7473dc5
* relationcode: replaces

**identifier**: `urn:oid:2.999.1.2.3.4`/30327ea1-6893-4c65-896e-c32c394f1ec6

**clinicalStatus**: Inactive

**verificationStatus**: Refuted

**category**: Problem List Item

**code**: Healthcare professional (occupation)

**subject**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-TC-patient.md)

**onset**: 2021-10-01

**abatement**: 2021-12-20

**recordedDate**: 2021-12-20

**recorder**: [Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](PractitionerRole-TC-HCP1-ORG1-ROLE-author.md)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "TCC03-EXPRISK1",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems"]
  },
  "language" : "en-US",
  "extension" : [{
    "extension" : [{
      "url" : "entry",
      "valueReference" : {
        "type" : "Condition",
        "identifier" : {
          "system" : "urn:oid:2.999.1.2.3.4",
          "value" : "30327ea1-6893-4c65-896e-c32c394f1ec6"
        }
      }
    },
    {
      "url" : "container",
      "valueReference" : {
        "type" : "Composition",
        "identifier" : {
          "system" : "urn:ietf:rfc:3986",
          "value" : "urn:uuid:ddd50da7-3358-4d36-85cf-569ba7473dc5"
        }
      }
    },
    {
      "url" : "relationcode",
      "valueCode" : "replaces"
    }],
    "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-ext-entry-resource-cross-references"
  }],
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "30327ea1-6893-4c65-896e-c32c394f1ec6"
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
      "code" : "223366009",
      "display" : "Healthcare professional (occupation)"
    }]
  },
  "subject" : {
    "reference" : "Patient/TC-patient"
  },
  "onsetDateTime" : "2021-10-01",
  "abatementDateTime" : "2021-12-20",
  "recordedDate" : "2021-12-20",
  "recorder" : {
    "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
  }
}

```
