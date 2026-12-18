# TC1 Immunization by HCP2 TCD01 3-2 - CH VACD (R4) v7.0.0

## Example Immunization: TC1 Immunization by HCP2 TCD01 3-2

Profile: [CH VACD Immunization](StructureDefinition-ch-vacd-immunization.md)

**Author of the content**: [Gabriela Meier (urn:oid:2.51.1.3#GLN#7601999999998) at Praxis Dr. G. Meier (urn:oid:2.51.1.3#GLN#7601999999912)](PractitionerRole-TC-HCP2-ORG2-ROLE-author.md)

**CH VACD Extension Immunization Medication Reference**: [Medication BOOSTRIX Inj Susp](Medication-TC-IMMUN-MEDIC-BOOSTRIX.md)

**CH VACD Extension verificationStatus**: [SNOMED CT: 59156000](http://snomed.info/id/59156000) (Confirmed)

> **CH VACD Extension Merging Conflict Entry Reference**
* entry: [Immunization: extension = ->Peter Müller (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis Müller (urn:oid:2.51.1.3#GLN#7601777777718),->Medication BOOSTRIX Inj Susp,Confirmed (SNOMED CT#59156000),; identifier = urn:oid:2.999.1.2.3.4#urn:uuid:ebcf6de2-ed9c-463c-8b08-cb487af8ce4e; status = completed; vaccineCode = Boostrix; occurrence[x] = 2020-12-09; recorded = 2020-12-09 11:00:00+0200; lotNumber = AHAVB946A; route = Intramuscular use](Immunization-TCD01-IMMUN2-2.md)
* conflict: duplicate

**identifier**: `urn:oid:2.999.1.2.3.4`/urn:uuid:58457607-9160-4d0a-9a79-55495755a677

**status**: Completed

**vaccineCode**: Boostrix

**patient**: [Monika Wegmueller Female, DoB: 1967-02-10 ( Medical record number: 12345678)](Patient-TC-patient.md)

**occurrence**: 2020-12-09

**recorded**: 2020-12-09 11:00:00+0200

**lotNumber**: AHAVB946A

**route**: Intramuscular use

### Performers

| | |
| :--- | :--- |
| - | **Actor** |
| * | [Gabriela Meier (urn:oid:2.51.1.3#GLN#7601999999998) at Praxis Dr. G. Meier (urn:oid:2.51.1.3#GLN#7601999999912)](PractitionerRole-TC-HCP2-ORG2-ROLE-performer.md) |

> **protocolApplied****targetDisease**: Tetanus (disorder), Pertussis (disorder), Diphtheria caused by Corynebacterium diphtheriae (disorder)**doseNumber**: 1



## Resource Content

```json
{
  "resourceType" : "Immunization",
  "id" : "TCD01-IMMUN3-2",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization"]
  },
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-author",
    "valueReference" : {
      "reference" : "PractitionerRole/TC-HCP2-ORG2-ROLE-author"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-ext-immunization-medication-reference",
    "valueReference" : {
      "reference" : "Medication/TC-IMMUN-MEDIC-BOOSTRIX"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-ext-verification-status",
    "valueCoding" : {
      "system" : "http://snomed.info/sct",
      "code" : "59156000",
      "display" : "Confirmed"
    }
  },
  {
    "extension" : [{
      "url" : "entry",
      "valueReference" : {
        "reference" : "Immunization/TCD01-IMMUN2-2"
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
    "value" : "urn:uuid:58457607-9160-4d0a-9a79-55495755a677"
  }],
  "status" : "completed",
  "vaccineCode" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-swissmedic-cs",
      "code" : "637",
      "display" : "Boostrix"
    }]
  },
  "patient" : {
    "reference" : "Patient/TC-patient"
  },
  "occurrenceDateTime" : "2020-12-09",
  "recorded" : "2020-12-09T11:00:00.390+02:00",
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
      "reference" : "PractitionerRole/TC-HCP2-ORG2-ROLE-performer"
    }
  }],
  "protocolApplied" : [{
    "targetDisease" : [{
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "76902006",
        "display" : "Tetanus (disorder)"
      }]
    },
    {
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "27836007",
        "display" : "Pertussis (disorder)"
      }]
    },
    {
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "397430003",
        "display" : "Diphtheria caused by Corynebacterium diphtheriae (disorder)"
      }]
    }],
    "doseNumberPositiveInt" : 1
  }]
}

```
