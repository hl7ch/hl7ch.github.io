# UC1 Flag Resuscitation Decision - CH EMR (R4) v1.0.0

## Example Flag: UC1 Flag Resuscitation Decision

Profile: [CH Emergency Record Flag Resuscitation Decision](StructureDefinition-ch-emr-flag-resuscitation-decision.md)

**CH EMR Advance Directive Reference**: [DocumentReference: status = current; type = Portable Medical Order Form; category = Advance directive report; date = 2024-01-15 09:00:00+0100; description = Ärztliche Notanordnung](DocumentReference-UC1-DocumentReference-Notanordnung.md)

**CH EMR Advance Directive Reference**: [DocumentReference: status = current; type = Advance directive; category = Living will; date = 2022-06-01 10:00:00+0200; description = Patientenverfügung beim Hausarzt hinterlegt](DocumentReference-UC1-DocumentReference-Patientenverfuegung.md)

**status**: Active

**category**: Advance Directive

**code**: For cardiopulmonary resuscitation

**subject**: [Max Muster (official) Male, DoB: 1964-01-01 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756011234567890123)](Patient-UC1-Patient-MusterMax.md)

**period**: 2024-01-01 --> (ongoing)

**author**: [UC1 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000019)](Practitioner-UC1-Practitioner-Hausarzt.md)



## Resource Content

```json
{
  "resourceType" : "Flag",
  "id" : "UC1-Flag-Resuscitation",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-resuscitation-decision"]
  },
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
    "valueReference" : {
      "reference" : "DocumentReference/UC1-DocumentReference-Notanordnung"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
    "valueReference" : {
      "reference" : "DocumentReference/UC1-DocumentReference-Patientenverfuegung"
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
    "reference" : "Patient/UC1-Patient-MusterMax"
  },
  "period" : {
    "start" : "2024-01-01"
  },
  "author" : {
    "reference" : "Practitioner/UC1-Practitioner-Hausarzt"
  }
}

```
