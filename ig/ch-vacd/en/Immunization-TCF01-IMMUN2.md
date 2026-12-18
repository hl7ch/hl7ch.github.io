# TCF1 Immunization 2 - CH VACD (R4) v7.0.0

## Example Immunization: TCF1 Immunization 2

Profile: [CH VACD Immunization](StructureDefinition-ch-vacd-immunization.md)

**Author of the content**: [Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](PractitionerRole-TC-HCP1-ORG1-ROLE-author.md)

**CH VACD Extension Immunization Medication Reference**: [Medication HAVRIX 1440 Inj Susp](Medication-TC-IMMUN-MEDIC-HAVRIX1440.md)

> **Entry Resource Cross References**
* entry: Identifier: `urn:oid:2.999.1.2.3.4`/855bdd69-0a39-4241-b208-9b248a62fb76
* container: Identifier: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/6.2.0/NamingSystem-uri.html)/urn:uuid:e2233a2f-d1c2-459d-b4fe-4920c35339e7
* relationcode: replaces

**CH VACD Extension verificationStatus**: [SNOMED CT: 59156000](http://snomed.info/id/59156000) (Confirmed)

**identifier**: `urn:oid:2.999.1.2.3.4`/e2233a2f-d1c2-459d-b4fe-4920c35339e7

**status**: Completed

**vaccineCode**: Havrix 1440

**patient**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-TC-patient.md)

**occurrence**: 2021-05-27

**recorded**: 2021-05-27 00:00:00+0200

**lotNumber**: AHAVB946A

**route**: Intramuscular use

### Performers

| | |
| :--- | :--- |
| - | **Actor** |
| * | [Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718)](PractitionerRole-TC-HCP1-ORG1-ROLE-performer.md) |

**note**: By Practitioner/TC-HCP1-C1 @2021-06-02

> 

Der Patient hat diese Impfung ohne jegliche Nebenwirkungen gut vertragen.


### ProtocolApplieds

| | | |
| :--- | :--- | :--- |
| - | **TargetDisease** | **DoseNumber[x]** |
| * | Viral hepatitis, type A (disorder) | 1 |



## Resource Content

```json
{
  "resourceType" : "Immunization",
  "id" : "TCF01-IMMUN2",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"]
  },
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-author",
    "valueReference" : {
      "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-ext-immunization-medication-reference",
    "valueReference" : {
      "reference" : "Medication/TC-IMMUN-MEDIC-HAVRIX1440"
    }
  },
  {
    "extension" : [{
      "url" : "entry",
      "valueReference" : {
        "type" : "Immunization",
        "identifier" : {
          "system" : "urn:oid:2.999.1.2.3.4",
          "value" : "855bdd69-0a39-4241-b208-9b248a62fb76"
        }
      }
    },
    {
      "url" : "container",
      "valueReference" : {
        "type" : "Composition",
        "identifier" : {
          "system" : "urn:ietf:rfc:3986",
          "value" : "urn:uuid:e2233a2f-d1c2-459d-b4fe-4920c35339e7"
        }
      }
    },
    {
      "url" : "relationcode",
      "valueCode" : "replaces"
    }],
    "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-ext-entry-resource-cross-references"
  },
  {
    "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-ext-verification-status",
    "valueCoding" : {
      "system" : "http://snomed.info/sct",
      "code" : "59156000",
      "display" : "Confirmed"
    }
  }],
  "identifier" : [{
    "system" : "urn:oid:2.999.1.2.3.4",
    "value" : "e2233a2f-d1c2-459d-b4fe-4920c35339e7"
  }],
  "status" : "completed",
  "vaccineCode" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-swissmedic-cs",
      "code" : "558",
      "display" : "Havrix 1440"
    }]
  },
  "patient" : {
    "reference" : "Patient/TC-patient"
  },
  "occurrenceDateTime" : "2021-05-27",
  "recorded" : "2021-05-27T00:00:00.390+02:00",
  "lotNumber" : "AHAVB946A",
  "route" : {
    "coding" : [{
      "system" : "http://standardterms.edqm.eu",
      "code" : "20035000",
      "display" : "Intramuscular use"
    }]
  },
  "performer" : [{
    "actor" : {
      "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-performer"
    }
  }],
  "note" : [{
    "authorReference" : {
      "reference" : "Practitioner/TC-HCP1-C1"
    },
    "time" : "2021-06-02",
    "text" : "Der Patient hat diese Impfung ohne jegliche Nebenwirkungen gut vertragen."
  }],
  "protocolApplied" : [{
    "targetDisease" : [{
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "40468003",
        "display" : "Viral hepatitis, type A (disorder)"
      }]
    }],
    "doseNumberPositiveInt" : 1
  }]
}

```
