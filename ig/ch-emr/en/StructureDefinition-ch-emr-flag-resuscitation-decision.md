# CH Emergency Record Flag Resuscitation Decision - CH EMR (R4) v1.0.0

## Resource Profile: CH Emergency Record Flag Resuscitation Decision 

**Usages:**

* Refer to this Profile: [CH Emergency Record Composition](StructureDefinition-ch-emr-composition.md)
* Examples for this Profile: [Flag/EX-Resuscitation](Flag-EX-Resuscitation.md) and [Flag/UC1-Flag-Resuscitation](Flag-UC1-Flag-Resuscitation.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-emr|current/StructureDefinition/StructureDefinition-ch-emr-flag-resuscitation-decision.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-emr-flag-resuscitation-decision.csv), [Excel](../StructureDefinition-ch-emr-flag-resuscitation-decision.xlsx), [Schematron](../StructureDefinition-ch-emr-flag-resuscitation-decision.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-emr-flag-resuscitation-decision",
  "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-resuscitation-decision",
  "version" : "1.0.0",
  "name" : "ChEmrFlagResuscitationDecision",
  "title" : "CH Emergency Record Flag Resuscitation Decision",
  "status" : "active",
  "date" : "2026-12-18T11:13:24+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Flag profile for the patient's resuscitation decision (Reanimationsentscheid, REA-Status), e.g. for or not for attempted cardiopulmonary resuscitation. The resuscitation decision is a medical decision that the accountable physician takes, taking into account the patient's will and the medical assessment; it is typically documented in an ärztliche Notfallanordnung. The author of the Flag is therefore the accountable physician (Practitioner or PractitionerRole). The Flag references the advance directive(s) the decision is based on: the DocumentReference(s) (the ärztliche Notfallanordnung, if one exists, and e.g. the Patientenverfügung) and, if present, the corresponding Consent(s). The Flag is the at-a-glance alert that Creators and Consumers must support, also when the decision is additionally carried as a Consent.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  },
  {
    "identity" : "w5",
    "uri" : "http://hl7.org/fhir/fivews",
    "name" : "FiveWs Pattern Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "Flag",
  "baseDefinition" : "http://hl7.org/fhir/uv/ips/StructureDefinition/Flag-alert-uv-ips",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Flag",
      "path" : "Flag"
    },
    {
      "id" : "Flag.extension:advanceDirective",
      "extension" : [{
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:populate-if-known"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Creator"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:handle"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHOULD:display"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      }],
      "path" : "Flag.extension",
      "sliceName" : "advanceDirective",
      "short" : "Advance directive(s) (DocumentReference or Consent) this resuscitation decision is based on",
      "comment" : "If the decision is documented in an ärztliche Notfallanordnung, the Flag SHOULD reference its DocumentReference (type = LOINC 93037-0).",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "Extension",
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference"]
      }],
      "mustSupport" : true
    },
    {
      "id" : "Flag.status",
      "path" : "Flag.status",
      "mustSupport" : true
    },
    {
      "id" : "Flag.category",
      "path" : "Flag.category",
      "short" : "Advance Directive: distinguishes the resuscitation decision from other alert Flags",
      "min" : 1,
      "max" : "1",
      "patternCodeableConcept" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/flag-category",
          "code" : "advance-directive",
          "display" : "Advance Directive"
        }]
      }
    },
    {
      "id" : "Flag.code",
      "extension" : [{
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:populate-if-known"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Creator|2.0.1"
        },
        {
          "url" : "http://hl7.org/fhir/tools/StructureDefinition/snapshot-source",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/StructureDefinition/Flag-alert-uv-ips|2.0.1"
        },
        {
          "url" : "code",
          "valueCode" : "SHALL:populate-if-known"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Creator"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:handle"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer|2.0.1"
        },
        {
          "url" : "http://hl7.org/fhir/tools/StructureDefinition/snapshot-source",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/StructureDefinition/Flag-alert-uv-ips|2.0.1"
        },
        {
          "url" : "code",
          "valueCode" : "SHALL:handle"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHOULD:display"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer|2.0.1"
        },
        {
          "url" : "http://hl7.org/fhir/tools/StructureDefinition/snapshot-source",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/StructureDefinition/Flag-alert-uv-ips|2.0.1"
        },
        {
          "url" : "code",
          "valueCode" : "SHOULD:display"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      }],
      "path" : "Flag.code",
      "short" : "Resuscitation decision (e.g. for CPR, not for CPR)",
      "binding" : {
        "strength" : "extensible",
        "valueSet" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-resuscitation-status-vs"
      }
    },
    {
      "id" : "Flag.subject",
      "path" : "Flag.subject",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-patient"],
        "aggregation" : ["bundled"]
      }]
    },
    {
      "id" : "Flag.period",
      "path" : "Flag.period",
      "short" : "Period during which the resuscitation decision is valid",
      "mustSupport" : true
    },
    {
      "id" : "Flag.author",
      "extension" : [{
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:populate"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Creator"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHALL:handle"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      },
      {
        "extension" : [{
          "url" : "code",
          "valueCode" : "SHOULD:display"
        },
        {
          "url" : "actor",
          "valueCanonical" : "http://hl7.org/fhir/uv/ips/ActorDefinition/Consumer"
        }],
        "url" : "http://hl7.org/fhir/StructureDefinition/obligation"
      }],
      "path" : "Flag.author",
      "short" : "Accountable physician who took the resuscitation decision",
      "comment" : "The physician accountable for the decision, e.g. the author of the ärztliche Notfallanordnung, not the person or system that entered the data. A patient's own wish regarding resuscitation is recorded in the advance directive (DocumentReference or Consent), not as the author of this Flag.",
      "min" : 1,
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner",
        "http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"],
        "aggregation" : ["bundled"]
      }],
      "mustSupport" : true
    }]
  }
}

```
