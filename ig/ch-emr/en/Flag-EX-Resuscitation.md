# EX-Resuscitation - CH EMR (R4) v1.0.0

## Example Flag: EX-Resuscitation

Profile: [CH Emergency Record Flag Resuscitation Decision](StructureDefinition-ch-emr-flag-resuscitation-decision.md)

**CH EMR Advance Directive Reference**: [DocumentReference: status = current; type = Advance directive; category = Advance directive report; date = 2024-01-15 14:30:00+0100; description = Patientenverfügung im Schlafzimmer](DocumentReference-EX-AdvanceDirective.md)

**CH EMR Advance Directive Reference**: [EX-Consent-Resuscitation](Consent-EX-Consent-Resuscitation.md)

**status**: Active

**category**: Advance Directive

**code**: For cardiopulmonary resuscitation

**subject**: [Anna Schmidt Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)](Patient-EX-Patient.md)

**period**: 2025-10-08 --> (ongoing)

**author**: [Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)](Practitioner-EX-Practitioner.md)



## Resource Content

```json
{
  "resourceType" : "Flag",
  "id" : "EX-Resuscitation",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-resuscitation-decision"]
  },
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
    "valueReference" : {
      "reference" : "DocumentReference/EX-AdvanceDirective"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
    "valueReference" : {
      "reference" : "Consent/EX-Consent-Resuscitation"
    }
  }],
  "status" : "active",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/flag-category",
      "code" : "advance-directive",
      "display" : "Advance Directive"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "450475007"
    }]
  },
  "subject" : {
    "reference" : "Patient/EX-Patient"
  },
  "period" : {
    "start" : "2025-10-08"
  },
  "author" : {
    "reference" : "Practitioner/EX-Practitioner"
  }
}

```
